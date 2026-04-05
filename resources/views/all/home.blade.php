<style>
    .flow-shell {
        border: 0;
        border-radius: 16px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        box-shadow: 0 10px 22px rgba(16, 35, 52, 0.06);
    }

    .flow-day-card {
        border: 1px solid #d7e3ee;
        border-radius: 14px;
        background: #fff;
        height: 100%;
    }

    .flow-day-card.today {
        border-color: #72b8f0;
        box-shadow: 0 0 0 2px rgba(114, 184, 240, 0.2);
    }

    .flow-day-card.past {
        background: #f5f8fc;
    }

    .flow-event-item {
        border: 1px solid #d7e3ee;
        border-radius: 10px;
        padding: .5rem .6rem;
        background: #f8fbff;
    }
</style>

<div class="card dashboard-hero mb-4">
    <div class="card-body p-4 p-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <span class="hero-chip mb-2">Dashboard Classmeet</span>
                <h3 class="fw-bold mb-1">Selamat datang, {{ $user->name }}</h3>
                <p class="mb-0 text-white-50">Pantau event, partisipasi siswa, dan aktivitas classmeet dalam satu halaman.</p>
            </div>
            <div class="text-end">
                <div class="small text-white-50">Role Login</div>
                <div class="fw-semibold">{{ $user->role->name ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="stats-title">Total Event</div>
                <div class="stats-value">{{ $eventCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="stats-title">Total User</div>
                <div class="stats-value">{{ $userCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="stats-title">Total Kelas</div>
                <div class="stats-value">{{ $classCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="stats-title">Total Pendaftaran</div>
                <div class="stats-value">{{ $registrationCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card flow-shell mb-4">
    <div class="card-body p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="section-title mb-0">Alur Classmeet Aktif</div>
            @if ($activeClassmeet)
                <small class="text-muted">
                    {{ $activeClassmeet->name }} ({{ $activeClassmeet->start_date?->format('d M Y') }} - {{ $activeClassmeet->end_date?->format('d M Y') }})
                </small>
            @endif
        </div>

        @if (! $activeClassmeet)
            <div class="alert alert-info mb-0">Belum ada classmeet yang aktif.</div>
        @else
            <div class="row g-3">
                @foreach ($activeClassmeetFlow as $day)
                    <div class="col-md-6 col-xl-4">
                        <div class="flow-day-card p-3 {{ $day->is_today ? 'today' : '' }} {{ $day->is_past ? 'past' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-bold">Day {{ $day->day_number }}</div>
                                    <small class="text-muted">{{ $day->date->format('d M Y') }}</small>
                                </div>
                                @if ($day->is_today)
                                    <span class="badge text-bg-primary">Hari Ini</span>
                                @elseif ($day->is_past)
                                    <span class="badge text-bg-secondary">Selesai</span>
                                @else
                                    <span class="badge text-bg-info">Akan Datang</span>
                                @endif
                            </div>

                            @if ($day->events->isEmpty())
                                <small class="text-muted">Belum ada event pada hari ini.</small>
                            @else
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($day->events as $event)
                                        <div class="flow-event-item">
                                            <div class="fw-semibold">{{ $event->title }}</div>
                                            <small class="text-muted">
                                                {{ $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '-' }}
                                                -
                                                {{ $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '-' }}
                                                | {{ $event->location ?: '-' }}
                                            </small>
                                            <div class="small text-muted">Pendaftar: {{ $event->registrations_count }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <div class="section-title mb-0">Event Classmeet Terbaru</div>
</div>

<div class="row g-3">
    @forelse ($latestEvents as $event)
        @php
            $statusClass = match($event->status) {
                'open' => 'text-bg-success',
                'closed' => 'text-bg-danger',
                default => 'text-bg-secondary',
            };
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card event-card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0 pe-2">{{ $event->title }}</h6>
                        <span class="badge {{ $statusClass }}">{{ strtoupper($event->status) }}</span>
                    </div>

                    <div class="small text-secondary mb-2">
                        <div><strong>Tanggal Event:</strong> {{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'Belum ditentukan (atur di Alur Classmeet)' }}</div>
                        <div><strong>Lokasi:</strong> {{ $event->location ?: '-' }}</div>
                        <div>
                            <strong>Periode Daftar:</strong>
                            {{ $event->registration_start_date ? \Illuminate\Support\Carbon::parse($event->registration_start_date)->format('d M Y') : '-' }}
                            s/d
                            {{ $event->registration_end_date ? \Illuminate\Support\Carbon::parse($event->registration_end_date)->format('d M Y') : '-' }}
                        </div>
                    </div>

                    <p class="small text-muted mb-3">{{ $event->description ?: 'Belum ada deskripsi event.' }}</p>

                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top small">
                        <span class="text-muted">Pendaftar</span>
                        <strong>{{ $event->registrations_count }}</strong>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info mb-0">Belum ada event classmeet yang tersedia.</div>
        </div>
    @endforelse
</div>
