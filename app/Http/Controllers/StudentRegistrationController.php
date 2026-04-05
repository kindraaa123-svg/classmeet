<?php

namespace App\Http\Controllers;

use App\Models\ClassmeetEvent;
use App\Models\ClassmeetRegistration;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentRegistrationController extends Controller
{
    public function booking(): View
    {
        $data = $this->buildStudentEventData();
        $availableEvents = $data['events']->filter(fn ($event) => ! $data['myRegistrations']->has($event->id))->values();

        return $this->renderPage('user.events-booking', [
            'events' => $availableEvents,
            'myRegistrations' => $data['myRegistrations'],
            'userClass' => $data['userClass'],
            'classmates' => $data['classmates'],
        ]);
    }

    public function index(): View
    {
        $data = $this->buildStudentEventData();
        $historyEvents = $data['events']->filter(fn ($event) => $data['myRegistrations']->has($event->id))->values();
        $registeredClassmeets = $historyEvents
            ->filter(fn ($event) => ! is_null($event->classmeet))
            ->map(fn ($event) => $event->classmeet)
            ->unique('id')
            ->values();

        return $this->renderPage('user.my-registrations', [
            'historyEvents' => $historyEvents,
            'myRegistrations' => $data['myRegistrations'],
            'registeredClassmeets' => $registeredClassmeets,
        ]);
    }

    public function register(Request $request, ClassmeetEvent $event): RedirectResponse
    {
        $user = auth()->user();

        if ($event->status !== 'open') {
            return back()->with('error', 'Event tidak dalam status pendaftaran dibuka.');
        }

        if (! $event->classmeet) {
            return back()->with('error', 'Event belum terhubung ke classmeet.');
        }

        $today = Carbon::today();
        $classmeetStart = Carbon::parse($event->classmeet->start_date)->startOfDay();
        if ($today->gte($classmeetStart)) {
            return back()->with('error', 'Pendaftaran ditutup karena classmeet sudah mulai atau sudah lewat.');
        }

        if (ClassmeetRegistration::where('event_id', $event->id)->where('student_id', $user->id)->exists()) {
            return back()->with('error', 'Anda sudah terdaftar pada event ini.');
        }

        $payload = $request->validate([
            'teammate_ids' => ['nullable', 'array'],
            'teammate_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
            'quick_booking' => ['nullable', 'boolean'],
        ]);

        $teammateIds = $payload['teammate_ids'] ?? [];

        if ($request->boolean('quick_booking') || empty($teammateIds)) {
            ClassmeetRegistration::create([
                'event_id' => $event->id,
                'student_id' => $user->id,
                'leader_id' => $user->id,
                'group_code' => 'GRP-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'registered_at' => now(),
            ]);
            ActivityLogger::log('registration.create', [
                'action_label' => 'Daftar Event',
                'module' => 'registration',
                'target_type' => 'classmeet_event',
                'target_id' => $event->id,
                'target_label' => $event->title,
                'description' => "{$user->name} mendaftar ke event {$event->title}.",
            ], $request, $user);

            return back()->with('success', 'Booking berhasil. Anda langsung terdaftar pada event ini.');
        }

        $minMembers = max(1, (int) $event->min_members);
        $maxMembers = max($minMembers, (int) $event->max_members);
        $memberIds = array_unique(array_merge([$user->id], $teammateIds));
        $memberCount = count($memberIds);

        if ($memberCount < $minMembers || $memberCount > $maxMembers) {
            return back()->with('error', "Jumlah anggota kelompok harus antara {$minMembers} sampai {$maxMembers} siswa.");
        }

        $members = User::with('role')->whereIn('id', $memberIds)->get();

        foreach ($members as $member) {
            if ($member->class_id !== $user->class_id || optional($member->role)->slug !== 'student') {
                return back()->with('error', 'Semua anggota kelompok harus siswa dari kelas yang sama.');
            }
        }

        $alreadyRegistered = ClassmeetRegistration::where('event_id', $event->id)
            ->whereIn('student_id', $memberIds)
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'Ada anggota kelompok yang sudah terdaftar di event ini.');
        }

        DB::transaction(function () use ($event, $user, $memberIds): void {
            $groupCode = 'GRP-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));

            foreach ($memberIds as $memberId) {
                ClassmeetRegistration::create([
                    'event_id' => $event->id,
                    'student_id' => $memberId,
                    'leader_id' => $user->id,
                    'group_code' => $groupCode,
                    'registered_at' => now(),
                ]);
            }
        });

        ActivityLogger::log('registration.create_group', [
            'action_label' => 'Daftar Event Kelompok',
            'module' => 'registration',
            'target_type' => 'classmeet_event',
            'target_id' => $event->id,
            'target_label' => $event->title,
            'description' => "{$user->name} mendaftarkan kelompok ke event {$event->title}.",
            'metadata' => [
                'member_count' => $memberCount,
            ],
        ], $request, $user);

        return back()->with('success', "Kelompok {$memberCount} orang berhasil didaftarkan ke event.");
    }

    public function unregister(ClassmeetEvent $event): RedirectResponse
    {
        $user = auth()->user();

        $myRegistration = ClassmeetRegistration::where('event_id', $event->id)
            ->where('student_id', $user->id)
            ->first();

        if (! $myRegistration) {
            return back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        if ($myRegistration->leader_id !== $user->id) {
            return back()->with('error', 'Hanya ketua kelompok yang dapat membatalkan pendaftaran kelompok.');
        }

        ClassmeetRegistration::where('event_id', $event->id)
            ->where('group_code', $myRegistration->group_code)
            ->delete();

        ActivityLogger::log('registration.delete', [
            'action_label' => 'Batal Daftar Event',
            'module' => 'registration',
            'target_type' => 'classmeet_event',
            'target_id' => $event->id,
            'target_label' => $event->title,
            'description' => "{$user->name} membatalkan pendaftaran event {$event->title}.",
            'metadata' => [
                'group_code' => $myRegistration->group_code,
            ],
        ], request(), $user);

        return back()->with('success', 'Pendaftaran kelompok berhasil dibatalkan.');
    }

    private function buildStudentEventData(): array
    {
        $user = auth()->user();

        $events = ClassmeetEvent::with(['registrations.student' => function ($query) use ($user) {
            $query->where('class_id', $user->class_id)->with('schoolClass');
        }, 'classmeet'])
            ->orderByRaw('event_date IS NULL')
            ->latest('event_date')
            ->get();

        $myRegistrations = ClassmeetRegistration::where('student_id', $user->id)
            ->get()
            ->keyBy('event_id');

        $classmates = User::with('role')
            ->where('class_id', $user->class_id)
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->get()
            ->filter(fn ($item) => optional($item->role)->slug === 'student')
            ->values();

        return [
            'events' => $events,
            'myRegistrations' => $myRegistrations,
            'userClass' => $user->schoolClass,
            'classmates' => $classmates,
        ];
    }
}
