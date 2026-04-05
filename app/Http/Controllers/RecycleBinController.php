<?php

namespace App\Http\Controllers;

use App\Models\AppActivityLog;
use App\Support\ActivityLogger;
use App\Models\ClassmeetEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecycleBinController extends Controller
{
    public function index(): View
    {
        $deleteLogs = AppActivityLog::query()
            ->where('action_key', 'event.delete')
            ->where('target_type', 'classmeet_event')
            ->orderBy('id')
            ->get()
            ->keyBy('target_id');

        $events = ClassmeetEvent::onlyTrashed()
            ->with('classmeet')
            ->latest('deleted_at')
            ->get()
            ->map(function (ClassmeetEvent $event) use ($deleteLogs) {
                $event->delete_log = $deleteLogs->get($event->id);

                return $event;
            });

        return $this->renderPage('superadmin.recyclebin', [
            'events' => $events,
        ]);
    }

    public function restore(int $classmeetId): RedirectResponse
    {
        $event = ClassmeetEvent::onlyTrashed()->findOrFail($classmeetId);
        $label = $event->title;
        $event->restore();

        ActivityLogger::log('event.restore', [
            'action_label' => 'Restore Event',
            'module' => 'recycle_bin',
            'target_type' => 'classmeet_event',
            'target_id' => $classmeetId,
            'target_label' => $label,
            'description' => 'Restore event dari recycle bin: '.$label,
        ]);

        return back()->with('success', 'Event berhasil direstore.');
    }

    public function forceDelete(int $classmeetId): RedirectResponse
    {
        $event = ClassmeetEvent::onlyTrashed()->findOrFail($classmeetId);
        $eventName = $event->title;
        $event->forceDelete();

        ActivityLogger::log('event.force_delete', [
            'action_label' => 'Delete Permanent Event',
            'module' => 'recycle_bin',
            'target_type' => 'classmeet_event',
            'target_id' => $classmeetId,
            'target_label' => $eventName,
            'description' => 'Menghapus permanen event: '.$eventName,
        ]);

        return back()->with('success', "Event {$eventName} dihapus permanen.");
    }

    public function restoreEvent(int $eventId): RedirectResponse
    {
        $event = ClassmeetEvent::onlyTrashed()->findOrFail($eventId);
        $label = $event->title;
        $event->restore();

        ActivityLogger::log('event.restore', [
            'action_label' => 'Restore Event',
            'module' => 'recycle_bin',
            'target_type' => 'classmeet_event',
            'target_id' => $eventId,
            'target_label' => $label,
            'description' => 'Restore event dari recycle bin: '.$label,
        ]);

        return back()->with('success', 'Event berhasil direstore.');
    }

    public function forceDeleteEvent(int $eventId): RedirectResponse
    {
        $event = ClassmeetEvent::onlyTrashed()->findOrFail($eventId);
        $label = $event->title;
        $event->forceDelete();

        ActivityLogger::log('event.force_delete', [
            'action_label' => 'Delete Permanent Event',
            'module' => 'recycle_bin',
            'target_type' => 'classmeet_event',
            'target_id' => $eventId,
            'target_label' => $label,
            'description' => 'Menghapus permanen event: '.$label,
        ]);

        return back()->with('success', "Event {$label} dihapus permanen.");
    }
}
