@php
    $totalEvents = $events->count();
    $registeredEvents = $myRegistrations->count();
    $openEvents = $events->where('status', 'open')->count();
    $classmateCount = $classmates->count() + 1;
    $registeredClassmeets = $events
        ->filter(fn ($event) => $myRegistrations->has($event->id) && ! is_null($event->classmeet))
        ->map(fn ($event) => $event->classmeet)
        ->unique('id')
        ->values();
    $availableEvents = $events->filter(fn ($event) => ! $myRegistrations->has($event->id))->values();
    $historyEvents = $events->filter(fn ($event) => $myRegistrations->has($event->id))->values();
@endphp

<style>
    .student-events-shell {
        --sev-ink: #1b2e3c;
        --sev-muted: #637c90;
        --sev-border: #d5e1eb;
        --sev-soft: #eef5fc;
        --sev-deep: #1f4769;
        --sev-blue: #2c6e9b;
        --sev-green: #17775f;
        --sev-red: #a03d4a;
    }

    .student-events-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(24, 67, 100, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.18) 0%, transparent 58%),
            linear-gradient(125deg, #1f4769 0%, #2c6e9b 55%, #1d8a95 100%);
    }

    .student-chip {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.12);
        padding: 0.35rem 0.82rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.25px;
    }

    .student-kpi {
        border: 1px solid var(--sev-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.85rem 0.95rem;
    }

    .student-kpi .label {
        margin: 0;
        color: var(--sev-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        font-weight: 700;
    }

    .student-kpi .value {
        margin: 0.25rem 0 0;
        color: var(--sev-ink);
        font-size: 1.42rem;
        line-height: 1;
        font-weight: 800;
    }

    .event-card-student {
        border: 1px solid var(--sev-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #ffffff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 20px rgba(17, 37, 52, 0.06);
        animation: studentEventIn 0.4s ease both;
    }

    .event-card-student .card-head {
        border-bottom: 1px dashed var(--sev-border);
        padding-bottom: 0.8rem;
        margin-bottom: 0.85rem;
    }

    .student-event-title {
        color: var(--sev-ink);
        font-size: 1.05rem;
        font-weight: 800;
        margin-bottom: 0.3rem;
    }

    .meta-line {
        color: var(--sev-muted);
        font-size: 0.82rem;
    }

    .status-tag {
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        padding: 0.3rem 0.62rem;
    }

    .status-tag.open {
        background: #def5eb;
        color: #137454;
    }

    .status-tag.draft {
        background: #fff1d9;
        color: #9a6909;
    }

    .status-tag.closed {
        background: #fde5e8;
        color: #9b3341;
    }

    .rule-box {
        border: 1px solid var(--sev-border);
        border-radius: 12px;
        background: var(--sev-soft);
        padding: 0.62rem 0.7rem;
    }

    .rule-box .k {
        color: var(--sev-muted);
        font-size: 0.76rem;
        font-weight: 700;
    }

    .rule-box .v {
        color: var(--sev-ink);
        font-size: 0.87rem;
        font-weight: 700;
    }

    .friend-list {
        border: 1px dashed var(--sev-border);
        border-radius: 12px;
        padding: 0.7rem 0.8rem;
        background: #fff;
    }

    .friend-list ul {
        margin-bottom: 0;
        padding-left: 1rem;
        color: var(--sev-muted);
        font-size: 0.85rem;
    }

    .registered-classmeet-box {
        border: 1px solid var(--sev-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.8rem 0.9rem;
        margin-bottom: 0.85rem;
    }

    @keyframes studentEventIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="student-events-shell">
    <section class="student-events-hero p-4 p-lg-5 mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="student-chip mb-3">Pendaftaran Event</span>
                <h4 class="mb-2 fw-bold">Event Classmeet Siswa</h4>
                <p class="mb-0 text-white-50">Daftarkan kelompokmu ke event yang dibuka dan pantau status partisipasi kelas.</p>
            </div>
            <div class="text-lg-end">
                <div class="small text-white-50">Kelas</div>
                <div class="fw-semibold">{{ $userClass->name ?? '-' }}</div>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="student-kpi">
                <p class="label">Total Event</p>
                <p class="value">{{ $totalEvents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="student-kpi">
                <p class="label">Event Open</p>
                <p class="value text-success">{{ $openEvents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="student-kpi">
                <p class="label">Terdaftar</p>
                <p class="value text-info">{{ $registeredEvents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="student-kpi">
                <p class="label">Ukuran Kelas</p>
                <p class="value">{{ $classmateCount }}</p>
            </div>
        </div>
    </section>

    <section class="registered-classmeet-box">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="fw-semibold">Classmeet Yang Sudah Kamu Daftari</div>
                <small class="text-muted">Berdasarkan event yang sudah kamu ikuti.</small>
            </div>
            @if ($registeredClassmeets->isNotEmpty())
                <span class="badge text-bg-primary">{{ $registeredClassmeets->count() }} classmeet</span>
            @else
                <span class="badge text-bg-secondary">Kosong</span>
            @endif
        </div>
        @if ($registeredClassmeets->isNotEmpty())
            <div class="d-flex flex-wrap gap-2 mt-2">
                @foreach ($registeredClassmeets as $classmeet)
                    <span class="badge text-bg-light border px-3 py-2">{{ $classmeet->name }}</span>
                @endforeach
            </div>
        @else
            <div class="small text-muted mt-2">Belum ada classmeet yang kamu daftari.</div>
        @endif
    </section>

    <section class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0 fw-bold">Classmeet Yang Bisa Didaftar</h6>
            <span class="badge text-bg-success">{{ $availableEvents->count() }} event</span>
        </div>
        @forelse ($availableEvents as $event)
            @php
                $classmatesRegistered = $event->registrations
                    ->filter(fn($reg) => optional($reg->student)->class_id === auth()->user()->class_id)
                    ->pluck('student.name')
                    ->values();

                $minMembers = max(1, (int) $event->min_members);
                $maxMembers = max($minMembers, (int) $event->max_members);
                $maxSelectable = max(0, $maxMembers - 1);
                $minSelectable = max(0, $minMembers - 1);
                $enoughMembersForMin = (1 + $classmates->count()) >= $minMembers;
                $classmeetStartDate = $event->classmeet?->start_date ? \Illuminate\Support\Carbon::parse($event->classmeet->start_date) : null;
                $hasClassmeet = !is_null($event->classmeet);
                $registrationAllowedByClassmeet = $classmeetStartDate ? now()->lt($classmeetStartDate->startOfDay()) : false;
            @endphp

            <article class="event-card-student p-3 p-lg-4 mb-3" style="animation-delay: {{ $loop->iteration * 60 }}ms;">
                <div class="card-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                    <div>
                        <div class="student-event-title">{{ $event->title }}</div>
                        <div class="meta-line">
                            {{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'Tanggal belum ditentukan' }}
                            | {{ $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '-' }} - {{ $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '-' }}
                            | {{ $event->location ?: '-' }}
                        </div>
                    </div>
                    <span class="status-tag {{ $event->status }}">{{ strtoupper($event->status) }}</span>
                </div>

                <div class="row g-2">
                    <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Sifat Event</div><div class="v">{{ $event->is_mandatory ? 'Wajib' : 'Tidak Wajib' }}</div></div></div>
                    <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Aturan Anggota</div><div class="v">{{ $minMembers }} - {{ $maxMembers }} siswa</div></div></div>
                    <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Classmeet</div><div class="v">{{ $event->classmeet?->name ?? '-' }}</div></div></div>
                    <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Status Saya</div><div class="v">Belum Daftar</div></div></div>
                </div>

                @if (! $registrationAllowedByClassmeet)
                    <div class="alert alert-warning mt-3 mb-2 py-2">
                        {{ $hasClassmeet ? 'Pendaftaran ditutup karena classmeet sudah mulai atau sudah lewat.' : 'Pendaftaran ditutup karena event belum terhubung ke classmeet.' }}
                    </div>
                @endif
                @if (! $enoughMembersForMin)
                    <div class="alert alert-danger mt-3 mb-2 py-2">Siswa sekelas tidak mencukupi untuk minimal anggota event ini.</div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                    <div class="small text-muted">Kamu belum mendaftar ke event ini.</div>
                    <div class="text-end">
                        <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#groupRegisterModal{{ $event->id }}" {{ ($enoughMembersForMin && $registrationAllowedByClassmeet) ? '' : 'disabled' }}>
                            Daftarkan Kelompok
                        </button>
                    </div>
                </div>

                <div class="friend-list mt-3">
                    <div class="small fw-semibold mb-1">Teman sekelas yang sudah mendaftar event ini</div>
                    <ul>
                        @forelse ($classmatesRegistered as $friend)
                            <li>{{ $friend }}</li>
                        @empty
                            <li class="text-muted">Belum ada teman sekelas yang mendaftar.</li>
                        @endforelse
                    </ul>
                </div>
            </article>

            <div class="modal fade" id="groupRegisterModal{{ $event->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('student.events.register', $event) }}">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Daftar Kelompok Event</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="small text-muted mb-2">Ketua kelompok: <strong>{{ auth()->user()->name }}</strong>.</p>
                                <p class="small text-muted">Pilih anggota tambahan minimal <strong>{{ $minSelectable }}</strong> dan maksimal <strong>{{ $maxSelectable }}</strong> orang.</p>
                                @foreach ($classmates as $mate)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input teammate-check-{{ $event->id }}" type="checkbox" name="teammate_ids[]" value="{{ $mate->id }}" id="mate{{ $event->id }}_{{ $mate->id }}">
                                        <label class="form-check-label" for="mate{{ $event->id }}_{{ $mate->id }}">{{ $mate->name }} ({{ $mate->username }})</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Daftarkan Kelompok</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const checks = document.querySelectorAll('.teammate-check-{{ $event->id }}');
                    const maxSelectable = {{ $maxSelectable }};
                    checks.forEach(function (check) {
                        check.addEventListener('change', function () {
                            const selected = document.querySelectorAll('.teammate-check-{{ $event->id }}:checked').length;
                            if (selected > maxSelectable) {
                                this.checked = false;
                                alert('Maksimal pilih ' + maxSelectable + ' anggota tambahan untuk event ini.');
                            }
                        });
                    });
                })();
            </script>
        @empty
            <div class="alert alert-info">Tidak ada classmeet yang bisa didaftar saat ini.</div>
        @endforelse
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0 fw-bold">Riwayat Pendaftaran Saya</h6>
            <span class="badge text-bg-primary">{{ $historyEvents->count() }} event</span>
        </div>
        @forelse ($historyEvents as $event)
        @php
            $myReg = $myRegistrations->get($event->id);
            $classmatesRegistered = $event->registrations
                ->filter(fn($reg) => optional($reg->student)->class_id === auth()->user()->class_id)
                ->pluck('student.name')
                ->values();

            $minMembers = max(1, (int) $event->min_members);
            $maxMembers = max($minMembers, (int) $event->max_members);
            $maxSelectable = max(0, $maxMembers - 1);
            $minSelectable = max(0, $minMembers - 1);
            $enoughMembersForMin = (1 + $classmates->count()) >= $minMembers;
            $classmeetStartDate = $event->classmeet?->start_date ? \Illuminate\Support\Carbon::parse($event->classmeet->start_date) : null;
            $hasClassmeet = !is_null($event->classmeet);
            $registrationAllowedByClassmeet = $classmeetStartDate ? now()->lt($classmeetStartDate->startOfDay()) : false;
        @endphp

        <article class="event-card-student p-3 p-lg-4 mb-3" style="animation-delay: {{ $loop->iteration * 60 }}ms;">
            <div class="card-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                <div>
                    <div class="student-event-title">{{ $event->title }}</div>
                    <div class="meta-line">
                        {{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'Tanggal belum ditentukan' }}
                        | {{ $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '-' }} - {{ $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '-' }}
                        | {{ $event->location ?: '-' }}
                    </div>
                </div>
                <span class="status-tag {{ $event->status }}">{{ strtoupper($event->status) }}</span>
            </div>

            <div class="row g-2">
                <div class="col-6 col-lg-3">
                    <div class="rule-box h-100">
                        <div class="k">Sifat Event</div>
                        <div class="v">{{ $event->is_mandatory ? 'Wajib' : 'Tidak Wajib' }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="rule-box h-100">
                        <div class="k">Aturan Anggota</div>
                        <div class="v">{{ $minMembers }} - {{ $maxMembers }} siswa</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="rule-box h-100">
                        <div class="k">Classmeet</div>
                        <div class="v">{{ $event->classmeet?->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="rule-box h-100">
                        <div class="k">Status Saya</div>
                        <div class="v">Sudah Daftar</div>
                    </div>
                </div>
            </div>

            @if (! $registrationAllowedByClassmeet)
                <div class="alert alert-warning mt-3 mb-2 py-2">
                    {{ $hasClassmeet ? 'Pendaftaran ditutup karena classmeet sudah mulai atau sudah lewat.' : 'Pendaftaran ditutup karena event belum terhubung ke classmeet.' }}
                </div>
            @endif
            @if (! $enoughMembersForMin)
                <div class="alert alert-danger mt-3 mb-2 py-2">Siswa sekelas tidak mencukupi untuk minimal anggota event ini.</div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <div class="small text-muted">
                    Terdaftar pada kelompok: <strong>{{ $myReg->group_code ?? '-' }}</strong>
                </div>
                <div class="text-end">
                    @if ($myReg && $myReg->leader_id === auth()->id())
                        <form method="POST" action="{{ route('student.events.unregister', $event) }}" onsubmit="return confirm('Batalkan pendaftaran seluruh anggota kelompok?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Batalkan Kelompok</button>
                        </form>
                    @else
                        <span class="badge text-bg-secondary">Anda anggota kelompok</span>
                    @endif
                </div>
            </div>

            <div class="friend-list mt-3">
                <div class="small fw-semibold mb-1">Teman sekelas yang sudah mendaftar event ini</div>
                <ul>
                    @forelse ($classmatesRegistered as $friend)
                        <li>{{ $friend }}</li>
                    @empty
                        <li class="text-muted">Belum ada teman sekelas yang mendaftar.</li>
                    @endforelse
                </ul>
            </div>
        </article>
        @empty
            <div class="alert alert-info">Belum ada riwayat pendaftaran.</div>
        @endforelse
    </section>
</div>
