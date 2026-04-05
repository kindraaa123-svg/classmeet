@php
    $registeredCount = $historyEvents->count();
@endphp

<style>
    .myreg-shell { --mr-ink:#1b2e3c; --mr-muted:#637c90; --mr-border:#d5e1eb; --mr-soft:#eef5fc; }
    .myreg-hero { border:0; border-radius:20px; color:#fff; overflow:hidden; box-shadow:0 16px 30px rgba(24,67,100,.24); background:radial-gradient(130% 120% at 100% 0%, rgba(255,255,255,.18) 0%, transparent 58%),linear-gradient(125deg,#2f4a67 0%,#3d6b93 55%,#2b8895 100%); }
    .myreg-chip { display:inline-flex; align-items:center; border-radius:999px; border:1px solid rgba(255,255,255,.35); background:rgba(255,255,255,.12); padding:.35rem .82rem; font-size:.78rem; font-weight:700; letter-spacing:.25px; }
    .myreg-panel { border:1px solid var(--mr-border); border-radius:14px; background:#fff; padding:.85rem .95rem; }
    .myreg-card { border:1px solid var(--mr-border); border-radius:16px; background:linear-gradient(180deg,#fff 0%,#f9fbfe 100%); box-shadow:0 10px 20px rgba(17,37,52,.06); }
    .myreg-card .head { border-bottom:1px dashed var(--mr-border); padding-bottom:.8rem; margin-bottom:.85rem; }
    .myreg-classmeet-box { border:1px solid var(--mr-border); border-radius:14px; background:#fff; padding:.8rem .9rem; margin-bottom:.85rem; }
    .status-tag { border-radius:999px; font-size:.68rem; font-weight:800; letter-spacing:.3px; text-transform:uppercase; padding:.3rem .62rem; }
    .status-tag.open { background:#def5eb; color:#137454; }
    .status-tag.draft { background:#fff1d9; color:#9a6909; }
    .status-tag.closed { background:#fde5e8; color:#9b3341; }
</style>

<div class="myreg-shell">
    <section class="myreg-hero p-4 p-lg-5 mb-3">
        <span class="myreg-chip mb-3">Pendaftaran Saya</span>
        <h4 class="mb-2 fw-bold">Riwayat Booking Event</h4>
        <p class="mb-0 text-white-50">Semua event yang sudah kamu booking ada di sini.</p>
    </section>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <section class="myreg-panel mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="fw-semibold">Total Riwayat Pendaftaran</div>
            <small class="text-muted">Event yang sudah kamu booking.</small>
        </div>
        <span class="badge text-bg-primary">{{ $registeredCount }} event</span>
    </section>

    <section class="myreg-classmeet-box">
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

    @forelse ($historyEvents as $event)
        @php $myReg = $myRegistrations->get($event->id); @endphp
        <article class="myreg-card p-3 p-lg-4 mb-3">
            <div class="head d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                <div>
                    <div class="fw-bold">{{ $event->title }}</div>
                    <div class="small text-muted">{{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'Tanggal belum ditentukan' }} | {{ $event->location ?: '-' }} | {{ $event->classmeet?->name ?? '-' }}</div>
                </div>
                <span class="status-tag {{ $event->status }}">{{ strtoupper($event->status) }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">Group: <strong>{{ $myReg->group_code ?? '-' }}</strong></div>
                @if ($myReg && $myReg->leader_id === auth()->id())
                    <form method="POST" action="{{ route('student.events.unregister', $event) }}" onsubmit="return confirm('Batalkan pendaftaran seluruh anggota kelompok?')">@csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm" type="submit">Batalkan Kelompok</button>
                    </form>
                @else
                    <span class="badge text-bg-secondary">Anda anggota kelompok</span>
                @endif
            </div>
        </article>
    @empty
        <div class="alert alert-info">Belum ada riwayat pendaftaran.</div>
    @endforelse
</div>
