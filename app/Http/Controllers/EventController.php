<?php

namespace App\Http\Controllers;

use App\Models\Classmeet;
use App\Models\ClassmeetEvent;
use App\Support\SimpleXlsx;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class EventController extends Controller
{
    public function index(): View
    {
        if (auth()->user()->hasRole('student')) {
            return app(StudentRegistrationController::class)->booking();
        }

        return $this->renderPage('admin.event', [
            'events' => ClassmeetEvent::with(['classmeet'])
                ->withCount('registrations')
                ->orderByRaw('event_date IS NULL')
                ->latest('event_date')
                ->get(),
            'activeClassmeets' => Classmeet::query()->where('is_active', true)->orderBy('start_date')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'classmeet_id' => ['required', Rule::exists('classmeets', 'id')->where('is_active', true)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:draft,open,closed'],
            'is_mandatory' => ['nullable', 'boolean'],
            'min_members' => ['required', 'integer', 'min:1', 'max:100'],
            'max_members' => ['required', 'integer', 'min:1', 'max:100', 'gte:min_members'],
        ]);
        $payload['is_mandatory'] = $request->boolean('is_mandatory');
        $payload['event_date'] = null;

        $payload['created_by'] = auth()->id();

        $event = ClassmeetEvent::create($payload);

        ActivityLogger::log('event.create', [
            'action_label' => 'Tambah Event',
            'module' => 'event',
            'target_type' => 'classmeet_event',
            'target_id' => $event->id,
            'target_label' => $event->title,
            'description' => 'Menambahkan event: '.$event->title,
        ], $request);

        return back()->with('success', 'Event berhasil ditambahkan.');
    }

    public function update(Request $request, ClassmeetEvent $event): RedirectResponse|JsonResponse
    {
        $payload = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'classmeet_id' => ['required', Rule::exists('classmeets', 'id')->where('is_active', true)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:draft,open,closed'],
            'is_mandatory' => ['nullable', 'boolean'],
            'min_members' => ['required', 'integer', 'min:1', 'max:100'],
            'max_members' => ['required', 'integer', 'min:1', 'max:100', 'gte:min_members'],
        ]);
        $payload['is_mandatory'] = $request->boolean('is_mandatory');

        $event->update($payload);

        ActivityLogger::log('event.update', [
            'action_label' => 'Edit Event',
            'module' => 'event',
            'target_type' => 'classmeet_event',
            'target_id' => $event->id,
            'target_label' => $event->title,
            'description' => 'Mengubah event: '.$event->title,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Event berhasil diubah.',
            ]);
        }

        return back()->with('success', 'Event berhasil diubah.');
    }

    public function destroy(Request $request, ClassmeetEvent $event): RedirectResponse|JsonResponse
    {
        $eventId = $event->id;
        $eventTitle = $event->title;
        $event->delete();

        ActivityLogger::log('event.delete', [
            'action_label' => 'Hapus Event',
            'module' => 'event',
            'target_type' => 'classmeet_event',
            'target_id' => $eventId,
            'target_label' => $eventTitle,
            'description' => 'Menghapus event: '.$eventTitle,
        ], $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Event berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Event berhasil dihapus.');
    }

    public function exportXlsx(): BinaryFileResponse
    {
        $events = ClassmeetEvent::with('classmeet')
            ->orderByRaw('event_date IS NULL')
            ->latest('event_date')
            ->get();

        $rows = [[
            'event_id',
            'classmeet_name',
            'title',
            'description',
            'event_date',
            'start_time',
            'end_time',
            'location',
            'status',
            'is_mandatory',
            'min_members',
            'max_members',
        ]];

        foreach ($events as $event) {
            $rows[] = [
                (string) $event->id,
                (string) ($event->classmeet->name ?? ''),
                (string) $event->title,
                (string) ($event->description ?? ''),
                (string) ($event->event_date ?? ''),
                (string) ($event->start_time ? substr((string) $event->start_time, 0, 5) : ''),
                (string) ($event->end_time ? substr((string) $event->end_time, 0, 5) : ''),
                (string) ($event->location ?? ''),
                (string) $event->status,
                (string) ($event->is_mandatory ? '1' : '0'),
                (string) $event->min_members,
                (string) $event->max_members,
            ];
        }

        $binary = SimpleXlsx::export($rows);
        $filename = 'events_'.now()->format('Ymd_His').'.xlsx';
        $tmpPath = storage_path('app/temp_'.$filename);
        file_put_contents($tmpPath, $binary);

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function importXlsx(Request $request): RedirectResponse
    {
        $request->validate([
            'events_xlsx' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
        ]);

        $file = $request->file('events_xlsx');
        if (! $file) {
            return back()->with('error', 'File .xlsx event tidak ditemukan.');
        }

        try {
            $rows = SimpleXlsx::import($file->getRealPath());
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal membaca file event .xlsx: '.$e->getMessage());
        }

        if (count($rows) < 2) {
            return back()->with('error', 'File event .xlsx kosong atau tidak memiliki data.');
        }

        $header = array_map(fn ($item) => Str::lower(trim((string) $item)), $rows[0]);
        $headerIndex = array_flip($header);
        $requiredHeaders = ['classmeet_name', 'title', 'start_time', 'end_time', 'status', 'min_members', 'max_members'];
        foreach ($requiredHeaders as $requiredHeader) {
            if (! array_key_exists($requiredHeader, $headerIndex)) {
                return back()->with('error', "Header wajib '{$requiredHeader}' tidak ditemukan.");
            }
        }

        $activeClassmeets = Classmeet::query()
            ->where('is_active', true)
            ->get()
            ->keyBy(fn ($item) => Str::lower((string) $item->name));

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

            $eventId = $getValue('event_id');
            $classmeetName = Str::lower($getValue('classmeet_name'));
            $title = $getValue('title');
            $description = $getValue('description');
            $eventDateRaw = $getValue('event_date');
            $startTime = $getValue('start_time');
            $endTime = $getValue('end_time');
            $location = $getValue('location');
            $status = Str::lower($getValue('status'));
            $isMandatoryRaw = Str::lower($getValue('is_mandatory'));
            $minMembersRaw = $getValue('min_members');
            $maxMembersRaw = $getValue('max_members');

            if ($classmeetName === '' && $title === '' && $startTime === '' && $endTime === '') {
                continue;
            }

            if ($classmeetName === '' || $title === '' || $startTime === '' || $endTime === '' || $status === '' || $minMembersRaw === '' || $maxMembersRaw === '') {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: field wajib ada yang kosong.";
                continue;
            }

            $classmeet = $activeClassmeets->get($classmeetName);
            if (! $classmeet) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: classmeet_name '{$classmeetName}' tidak ditemukan/aktif.";
                continue;
            }

            if (! preg_match('/^\d{2}:\d{2}$/', $startTime) || ! preg_match('/^\d{2}:\d{2}$/', $endTime)) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: format jam harus HH:MM.";
                continue;
            }

            if ($eventDateRaw !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDateRaw)) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: event_date harus format YYYY-MM-DD.";
                continue;
            }

            if (! in_array($status, ['draft', 'open', 'closed'], true)) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: status harus draft/open/closed.";
                continue;
            }

            if (! is_numeric($minMembersRaw) || ! is_numeric($maxMembersRaw)) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: min_members dan max_members harus angka.";
                continue;
            }

            $minMembers = (int) $minMembersRaw;
            $maxMembers = (int) $maxMembersRaw;
            if ($minMembers < 1 || $maxMembers < 1 || $maxMembers < $minMembers) {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: rentang anggota tidak valid.";
                continue;
            }

            $payload = [
                'classmeet_id' => $classmeet->id,
                'title' => $title,
                'description' => $description !== '' ? $description : null,
                'event_date' => $eventDateRaw !== '' ? $eventDateRaw : null,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'location' => $location !== '' ? $location : null,
                'status' => $status,
                'is_mandatory' => in_array($isMandatoryRaw, ['1', 'true', 'yes', 'ya'], true),
                'min_members' => $minMembers,
                'max_members' => $maxMembers,
                'created_by' => auth()->id(),
            ];

            $event = null;
            if ($eventId !== '' && ctype_digit($eventId)) {
                $event = ClassmeetEvent::find((int) $eventId);
            }
            if (! $event) {
                $event = ClassmeetEvent::query()
                    ->where('classmeet_id', $classmeet->id)
                    ->where('title', $title)
                    ->first();
            }

            if ($event) {
                $event->update($payload);
                $updated++;
            } else {
                ClassmeetEvent::create($payload);
                $created++;
            }
        }

        $message = "Import event selesai. {$created} dibuat, {$updated} diperbarui, {$skipped} dilewati.";
        if (! empty($errors)) {
            $message .= ' '.implode(' | ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= ' ...';
            }
        }

        return back()->with(empty($errors) ? 'success' : 'error', $message);
    }
}
