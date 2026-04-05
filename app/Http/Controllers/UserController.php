<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\ActivityLogger;
use App\Support\SimpleXlsx;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class UserController extends Controller
{
    public function index(): View
    {
        return $this->renderPage('admin.userdata', [
            'users' => User::with(['role', 'schoolClass'])->orderBy('name')->get(),
            'roles' => Role::orderBy('id')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'role_id' => ['required', 'exists:roles,id'],
            'level' => ['nullable', 'string', 'max:50'],
        ]);

        $payload['password'] = Hash::make($payload['username']);

        $createdUser = User::create($payload);

        ActivityLogger::log('user.create', [
            'action_label' => 'Tambah User',
            'module' => 'user',
            'target_type' => 'user',
            'target_id' => $createdUser->id,
            'target_label' => $createdUser->username,
            'description' => 'Menambahkan user baru: '.$createdUser->username,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User berhasil ditambahkan.',
            ]);
        }

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function exportXlsx(): BinaryFileResponse
    {
        $users = User::with(['role', 'schoolClass'])->orderBy('name')->get();

        $rows = [[
            'username',
            'name',
            'email',
            'phone_number',
            'class_name',
            'role_slug',
            'level',
        ]];

        foreach ($users as $user) {
            $rows[] = [
                (string) $user->username,
                (string) $user->name,
                (string) $user->email,
                (string) ($user->phone_number ?? ''),
                (string) ($user->schoolClass->name ?? ''),
                (string) ($user->role->slug ?? ''),
                (string) ($user->level ?? ''),
            ];
        }

        $binary = SimpleXlsx::export($rows);
        $filename = 'users_'.now()->format('Ymd_His').'.xlsx';
        $tmpPath = storage_path('app/temp_'.$filename);
        file_put_contents($tmpPath, $binary);

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function importXlsx(Request $request): RedirectResponse
    {
        $request->validate([
            'users_xlsx' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
        ]);

        $file = $request->file('users_xlsx');
        if (! $file) {
            return back()->with('error', 'File .xlsx tidak ditemukan.');
        }

        try {
            $rows = SimpleXlsx::import($file->getRealPath());
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal membaca file .xlsx: '.$e->getMessage());
        }

        if (count($rows) < 2) {
            return back()->with('error', 'File .xlsx kosong atau tidak memiliki data user.');
        }

        $header = array_map(fn ($item) => Str::lower(trim((string) $item)), $rows[0]);
        $headerIndex = array_flip($header);
        $requiredHeaders = ['username', 'name', 'email', 'role_slug'];
        foreach ($requiredHeaders as $requiredHeader) {
            if (! array_key_exists($requiredHeader, $headerIndex)) {
                return back()->with('error', "Header wajib '{$requiredHeader}' tidak ditemukan.");
            }
        }

        $rolesBySlug = Role::all()->keyBy(fn ($role) => Str::lower((string) $role->slug));
        $classesByName = SchoolClass::all()->keyBy(fn ($class) => Str::lower((string) $class->name));

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNumber = $i + 1;
            $getValue = function (string $headerName) use ($headerIndex, $row): string {
                if (! array_key_exists($headerName, $headerIndex)) {
                    return '';
                }

                $index = $headerIndex[$headerName];

                return trim((string) ($row[$index] ?? ''));
            };

            $username = $getValue('username');
            $name = $getValue('name');
            $email = $getValue('email');
            $roleSlug = Str::lower($getValue('role_slug'));
            $phoneNumber = $getValue('phone_number');
            $className = Str::lower($getValue('class_name'));
            $level = $getValue('level');
            $passwordRaw = $getValue('password');

            if ($username === '' && $name === '' && $email === '' && $roleSlug === '') {
                continue;
            }

            if ($username === '' || $name === '' || $email === '' || $roleSlug === '') {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: username, name, email, role_slug wajib diisi.";
                continue;
            }

            $role = $rolesBySlug->get($roleSlug);
            if (! $role) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: role_slug '{$roleSlug}' tidak valid.";
                continue;
            }

            $classId = null;
            if ($className !== '') {
                $class = $classesByName->get($className);
                if (! $class) {
                    $skipped++;
                    $errors[] = "Baris {$rowNumber}: class_name tidak ditemukan.";
                    continue;
                }
                $classId = $class->id;
            }

            $existingByEmail = User::where('email', $email)->where('username', '!=', $username)->first();
            if ($existingByEmail) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: email '{$email}' sudah dipakai user lain.";
                continue;
            }

            $user = User::where('username', $username)->first();
            $resolvedPassword = $passwordRaw !== '' ? $passwordRaw : $username;
            $payload = [
                'username' => $username,
                'name' => $name,
                'email' => $email,
                'phone_number' => $phoneNumber !== '' ? $phoneNumber : null,
                'class_id' => $classId,
                'role_id' => $role->id,
                'level' => $level !== '' ? $level : null,
                'password' => Hash::make($resolvedPassword),
            ];

            if ($user) {
                $user->update($payload);
                $updated++;
                continue;
            }

            User::create($payload);
            $created++;
        }

        $message = "Import selesai. {$created} dibuat, {$updated} diperbarui, {$skipped} dilewati.";
        if (! empty($errors)) {
            $message .= ' '.implode(' | ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= ' ...';
            }
        }

        return back()->with(empty($errors) ? 'success' : 'error', $message);
    }

    public function exportClassesXlsx(): BinaryFileResponse
    {
        $classes = SchoolClass::withCount('students')->orderBy('name')->get();

        $rows = [[
            'class_name',
            'grade_level',
            'total_students',
        ]];

        foreach ($classes as $class) {
            $rows[] = [
                (string) $class->name,
                (string) ($class->grade_level ?? ''),
                (string) $class->students_count,
            ];
        }

        $binary = SimpleXlsx::export($rows);
        $filename = 'classes_'.now()->format('Ymd_His').'.xlsx';
        $tmpPath = storage_path('app/temp_'.$filename);
        file_put_contents($tmpPath, $binary);

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function importClassesXlsx(Request $request): RedirectResponse
    {
        $request->validate([
            'classes_xlsx' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
        ]);

        $file = $request->file('classes_xlsx');
        if (! $file) {
            return back()->with('error', 'File .xlsx kelas tidak ditemukan.');
        }

        try {
            $rows = SimpleXlsx::import($file->getRealPath());
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal membaca file kelas .xlsx: '.$e->getMessage());
        }

        if (count($rows) < 2) {
            return back()->with('error', 'File kelas .xlsx kosong atau tidak memiliki data.');
        }

        $header = array_map(fn ($item) => Str::lower(trim((string) $item)), $rows[0]);
        $headerIndex = array_flip($header);
        if (! array_key_exists('class_name', $headerIndex)) {
            return back()->with('error', "Header wajib 'class_name' tidak ditemukan.");
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNumber = $i + 1;

            $className = trim((string) ($row[$headerIndex['class_name']] ?? ''));
            $gradeLevel = trim((string) ($row[$headerIndex['grade_level']] ?? ''));

            if ($className === '' && $gradeLevel === '') {
                continue;
            }

            if ($className === '') {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: class_name wajib diisi.";
                continue;
            }

            $existing = SchoolClass::whereRaw('LOWER(name) = ?', [Str::lower($className)])->first();
            if ($existing) {
                $existing->update([
                    'name' => $className,
                    'grade_level' => $gradeLevel !== '' ? $gradeLevel : null,
                ]);
                $updated++;
                continue;
            }

            SchoolClass::create([
                'name' => $className,
                'grade_level' => $gradeLevel !== '' ? $gradeLevel : null,
            ]);
            $created++;
        }

        $message = "Import kelas selesai. {$created} dibuat, {$updated} diperbarui, {$skipped} dilewati.";
        if (! empty($errors)) {
            $message .= ' '.implode(' | ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= ' ...';
            }
        }

        return back()->with(empty($errors) ? 'success' : 'error', $message);
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:classes,name'],
            'grade_level' => ['nullable', 'string', 'max:20'],
        ]);

        $createdClass = SchoolClass::create($payload);

        ActivityLogger::log('class.create', [
            'action_label' => 'Tambah Kelas',
            'module' => 'class',
            'target_type' => 'class',
            'target_id' => $createdClass->id,
            'target_label' => $createdClass->name,
            'description' => 'Menambahkan kelas baru: '.$createdClass->name,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kelas berhasil ditambahkan.',
            ]);
        }

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $current = auth()->user();

        if ($current->id === $user->id && $current->hasRole('admin')) {
            return back()->with('error', 'Admin tidak dapat reset password akun sendiri dari menu ini.');
        }

        $user->update([
            'password' => Hash::make('12345'),
        ]);

        return back()->with('success', "Password {$user->username} direset ke 12345.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $current = auth()->user();

        if ($current->id === $user->id) {
            return back()->with('error', 'Akun sendiri tidak dapat dihapus.');
        }

        if ($current->hasRole('admin') && $user->hasRole('superadmin')) {
            return back()->with('error', 'Admin tidak dapat menghapus superadmin.');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}
