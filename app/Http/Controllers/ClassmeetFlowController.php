<?php

namespace App\Http\Controllers;

use App\Models\Classmeet;
use App\Models\ClassmeetEvent;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

class ClassmeetFlowController extends Controller
{
    public function index(): View
    {
        $classmeets = Classmeet::query()->latest('start_date')->get()->map(function (Classmeet $classmeet) {
            $totalDays = $classmeet->start_date && $classmeet->end_date
                ? max(1, $classmeet->start_date->diffInDays($classmeet->end_date) + 1)
                : 1;

            $classmeet->total_days = $totalDays;

            return $classmeet;
        });

        return $this->renderPage('admin.classmeet-flow', [
            'classmeets' => $classmeets,
            'events' => ClassmeetEvent::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $isAjax = $request->ajax() || $request->wantsJson() || $request->expectsJson();

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json([
                    'message' => 'Validasi gagal.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $payload = $validator->validated();
        $payload['is_active'] = $request->boolean('is_active');
        $payload['created_by'] = auth()->id();
        $createdClassmeet = null;

        try {
            DB::transaction(function () use ($payload, &$createdClassmeet): void {
                if ($payload['is_active']) {
                    Classmeet::query()->update(['is_active' => false]);
                }

                $createdClassmeet = Classmeet::create($payload);
            });
        } catch (Throwable) {
            if ($isAjax) {
                return response()->json([
                    'message' => 'Gagal menambahkan classmeet. Pastikan data tanggal valid lalu coba lagi.',
                ], 422);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan classmeet. Pastikan data tanggal valid lalu coba lagi.');
        }

        if ($createdClassmeet) {
            ActivityLogger::log('classmeet.create', [
                'action_label' => 'Tambah Classmeet',
                'module' => 'classmeet',
                'target_type' => 'classmeet',
                'target_id' => $createdClassmeet->id,
                'target_label' => $createdClassmeet->name,
                'description' => 'Menambahkan classmeet baru: '.$createdClassmeet->name,
                'metadata' => [
                    'start_date' => (string) $createdClassmeet->start_date,
                    'end_date' => (string) $createdClassmeet->end_date,
                    'is_active' => (bool) $createdClassmeet->is_active,
                ],
            ], $request);
        }

        if ($isAjax) {
            return response()->json([
                'message' => 'Classmeet berhasil ditambahkan.',
            ]);
        }

        return back()->with('success', 'Classmeet berhasil ditambahkan.');
    }

    public function update(Request $request, Classmeet $classmeet): RedirectResponse
    {
        $payload = $this->validateClassmeet($request);
        $payload['is_active'] = $request->boolean('is_active');

        try {
            DB::transaction(function () use ($payload, $classmeet): void {
                if ($payload['is_active']) {
                    Classmeet::query()->whereKeyNot($classmeet->id)->update(['is_active' => false]);
                }

                $classmeet->update($payload);
            });
        } catch (Throwable) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengubah classmeet. Pastikan data tanggal valid lalu coba lagi.');
        }

        ActivityLogger::log('classmeet.update', [
            'action_label' => 'Edit Classmeet',
            'module' => 'classmeet',
            'target_type' => 'classmeet',
            'target_id' => $classmeet->id,
            'target_label' => $classmeet->name,
            'description' => 'Mengubah data classmeet: '.$classmeet->name,
            'metadata' => [
                'start_date' => (string) $classmeet->start_date,
                'end_date' => (string) $classmeet->end_date,
                'is_active' => (bool) $classmeet->is_active,
            ],
        ], $request);

        return back()->with('success', 'Classmeet berhasil diubah.');
    }

    public function destroy(Classmeet $classmeet): RedirectResponse
    {
        $snapshot = [
            'id' => $classmeet->id,
            'name' => $classmeet->name,
            'start_date' => $classmeet->start_date?->format('Y-m-d'),
            'end_date' => $classmeet->end_date?->format('Y-m-d'),
            'is_active' => (bool) $classmeet->is_active,
        ];

        $classmeet->delete();

        ActivityLogger::log('classmeet.delete', [
            'action_label' => 'Hapus Classmeet',
            'module' => 'classmeet',
            'target_type' => 'classmeet',
            'target_id' => $snapshot['id'],
            'target_label' => $snapshot['name'],
            'description' => 'Menghapus classmeet ke recycle bin: '.$snapshot['name'],
            'metadata' => $snapshot,
        ]);

        return back()->with('success', 'Classmeet berhasil dipindahkan ke Recycle Bin.');
    }

    public function assignEventDay(Request $request, Classmeet $classmeet): RedirectResponse
    {
        $totalDays = (int) $classmeet->start_date->diffInDays($classmeet->end_date) + 1;

        $payload = $request->validate([
            'event_ids' => ['required', 'array', 'min:1'],
            'event_ids.*' => ['required', 'integer', 'exists:classmeet_events,id'],
            'day_number' => ['required', 'integer', 'min:1', 'max:'.$totalDays],
        ]);

        $eventDate = Carbon::parse($classmeet->start_date)->addDays((int) $payload['day_number'] - 1)->toDateString();

        ClassmeetEvent::query()
            ->whereIn('id', $payload['event_ids'])
            ->update([
                'classmeet_id' => $classmeet->id,
                'event_date' => $eventDate,
            ]);

        $count = count($payload['event_ids']);

        return back()->with('success', $count.' event berhasil dimasukkan ke Day '.$payload['day_number'].' untuk '.$classmeet->name.'.');
    }

    private function validateClassmeet(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);
    }
}
