@php
    $totalLogs = $logs->count();
    $totalExport = $logs->where('action', 'export')->count();
    $totalImport = $logs->where('action', 'import')->count();
    $lastBackup = $logs->first();
@endphp

<style>
    .backup-shell {
        --bak-ink: #1b2c3a;
        --bak-muted: #617b8f;
        --bak-border: #d6e2ed;
        --bak-soft: #f0f6fc;
        --bak-navy: #2a4967;
        --bak-blue: #336891;
        --bak-teal: #1c7d86;
        --bak-red: #a33f4d;
    }

    .backup-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(36, 70, 102, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2a4967 0%, #336891 55%, #1c7d86 100%);
    }

    .backup-chip {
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

    .backup-kpi {
        border: 1px solid var(--bak-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.9rem 1rem;
    }

    .backup-kpi .label {
        margin: 0;
        color: var(--bak-muted);
        text-transform: uppercase;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .backup-kpi .value {
        margin: 0.25rem 0 0;
        color: var(--bak-ink);
        font-size: 1.4rem;
        line-height: 1;
        font-weight: 800;
    }

    .backup-panel {
        border: 1px solid var(--bak-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 22px rgba(16, 35, 52, 0.06);
    }

    .backup-panel .panel-head {
        border-bottom: 1px dashed var(--bak-border);
        margin-bottom: 0.9rem;
        padding-bottom: 0.75rem;
    }

    .action-card {
        border: 1px solid var(--bak-border);
        border-radius: 14px;
        background: #fff;
        padding: 1rem;
        height: 100%;
    }

    .action-card.export {
        background: linear-gradient(180deg, #ffffff 0%, #f2fbf6 100%);
    }

    .action-card.import {
        background: linear-gradient(180deg, #ffffff 0%, #fff7ef 100%);
    }

    .log-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .log-table thead th {
        background: #e9f2fc;
        color: #2f4d68;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        font-weight: 800;
        white-space: nowrap;
        border-bottom: 1px solid var(--bak-border);
    }

    .log-table tbody tr:hover {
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

    .danger-note {
        border: 1px solid #f3c6cc;
        border-radius: 12px;
        background: #fdeef0;
        color: #8e2f3d;
        padding: 0.7rem 0.85rem;
        font-size: 0.82rem;
        font-weight: 600;
    }

    @media (max-width: 767.98px) {
        .backup-hero {
            border-radius: 16px;
        }
    }
</style>

<div class="backup-shell">
    <section class="backup-hero p-4 p-lg-5 mb-3">
        <span class="backup-chip mb-3">Database Backup</span>
        <h4 class="mb-2 fw-bold">Backup dan Restore Database</h4>
        <p class="mb-0 text-white-50">Jaga keamanan data dengan export rutin dan lakukan restore dari file SQL saat dibutuhkan.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="backup-kpi">
                <p class="label">Total Log</p>
                <p class="value">{{ $totalLogs }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="backup-kpi">
                <p class="label">Export</p>
                <p class="value text-success">{{ $totalExport }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="backup-kpi">
                <p class="label">Import</p>
                <p class="value" style="color: #a76a07;">{{ $totalImport }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="backup-kpi">
                <p class="label">Aktivitas Terakhir</p>
                <p class="value" style="font-size: 1rem;">
                    {{ $lastBackup ? $lastBackup->created_at->format('d M H:i') : '-' }}
                </p>
            </div>
        </div>
    </section>

    <section class="backup-panel p-3 p-lg-4 mb-3">
        <div class="panel-head">
            <h6 class="mb-1 fw-bold">Aksi Backup</h6>
            <small class="text-muted">Gunakan export untuk membuat snapshot terbaru, dan import untuk restore data dari file SQL.</small>
        </div>
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <div class="action-card export">
                    <h6 class="fw-bold mb-1">Export Database (.sql)</h6>
                    <p class="text-muted small mb-3">Generate file SQL dari data saat ini lalu download ke perangkat Anda.</p>
                    <form method="POST" action="{{ route('backup.export') }}">
                        @csrf
                        <button class="btn btn-success fw-semibold" type="submit">Export SQL</button>
                    </form>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="action-card import">
                    <h6 class="fw-bold mb-1">Import Database (.sql)</h6>
                    <p class="text-muted small mb-2">Restore data dari file SQL yang Anda pilih.</p>
                    <div class="danger-note mb-3">Perhatian: proses import dapat menimpa data yang sedang berjalan.</div>
                    <form method="POST" action="{{ route('backup.import') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="file" class="form-control mb-2" name="sql_file" accept=".sql,.txt" required>
                        <button class="btn btn-warning fw-semibold" type="submit" onclick="return confirm('Import akan menimpa data. Lanjutkan?')">Import SQL</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="backup-panel p-3 p-lg-4">
        <div class="panel-head d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Riwayat Backup</h6>
            <small class="text-muted">20 log terbaru</small>
        </div>
        <div class="table-responsive">
            <table class="table log-table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>File</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->user->name ?? '-' }}</td>
                            <td>
                                <span class="action-pill {{ $log->action === 'export' ? 'export' : 'import' }}">
                                    {{ strtoupper($log->action) }}
                                </span>
                            </td>
                            <td>{{ $log->file_name }}</td>
                            <td>{{ $log->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada log backup.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
