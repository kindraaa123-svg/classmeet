@php
    $totalEvents = $events->count();
    $openEvents = $events->where('status', 'open')->count();
    $classmateCount = $classmates->count() + 1;
@endphp

<style>
    .student-events-shell { --sev-ink:#1b2e3c; --sev-muted:#637c90; --sev-border:#d5e1eb; --sev-soft:#eef5fc; }
    .student-events-hero { border:0; border-radius:20px; color:#fff; overflow:hidden; box-shadow:0 16px 30px rgba(24,67,100,.24); background:radial-gradient(130% 120% at 100% 0%, rgba(255,255,255,.18) 0%, transparent 58%),linear-gradient(125deg,#1f4769 0%,#2c6e9b 55%,#1d8a95 100%); }
    .student-chip { display:inline-flex; align-items:center; border-radius:999px; border:1px solid rgba(255,255,255,.35); background:rgba(255,255,255,.12); padding:.35rem .82rem; font-size:.78rem; font-weight:700; letter-spacing:.25px; }
    .student-kpi { border:1px solid var(--sev-border); border-radius:14px; background:#fff; padding:.85rem .95rem; }
    .student-kpi .label { margin:0; color:var(--sev-muted); font-size:.75rem; text-transform:uppercase; letter-spacing:.3px; font-weight:700; }
    .student-kpi .value { margin:.25rem 0 0; color:var(--sev-ink); font-size:1.42rem; line-height:1; font-weight:800; }
    .event-card-student { border:1px solid var(--sev-border); border-radius:16px; background:linear-gradient(180deg,#fff 0%,#f9fbfe 100%); box-shadow:0 10px 20px rgba(17,37,52,.06); }
    .event-card-student .card-head { border-bottom:1px dashed var(--sev-border); padding-bottom:.8rem; margin-bottom:.85rem; }
    .student-event-title { color:var(--sev-ink); font-size:1.05rem; font-weight:800; margin-bottom:.3rem; }
    .meta-line { color:var(--sev-muted); font-size:.82rem; }
    .status-tag { border-radius:999px; font-size:.68rem; font-weight:800; letter-spacing:.3px; text-transform:uppercase; padding:.3rem .62rem; }
    .status-tag.open { background:#def5eb; color:#137454; }
    .status-tag.draft { background:#fff1d9; color:#9a6909; }
    .status-tag.closed { background:#fde5e8; color:#9b3341; }
    .rule-box { border:1px solid var(--sev-border); border-radius:12px; background:var(--sev-soft); padding:.62rem .7rem; }
    .rule-box .k { color:var(--sev-muted); font-size:.76rem; font-weight:700; }
    .rule-box .v { color:var(--sev-ink); font-size:.87rem; font-weight:700; }
    .friend-list { border:1px dashed var(--sev-border); border-radius:12px; padding:.7rem .8rem; background:#fff; }
    .friend-list ul { margin-bottom:0; padding-left:1rem; color:var(--sev-muted); font-size:.85rem; }
</style>

<div class="student-events-shell">
    <section class="student-events-hero p-4 p-lg-5 mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="student-chip mb-3">Event Booking</span>
                <h4 class="mb-2 fw-bold">Classmeet Yang Bisa Didaftar</h4>
                <p class="mb-0 text-white-50">Klik booking pada event yang tersedia untuk mendaftarkan kelompokmu.</p>
            </div>
            <div class="text-lg-end">
                <div class="small text-white-50">Kelas</div>
                <div class="fw-semibold">{{ $userClass->name ?? '-' }}</div>
            </div>
        </div>
    </section>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-4"><div class="student-kpi"><p class="label">Event Tersedia</p><p class="value">{{ $totalEvents }}</p></div></div>
        <div class="col-6 col-lg-4"><div class="student-kpi"><p class="label">Event Open</p><p class="value text-success">{{ $openEvents }}</p></div></div>
        <div class="col-12 col-lg-4"><div class="student-kpi"><p class="label">Ukuran Kelas</p><p class="value">{{ $classmateCount }}</p></div></div>
    </section>

    @forelse ($events as $event)
        @php
            $classmatesRegistered = $event->registrations->filter(fn($reg) => optional($reg->student)->class_id === auth()->user()->class_id)->pluck('student.name')->values();
            $minMembers = max(1, (int) $event->min_members);
            $maxMembers = max($minMembers, (int) $event->max_members);
            $classmeetStartDate = $event->classmeet?->start_date ? \Illuminate\Support\Carbon::parse($event->classmeet->start_date) : null;
            $hasClassmeet = !is_null($event->classmeet);
            $registrationAllowedByClassmeet = $classmeetStartDate ? now()->lt($classmeetStartDate->startOfDay()) : false;
            $canQuickBook = $event->status === 'open' && $hasClassmeet && $registrationAllowedByClassmeet;
        @endphp

        <article class="event-card-student p-3 p-lg-4 mb-3">
            <div class="card-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                <div>
                    <div class="student-event-title">{{ $event->title }}</div>
                    <div class="meta-line">{{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'Tanggal belum ditentukan' }} | {{ $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '-' }} - {{ $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '-' }} | {{ $event->location ?: '-' }}</div>
                </div>
                <span class="status-tag {{ $event->status }}">{{ strtoupper($event->status) }}</span>
            </div>

            <div class="row g-2">
                <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Sifat Event</div><div class="v">{{ $event->is_mandatory ? 'Wajib' : 'Tidak Wajib' }}</div></div></div>
                <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Aturan Anggota</div><div class="v">{{ $minMembers }} - {{ $maxMembers }} siswa</div></div></div>
                <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Classmeet</div><div class="v">{{ $event->classmeet?->name ?? '-' }}</div></div></div>
                <div class="col-6 col-lg-3"><div class="rule-box h-100"><div class="k">Aksi</div><div class="v">Booking</div></div></div>
            </div>

            @if (! $registrationAllowedByClassmeet)
                <div class="alert alert-warning mt-3 mb-2 py-2">{{ $hasClassmeet ? 'Pendaftaran ditutup karena classmeet sudah mulai atau sudah lewat.' : 'Pendaftaran ditutup karena event belum terhubung ke classmeet.' }}</div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <div class="small text-muted">Klik booking untuk daftar kelompok ke event ini.</div>
                <form method="POST" action="{{ route('student.events.register', $event) }}">
                    @csrf
                    <input type="hidden" name="quick_booking" value="1">
                    <button class="btn btn-primary btn-sm" type="submit" {{ $canQuickBook ? '' : 'disabled' }}>Booking</button>
                </form>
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
        <div class="alert alert-info">Tidak ada event yang bisa dibooking saat ini.</div>
    @endforelse
</div>
