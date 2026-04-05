<?php

namespace App\Http\Controllers;

use App\Models\Classmeet;
use App\Models\ClassmeetEvent;
use App\Models\ClassmeetRegistration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeroomController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = auth()->user();
        $eventId = $request->integer('event_id');
        $selectedClassmeetId = $request->integer('classmeet_id');

        $classmeets = Classmeet::query()
            ->withCount('events')
            ->orderByDesc('start_date')
            ->get();

        if (! $selectedClassmeetId && $eventId) {
            $event = ClassmeetEvent::query()->select(['id', 'classmeet_id'])->find($eventId);
            $selectedClassmeetId = $event?->classmeet_id;
        }

        $selectedClassmeet = $selectedClassmeetId
            ? $classmeets->firstWhere('id', $selectedClassmeetId)
            : ($classmeets->firstWhere('is_active', true) ?: $classmeets->first());

        $classes = $teacher->homeroomClasses()->with(['students.role', 'students.schoolClass'])->get();
        $studentIds = $classes
            ->flatMap(fn ($class) => $class->students
                ->filter(fn ($student) => optional($student->role)->slug === 'student')
                ->pluck('id'))
            ->unique()
            ->values();

        $registeredByClassmeet = collect();
        if ($studentIds->isNotEmpty()) {
            $registeredByClassmeet = ClassmeetRegistration::query()
                ->whereIn('student_id', $studentIds)
                ->whereHas('event', fn ($query) => $query->whereNotNull('classmeet_id'))
                ->with(['event:id,classmeet_id'])
                ->get()
                ->groupBy(fn ($registration) => (string) optional($registration->event)->classmeet_id)
                ->map(fn ($rows) => $rows->pluck('student_id')->unique()->count());
        }

        $classmeetMonitoring = $classmeets->map(function (Classmeet $classmeet) use ($registeredByClassmeet, $studentIds) {
            $registeredStudents = (int) ($registeredByClassmeet[(string) $classmeet->id] ?? 0);
            $totalStudents = $studentIds->count();
            $unregisteredStudents = max(0, $totalStudents - $registeredStudents);

            return (object) [
                'id' => $classmeet->id,
                'name' => $classmeet->name,
                'start_date' => $classmeet->start_date,
                'end_date' => $classmeet->end_date,
                'is_active' => (bool) $classmeet->is_active,
                'events_count' => (int) $classmeet->events_count,
                'registered_students' => $registeredStudents,
                'unregistered_students' => $unregisteredStudents,
                'is_not_registered_yet' => $totalStudents > 0 && $registeredStudents === 0,
            ];
        });

        $registeredIds = collect();
        $registeredByClassByEvent = collect();
        if ($selectedClassmeet) {
            $selectedRegistrations = ClassmeetRegistration::query()
                ->whereIn('student_id', $studentIds)
                ->whereHas('event', fn ($query) => $query->where('classmeet_id', $selectedClassmeet->id))
                ->with([
                    'event:id,title,classmeet_id',
                    'student:id,name,class_id',
                ])
                ->get();

            $registeredIds = $selectedRegistrations->pluck('student_id');

            $registeredByClassByEvent = $selectedRegistrations
                ->filter(fn ($registration) => $registration->student && $registration->event)
                ->groupBy(fn ($registration) => (int) $registration->student->class_id)
                ->map(function ($byClass) {
                    return $byClass
                        ->groupBy(fn ($registration) => (string) $registration->event->title)
                        ->map(fn ($rows) => $rows->pluck('student.name')->filter()->unique()->values());
                });
        }

        return $this->renderPage('homeroomtc.kelasdaftar', [
            'classes' => $classes,
            'classmeets' => $classmeets,
            'selectedClassmeet' => $selectedClassmeet,
            'registeredIds' => $registeredIds,
            'registeredByClassByEvent' => $registeredByClassByEvent,
            'classmeetMonitoring' => $classmeetMonitoring,
        ]);
    }
}
