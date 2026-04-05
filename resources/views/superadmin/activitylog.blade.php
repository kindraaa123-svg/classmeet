@php
    $latestTime = $latestActivityAt ? \Illuminate\Support\Carbon::parse($latestActivityAt) : null;
@endphp

<style>
    .activity-shell {
        --act-ink: #1b2c3a;
        --act-muted: #617b8f;
        --act-border: #d6e2ed;
        --act-soft: #f0f6fc;
    }

    .activity-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(36, 70, 102, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2a4967 0%, #336891 55%, #1c7d86 100%);
    }

    .activity-chip {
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

    .activity-kpi {
        border: 1px solid var(--act-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.9rem 1rem;
    }

    .activity-kpi .label {
        margin: 0;
        color: var(--act-muted);
        text-transform: uppercase;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .activity-kpi .value {
        margin: 0.25rem 0 0;
        color: var(--act-ink);
        font-size: 1.4rem;
        line-height: 1;
        font-weight: 800;
    }

    .activity-panel {
        border: 1px solid var(--act-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 22px rgba(16, 35, 52, 0.06);
    }

    .activity-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .activity-table thead th {
        background: #e9f2fc;
        color: #2f4d68;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        font-weight: 800;
        white-space: nowrap;
        border-bottom: 1px solid var(--act-border);
    }

    .activity-table tbody tr:hover {
        background: #f5faff;
    }

    .action-pill {
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        padding: 0.3rem 0.62rem;
    }

    .action-pill.export {
        background: #ddf5e8;
        color: #126e4f;
    }

    .action-pill.import {
        background: #ffe8d8;
        color: #a15e08;
    }
</style>

<div class="activity-shell">
    @if (!empty($tableMissing))
        <div class="alert alert-warning">Tabel <code>app_activity_logs</code> belum ada. Jalankan <code>php artisan migrate</code> agar activity log bisa dicatat.</div>
    @endif

    <section class="activity-hero p-4 p-lg-5 mb-3">
        <span class="activity-chip mb-3">Activity Log</span>
        <h4 class="mb-2 fw-bold">Riwayat Aktivitas Sistem</h4>
        <p class="mb-0 text-white-50">Mencatat aktivitas user seperti login, logout, tambah/edit/hapus data, pendaftaran event, dan aksi lainnya.</p>
    </section>

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-6">
            <div class="activity-kpi">
                <p class="label">Total Log</p>
                <p class="value">{{ $totalLogs }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-6">
            <div class="activity-kpi">
                <p class="label">Aktivitas Terakhir</p>
                <p class="value" style="font-size: 1rem;">
                    {{ $latestTime ? $latestTime->format('d M Y H:i') : '-' }}
                </p>
            </div>
        </div>
    </section>

    <section class="activity-panel p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-bold">Daftar Aktivitas</h6>
            <small class="text-muted">Menampilkan {{ $logs->count() }} dari {{ $logs->total() }} data</small>
        </div>

        <div class="table-responsive">
            <table class="table activity-table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Datetime</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Target</th>
                        <th>IP Address</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('d M Y H:i:s') ?? '-' }}</td>
                            <td>{{ $log->actor_name ?? '-' }}</td>
                            <td>{{ $log->actor_role ?? '-' }}</td>
                            <td>{{ $log->action_label }}</td>
                            <td>{{ $log->module ?? '-' }}</td>
                            <td>{{ $log->target_label ?? '-' }}</td>
                            <td>{{ $log->ip_address ?? '-' }}</td>
                            <td>{{ $log->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data activity log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        @endif
    </section>
</div>
