<?php

namespace App\Http\Controllers;

use App\Models\Classmeet;
use App\Models\ClassmeetRegistration;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassmeetRegistrationMonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $classmeets = Classmeet::query()->orderByDesc('start_date')->get();
        $selectedClassmeet = $this->resolveSelectedClassmeet($classmeets, $request->integer('classmeet_id'));

        $classes = SchoolClass::query()
            ->with(['students' => function ($query) {
                $query->whereHas('role', function ($roleQuery) {
                    $roleQuery->where('slug', 'student');
                });
            }])
            ->orderBy('name')
            ->get();

        $registeredStudentIds = collect();
        if ($selectedClassmeet) {
            $registeredStudentIds = ClassmeetRegistration::query()
                ->whereHas('event', function ($query) use ($selectedClassmeet) {
                    $query->where('classmeet_id', $selectedClassmeet->id);
                })
                ->pluck('student_id')
                ->unique();
        }

        $classSummaries = $classes->map(function (SchoolClass $class) use ($registeredStudentIds) {
            $students = $class->students;
            $studentIds = $students->pluck('id');
            $registeredCount = $studentIds->intersect($registeredStudentIds)->count();
            $totalStudents = $students->count();

            $class->total_students = $totalStudents;
            $class->registered_students = $registeredCount;
            $class->unregistered_students = max(0, $totalStudents - $registeredCount);
            $class->is_registered = $registeredCount > 0;

            return $class;
        });

        $unregisteredClasses = $classSummaries
            ->filter(fn ($class) => $class->total_students > 0 && ! $class->is_registered)
            ->values();

        return $this->renderPage('admin.classmeet-unregistered-classes', [
            'classmeets' => $classmeets,
            'selectedClassmeet' => $selectedClassmeet,
            'classSummaries' => $classSummaries,
            'unregisteredClasses' => $unregisteredClasses,
        ]);
    }

    private function resolveSelectedClassmeet($classmeets, ?int $classmeetId): ?Classmeet
    {
        if ($classmeets->isEmpty()) {
            return null;
        }

        if ($classmeetId) {
            $selected = $classmeets->firstWhere('id', $classmeetId);
            if ($selected) {
                return $selected;
            }
        }

        return $classmeets->firstWhere('is_active', true) ?: $classmeets->first();
    }
}
