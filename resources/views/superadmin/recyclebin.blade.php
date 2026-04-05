@php
    $totalItems = $events->count();
    $deletedToday = $events->filter(fn ($event) => optional($event->deleted_at)?->isToday())->count();
    $openItems = $events->where('status', 'open')->count();
    $closedItems = $events->where('status', 'closed')->count();
@endphp

<style>
    .rb-shell {
        --rb-ink: #1b2c3a;
        --rb-muted: #617b8f;
        --rb-border: #d6e2ed;
        --rb-soft: #f0f6fc;
    }

    .rb-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(36, 70, 102, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2f4f6d 0%, #3f6f95 55%, #1f7b88 100%);
    }

    .rb-chip {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.13);
        padding: 0.35rem 0.82rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.25px;
    }

    .rb-kpi {
        border: 1px solid var(--rb-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.9rem 1rem;
    }

    .rb-kpi .label {
        margin: 0;
        color: var(--rb-muted);
        text-transform: uppercase;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .rb-kpi .value {
        margin: 0.25rem 0 0;
        color: var(--rb-ink);
        font-size: 1.4rem;
        line-height: 1;
        font-weight: 800;
    }

    .rb-panel {
        border: 1px solid var(--rb-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 22px rgba(16, 35, 52, 0.06);
    }

    .rb-panel .panel-head {
        border-bottom: 1px dashed var(--rb-border);
        margin-bottom: 0.9rem;
        padding-bottom: 0.75rem;
    }

    .rb-table thead th {
        background: #e9f2fc;
        color: #2f4d68;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rb-table tbody tr:hover {
        background: #f5faff;
    }

    .status-pill {
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        padding: 0.3rem 0.62rem;
    }

    .status-pill.status-open {
        background: #ddf5e8;
        color: #126e4f;
    }

    .status-pill.status-draft {
        background: #fff1d8;
        color: #9a680a;
    }

    .status-pill.status-closed {
        background: #fde4e8;
        color: #9e3342;
    }

    @media (max-width: 767.98px) {
        .rb-hero {
            border-radius: 16px;
        }
    }
</style>

<div class="rb-shell">
    <section class="rb-hero p-4 p-lg-5 mb-3">
        <span class="rb-chip mb-3">Recycle Bin</span>
        <h4 class="mb-2 fw-bold">Event Classmeet Terhapus</h4>
        <p class="mb-0 text-white-50">Kelola event yang sudah dihapus: restore kembali atau hapus permanen.</p>
    </section>

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="rb-kpi">
                <p class="label">Total Item</p>
                <p class="value">{{ $totalItems }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="rb-kpi">
                <p class="label">Dihapus Hari Ini</p>
                <p class="value text-info">{{ $deletedToday }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="rb-kpi">
                <p class="label">Status Open</p>
                <p class="value text-success">{{ $openItems }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="rb-kpi">
                <p class="label">Status Closed</p>
                <p class="value" style="color:#9e3342;">{{ $closedItems }}</p>
            </div>
        </div>
    </section>

    <section class="rb-panel p-3 p-lg-4 mb-3">
        <div class="panel-head d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1 fw-bold">Daftar Event Terhapus</h6>
                <small class="text-muted">Data event classmeet yang dihapus tersimpan di sini.</small>
            </div>
            <span class="badge text-bg-secondary">{{ $totalItems }} item</span>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table rb-table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Classmeet</th>
                        <th>Status</th>
                        <th>Dihapus Oleh</th>
                        <th>IP Address</th>
                        <th>Waktu Delete</th>
                        <th>Yang Dihapus</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        @php
                            $log = $event->delete_log;
                            $whatDeleted = sprintf(
                                'Event: %s | Date: %s | Time: %s-%s | Status: %s',
                                $event->title,
                                $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('Y-m-d') : '-',
                                $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '-',
                                $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '-',
                                $event->status
                            );
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $event->title }}</td>
                            <td>{{ $event->classmeet?->name ?? '-' }}</td>
                            <td>
                                <span class="status-pill status-{{ $event->status }}">{{ strtoupper($event->status) }}</span>
                            </td>
                            <td>{{ $log->actor_name ?? '-' }}</td>
                            <td>{{ $log->ip_address ?? '-' }}</td>
                            <td>{{ $log?->created_at?->format('d M Y H:i:s') ?? ($event->deleted_at?->format('d M Y H:i:s') ?? '-') }}</td>
                            <td><small>{{ $whatDeleted }}</small></td>
                            <td class="text-center">
                                <form class="d-inline" method="POST" action="{{ route('recycle-bin.restore', $event->id) }}" onsubmit="return confirm('Restore event ini?')">
                                    @csrf
                                    <button class="btn btn-sm btn-success fw-semibold" type="submit">Restore</button>
                                </form>
                                <form class="d-inline" method="POST" action="{{ route('recycle-bin.force-delete', $event->id) }}" onsubmit="return confirm('Hapus permanen event ini? Data tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger fw-semibold" type="submit">Delete Permanent</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Recycle Bin event masih kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
