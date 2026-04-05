<?php

namespace App\Http\Controllers;

use App\Models\Classmeet;
use App\Models\ClassmeetEvent;
use App\Models\ClassmeetRegistration;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $activeClassmeet = Classmeet::with(['events' => function ($query) {
            $query->withCount('registrations')
                ->orderBy('event_date')
                ->orderBy('start_time');
        }])
            ->where('is_active', true)
            ->orderBy('start_date')
            ->first();

        $activeClassmeetFlow = collect();
        if ($activeClassmeet && $activeClassmeet->start_date && $activeClassmeet->end_date) {
            $cursor = $activeClassmeet->start_date->copy();
            $endDate = $activeClassmeet->end_date->copy();
            $today = Carbon::today();

            $eventsByDate = $activeClassmeet->events
                ->filter(fn ($event) => ! empty($event->event_date))
                ->groupBy(function ($event) {
                    return Carbon::parse($event->event_date)->toDateString();
                });

            $dayNumber = 1;
            while ($cursor->lte($endDate)) {
                $dateKey = $cursor->toDateString();
                $activeClassmeetFlow->push((object) [
                    'day_number' => $dayNumber,
                    'date' => $cursor->copy(),
                    'events' => $eventsByDate->get($dateKey, collect()),
                    'is_today' => $cursor->isSameDay($today),
                    'is_past' => $cursor->lt($today),
                ]);

                $cursor->addDay();
                $dayNumber++;
            }
        }

        return $this->renderPage('all.home', [
            'user' => $user,
            'eventCount' => ClassmeetEvent::count(),
            'userCount' => User::count(),
            'classCount' => SchoolClass::count(),
            'registrationCount' => ClassmeetRegistration::count(),
            'latestEvents' => ClassmeetEvent::withCount('registrations')
                ->orderByRaw('event_date IS NULL')
                ->latest('event_date')
                ->take(6)
                ->get(),
            'activeClassmeet' => $activeClassmeet,
            'activeClassmeetFlow' => $activeClassmeetFlow,
        ]);
    }
}
