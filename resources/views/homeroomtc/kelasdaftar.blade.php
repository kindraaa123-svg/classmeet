@php
    $classSummaries = $classes->map(function ($class) use ($registeredIds) {
        $students = $class->students->filter(fn($student) => optional($student->role)->slug === 'student')->values();
        $total = $students->count();
        $registered = $students->whereIn('id', $registeredIds)->count();
        $unregistered = max(0, $total - $registered);

        return (object) [
            'id' => $class->id,
            'name' => $class->name,
            'students' => $students,
            'total' => $total,
            'registered' => $registered,
            'unregistered' => $unregistered,
        ];
    });

    $totalClasses = $classSummaries->count();
    $totalStudents = $classSummaries->sum('total');
    $totalRegistered = $classSummaries->sum('registered');
    $totalUnregistered = max(0, $totalStudents - $totalRegistered);
    $coverage = $totalStudents > 0 ? round(($totalRegistered / $totalStudents) * 100) : 0;
    $classmeetNotRegistered = $classmeetMonitoring->filter(fn ($item) => $item->is_not_registered_yet)->values();
@endphp

<style>
    .homeroom-shell {
        --hr-ink: #1d2d3b;
        --hr-muted: #657d90;
        --hr-border: #d6e2ec;
        --hr-soft: #edf5fc;
        --hr-deep: #2b4f6a;
        --hr-blue: #3a7090;
        --hr-teal: #1a8384;
    }

    .homeroom-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(31, 69, 96, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2b4f6a 0%, #3a7090 55%, #1a8384 100%);
    }

    .homeroom-chip {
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

    .homeroom-kpi {
        border: 1px solid var(--hr-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.85rem 0.95rem;
    }

    .homeroom-kpi .label {
        margin: 0;
        color: var(--hr-muted);
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .homeroom-kpi .value {
        margin: 0.25rem 0 0;
        color: var(--hr-ink);
        font-size: 1.4rem;
        line-height: 1;
        font-weight: 800;
    }

    .homeroom-panel {
        border: 1px solid var(--hr-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 20px rgba(17, 37, 52, 0.06);
    }

    .homeroom-panel .panel-head {
        border-bottom: 1px dashed var(--hr-border);
        padding-bottom: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .class-card {
        border: 1px solid var(--hr-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 16px rgba(14, 31, 46, 0.05);
    }

    .class-card .class-head {
        border-bottom: 1px dashed var(--hr-border);
        padding-bottom: 0.7rem;
        margin-bottom: 0.75rem;
    }

    .status-pill {
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        padding: 0.3rem 0.62rem;
    }

    .status-pill.ok {
        background: #def5eb;
        color: #137454;
    }

    .status-pill.no {
        background: #fde5e8;
        color: #9b3341;
    }

    .student-table thead th {
        background: #e9f2fc;
        color: #2f4d68;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        font-weight: 800;
        border-bottom: 1px solid var(--hr-border);
    }

    .classmeet-card {
        border: 1px solid var(--hr-border);
        border-radius: 12px;
        background: #fff;
        padding: 0.75rem 0.85rem;
    }

    .event-register-box {
        border: 1px dashed var(--hr-border);
        border-radius: 12px;
        background: #f9fcff;
        padding: 0.7rem 0.8rem;
        margin-bottom: 0.75rem;
    }
</style>

<div class="homeroom-shell">
    <section class="homeroom-hero p-4 p-lg-5 mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="homeroom-chip mb-3">Homeroom Monitoring</span>
                <h4 class="mb-2 fw-bold">Monitoring Pendaftaran Siswa</h4>
                <p class="mb-0 text-white-50">Pantau status daftar siswa per kelas untuk event classmeet yang dipilih.</p>
            </div>
            <form method="GET" class="w-100" style="max-width: 420px;">
                <label class="form-label text-white mb-1">Pilih Classmeet</label>
                <select name="classmeet_id" class="form-select" onchange="this.form.submit()">
                    @foreach ($classmeets as $classmeet)
                        <option value="{{ $classmeet->id }}" @selected($selectedClassmeet && $selectedClassmeet->id === $classmeet->id)>{{ $classmeet->name }} ({{ $classmeet->start_date?->format('d M Y') }} - {{ $classmeet->end_date?->format('d M Y') }})</option>
                    @endforeach
                </select>
            </form>
        </div>
    </section>

    <section class="homeroom-panel p-3 p-lg-4 mb-3">
        <div class="panel-head d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Status Pendaftaran Per Classmeet</h6>
            <small class="text-muted">Classmeet tanpa pendaftar murid: {{ $classmeetNotRegistered->count() }}</small>
        </div>

        @if ($classmeetMonitoring->isEmpty())
            <div class="alert alert-info mb-0">Belum ada classmeet untuk dipantau.</div>
        @else
            <div class="row g-2">
                @foreach ($classmeetMonitoring as $item)
                    <div class="col-12 col-xl-6">
                        <div class="classmeet-card">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    <small class="text-muted">
                                        {{ $item->start_date?->format('d M Y') }} - {{ $item->end_date?->format('d M Y') }} | {{ $item->events_count }} event
                                    </small>
                                </div>
                                @if ($item->is_not_registered_yet)
                                    <span class="badge text-bg-danger">Belum Ada Pendaftar</span>
                                @else
                                    <span class="badge text-bg-success">Sudah Ada Pendaftar</span>
                                @endif
                            </div>
                            <div class="small text-muted mt-1">
                                Murid terdaftar: <strong>{{ $item->registered_students }}</strong> | Belum daftar: <strong>{{ $item->unregistered_students }}</strong>
                                @if ($item->is_active)
                                    <span class="badge text-bg-primary ms-1">Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    @if (! $selectedClassmeet)
        <div class="alert alert-info">Belum ada classmeet untuk dipantau.</div>
    @else
        <section class="row g-2 g-lg-3 mb-3">
            <div class="col-6 col-lg-3">
                <div class="homeroom-kpi">
                    <p class="label">Total Kelas</p>
                    <p class="value">{{ $totalClasses }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="homeroom-kpi">
                    <p class="label">Total Siswa</p>
                    <p class="value text-info">{{ $totalStudents }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="homeroom-kpi">
                    <p class="label">Sudah Daftar</p>
                    <p class="value text-success">{{ $totalRegistered }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="homeroom-kpi">
                    <p class="label">Cakupan</p>
                    <p class="value">{{ $coverage }}%</p>
                </div>
            </div>
        </section>

        <section class="homeroom-panel p-3 p-lg-4">
            <div class="panel-head d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Rekap Per Kelas</h6>
                <small class="text-muted">Belum daftar: {{ $totalUnregistered }} siswa</small>
            </div>

            <div class="row g-3">
                @forelse ($classSummaries as $class)
                    <div class="col-12 col-xl-6">
                        <article class="class-card p-3">
                            @php
                                $registeredStudentsInEvent = $class->students->whereIn('id', $registeredIds)->values();
                                $targetMembers = max(1, (int) $class->total);
                                $eventRegistrations = $registeredByClassByEvent->get($class->id, collect());
                            @endphp
                            <div class="class-head d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $class->name }}</h6>
                                    <small class="text-muted">{{ $class->registered }} / {{ $class->total }} siswa sudah daftar</small>
                                </div>
                                <span class="status-pill {{ $class->unregistered === 0 ? 'ok' : 'no' }}">
                                    {{ $class->unregistered === 0 ? 'Lengkap' : $class->unregistered.' Belum' }}
                                </span>
                            </div>

                            <div class="event-register-box">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="fw-semibold">Pendaftar Classmeet {{ $selectedClassmeet->name }}</small>
                                    <span class="badge text-bg-primary">{{ $registeredStudentsInEvent->count() }}/{{ $targetMembers }}</span>
                                </div>
                                @if ($eventRegistrations->isEmpty())
                                    <small class="text-muted">Belum ada siswa dari kelas ini yang mendaftar classmeet ini.</small>
                                @else
                                    @foreach ($eventRegistrations as $eventTitle => $studentNames)
                                        <div class="small text-muted mb-1">
                                            <span class="fw-semibold text-dark">{{ $eventTitle }}:</span>
                                            {{ $studentNames->join(', ') }}
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table student-table table-sm mb-0 align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Username</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($class->students as $student)
                                            @php $isRegistered = $registeredIds->contains($student->id); @endphp
                                            <tr>
                                                <td>{{ $student->name }}</td>
                                                <td>{{ $student->username }}</td>
                                                <td>
                                                    @if ($isRegistered)
                                                        <span class="badge text-bg-success">Sudah Daftar</span>
                                                    @else
                                                        <span class="badge text-bg-danger">Belum Daftar</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-muted text-center">Tidak ada siswa di kelas ini.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info mb-0">Belum ada data kelas untuk wali kelas ini.</div>
                    </div>
                @endforelse
            </div>
        </section>
    @endif
</div>
