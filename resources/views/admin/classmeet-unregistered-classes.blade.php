@php
    $totalClasses = $classSummaries->count();
    $classesWithStudents = $classSummaries->where('total_students', '>', 0)->count();
    $registeredClasses = $classSummaries->filter(fn ($class) => $class->total_students > 0 && $class->is_registered)->count();
    $unregisteredCount = $unregisteredClasses->count();
    $coverage = $classesWithStudents > 0 ? round(($registeredClasses / $classesWithStudents) * 100) : 0;
@endphp

<style>
    .monitor-shell {
        --mon-ink: #1c2b38;
        --mon-muted: #62798e;
        --mon-border: #d4dfeb;
        --mon-soft: #eff5fb;
        --mon-cyan: #1e607d;
        --mon-green: #11785f;
        --mon-red: #b2424f;
        --mon-yellow: #b07b14;
    }

    .monitor-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(22, 82, 115, 0.25);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 55%),
            linear-gradient(125deg, #1e607d 0%, #1a7c8f 55%, #21a39a 100%);
    }

    .monitor-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.8rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.2px;
    }

    .monitor-card {
        border: 1px solid var(--mon-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.9rem 1rem;
    }

    .monitor-card .label {
        color: var(--mon-muted);
        font-size: 0.75rem;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .monitor-card .value {
        color: var(--mon-ink);
        font-size: 1.45rem;
        line-height: 1;
        font-weight: 800;
        margin: 0;
    }

    .monitor-panel {
        border: 1px solid var(--mon-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        box-shadow: 0 10px 22px rgba(17, 35, 53, 0.06);
    }

    .monitor-panel .panel-head {
        border-bottom: 1px dashed var(--mon-border);
        padding-bottom: 0.7rem;
        margin-bottom: 0.85rem;
    }

    .class-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }

    .class-pill {
        border: 1px solid #f0c4ca;
        background: #fdecef;
        color: #8f2e3b;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.38rem 0.72rem;
        animation: classIn 0.35s ease both;
    }

    .monitor-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .monitor-table thead th {
        background: #e9f2fb;
        color: #304a62;
        border-bottom: 1px solid var(--mon-border);
        font-size: 0.78rem;
        letter-spacing: 0.25px;
        text-transform: uppercase;
        font-weight: 800;
        white-space: nowrap;
    }

    .monitor-table tbody tr:hover {
        background: #f5faff;
    }

    .status-tag {
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.35px;
        text-transform: uppercase;
        padding: 0.32rem 0.65rem;
    }

    .status-tag.tag-ok {
        background: #dcf4ec;
        color: #0f765a;
    }

    .status-tag.tag-no {
        background: #fde5e8;
        color: #9f3240;
    }

    .status-tag.tag-empty {
        background: #fff1d9;
        color: #946009;
    }

    @keyframes classIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="monitor-shell">
    <section class="monitor-hero p-4 p-lg-5 mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="monitor-chip mb-3">Classmeet Monitoring</span>
                <h4 class="fw-bold mb-2">Pemantauan Pendaftaran Per Kelas</h4>
                <p class="mb-0 text-white-50">Lihat kelas yang belum memiliki pendaftar dan pantau cakupan registrasi classmeet.</p>
            </div>
            @if ($selectedClassmeet)
                <div class="text-lg-end">
                    <div class="small text-white-50">Classmeet Aktif Ditampilkan</div>
                    <div class="fw-semibold">{{ $selectedClassmeet->name }}</div>
                </div>
            @endif
        </div>
    </section>

    @if ($classmeets->isEmpty())
        <div class="alert alert-warning">Belum ada data classmeet. Buat classmeet terlebih dahulu di menu Alur Classmeet.</div>
    @else
        <section class="monitor-panel p-3 p-lg-4 mb-3">
            <div class="panel-head">
                <h6 class="mb-1 fw-bold">Pilih Data Classmeet</h6>
                <small class="text-muted">Gunakan filter untuk melihat rekap pendaftaran pada classmeet tertentu.</small>
            </div>
            <form method="GET" action="{{ route('classmeet-monitoring.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-lg-9">
                    <label class="form-label">Classmeet</label>
                    <select class="form-select" name="classmeet_id" required>
                        @foreach ($classmeets as $classmeet)
                            <option value="{{ $classmeet->id }}" @selected($selectedClassmeet && $selectedClassmeet->id === $classmeet->id)>
                                {{ $classmeet->name }} ({{ $classmeet->start_date?->format('d M Y') }} - {{ $classmeet->end_date?->format('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-3 d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold">Tampilkan Monitoring</button>
                </div>
            </form>
        </section>

        <section class="row g-2 g-lg-3 mb-3">
            <div class="col-6 col-lg-3">
                <div class="monitor-card">
                    <div class="label">Total Kelas</div>
                    <p class="value">{{ $totalClasses }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="monitor-card">
                    <div class="label">Kelas Bersiswa</div>
                    <p class="value text-info">{{ $classesWithStudents }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="monitor-card">
                    <div class="label">Sudah Daftar</div>
                    <p class="value" style="color: var(--mon-green);">{{ $registeredClasses }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="monitor-card">
                    <div class="label">Cakupan</div>
                    <p class="value" style="color: var(--mon-cyan);">{{ $coverage }}%</p>
                </div>
            </div>
        </section>

        <section class="monitor-panel p-3 p-lg-4 mb-3">
            <div class="panel-head">
                <h6 class="mb-1 fw-bold">Kelas Yang Belum Daftar</h6>
                <small class="text-muted">Daftar kelas yang belum memiliki minimal satu siswa pendaftar.</small>
            </div>
            @if ($unregisteredCount === 0)
                <div class="alert alert-success mb-0">Semua kelas sudah memiliki minimal 1 siswa yang mendaftar pada classmeet ini.</div>
            @else
                <div class="class-pills">
                    @foreach ($unregisteredClasses as $class)
                        <span class="class-pill" style="animation-delay: {{ $loop->iteration * 60 }}ms;">
                            {{ $class->name }} ({{ $class->total_students }} siswa)
                        </span>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="monitor-panel p-3 p-lg-4">
            <div class="panel-head">
                <h6 class="mb-1 fw-bold">Detail Monitoring Per Kelas</h6>
                <small class="text-muted">Ringkasan jumlah siswa terdaftar dan belum terdaftar untuk setiap kelas.</small>
            </div>
            <div class="table-responsive">
                <table class="table monitor-table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Total Siswa</th>
                            <th>Sudah Daftar</th>
                            <th>Belum Daftar</th>
                            <th>Status Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classSummaries as $class)
                            <tr>
                                <td class="fw-semibold">{{ $class->name }}</td>
                                <td>{{ $class->total_students }}</td>
                                <td>{{ $class->registered_students }}</td>
                                <td>{{ $class->unregistered_students }}</td>
                                <td>
                                    @if ($class->total_students === 0)
                                        <span class="status-tag tag-empty">Tidak Ada Siswa</span>
                                    @elseif ($class->is_registered)
                                        <span class="status-tag tag-ok">Sudah Daftar</span>
                                    @else
                                        <span class="status-tag tag-no">Belum Daftar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
