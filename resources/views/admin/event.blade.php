@php
    $canManageEvent = auth()->user()->hasRole('admin') || auth()->user()->hasRole('superadmin');
    $totalEvents = $events->count();
    $openEvents = $events->where('status', 'open')->count();
    $draftEvents = $events->where('status', 'draft')->count();
    $closedEvents = $events->where('status', 'closed')->count();
@endphp

<style>
    .events-shell {
        --events-ink: #132230;
        --events-muted: #5f7388;
        --events-soft: #edf3f9;
        --events-border: #d8e2ec;
        --events-ocean: #0f4c81;
        --events-teal: #15808f;
        --events-amber: #b9770e;
        --events-rose: #a83f4e;
    }

    .events-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 18px 35px rgba(15, 76, 129, 0.25);
        background:
            radial-gradient(160% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 55%),
            linear-gradient(125deg, #0f4c81 0%, #10698a 55%, #15808f 100%);
    }

    .events-hero .hero-chip {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 0.35rem 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .events-kpi {
        border: 1px solid var(--events-border);
        background: #fff;
        border-radius: 14px;
        padding: 0.85rem 1rem;
    }

    .events-kpi .label {
        margin: 0;
        color: var(--events-muted);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .events-kpi .value {
        margin: 0.2rem 0 0;
        color: var(--events-ink);
        font-size: 1.45rem;
        font-weight: 800;
        line-height: 1;
    }

    .event-tile {
        height: 100%;
        border: 1px solid var(--events-border);
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfe 100%);
        border-radius: 16px;
        box-shadow: 0 10px 20px rgba(14, 40, 68, 0.06);
        animation: eventIn 0.45s ease both;
    }

    .event-tile .tile-head {
        border-bottom: 1px dashed var(--events-border);
        padding-bottom: 0.75rem;
    }

    .event-tile .event-title {
        color: var(--events-ink);
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 0.3rem;
    }

    .event-tile .meta {
        color: var(--events-muted);
        font-size: 0.83rem;
    }

    .status-pill {
        border-radius: 999px;
        padding: 0.32rem 0.68rem;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.45px;
        text-transform: uppercase;
    }

    .status-pill.status-open {
        background: #ddf5ec;
        color: #0f7a57;
    }

    .status-pill.status-draft {
        background: #fff1d8;
        color: #9a680a;
    }

    .status-pill.status-closed {
        background: #fde4e8;
        color: #9e3342;
    }

    .event-rule {
        border: 1px solid var(--events-border);
        background: var(--events-soft);
        border-radius: 12px;
        padding: 0.65rem 0.7rem;
        font-size: 0.82rem;
    }

    .event-rule .rule-key {
        color: var(--events-muted);
        font-weight: 700;
    }

    .event-rule .rule-value {
        color: var(--events-ink);
        font-weight: 700;
    }

    .event-description {
        color: var(--events-muted);
        font-size: 0.88rem;
        line-height: 1.45;
        min-height: 40px;
    }

    .event-tile .footer-line {
        border-top: 1px dashed var(--events-border);
        padding-top: 0.75rem;
        color: var(--events-muted);
        font-size: 0.83rem;
    }

    .empty-events {
        border: 1px dashed var(--events-border);
        border-radius: 16px;
        background: #f8fbff;
        color: var(--events-muted);
        text-align: center;
        padding: 2.6rem 1rem;
    }

    @keyframes eventIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 767.98px) {
        .events-hero {
            border-radius: 16px;
        }
    }
</style>

<div class="events-shell">
    <section class="events-hero p-4 p-lg-5 mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="hero-chip mb-3">Manajemen Event</span>
                <h4 class="mb-2 fw-bold">Jadwal dan Aturan Event Classmeet</h4>
                <p class="mb-0 text-white-50">Kelola jadwal, kuota anggota, dan status pembukaan pendaftaran event.</p>
            </div>
            @if ($canManageEvent)
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-light fw-semibold px-3" href="{{ route('events.export.xlsx') }}">Export .xlsx</a>
                    <button class="btn btn-outline-light fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#importEventsModal">Import .xlsx</button>
                    <button class="btn btn-light fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#addEventModal" @disabled($activeClassmeets->isEmpty())>Tambah Event</button>
                </div>
            @endif
        </div>
    </section>

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="events-kpi">
                <p class="label">Total Event</p>
                <p class="value">{{ $totalEvents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="events-kpi">
                <p class="label">Open</p>
                <p class="value text-success">{{ $openEvents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="events-kpi">
                <p class="label">Draft</p>
                <p class="value" style="color: var(--events-amber);">{{ $draftEvents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="events-kpi">
                <p class="label">Closed</p>
                <p class="value" style="color: var(--events-rose);">{{ $closedEvents }}</p>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($activeClassmeets->isEmpty())
        <div class="alert alert-warning">Belum ada classmeet aktif. Aktifkan classmeet dulu di menu Alur Classmeet sebelum menambah event.</div>
    @endif

    @if ($events->isEmpty())
        <div class="empty-events">
            <h6 class="fw-bold mb-1">Belum ada event</h6>
            <p class="mb-0">Tambahkan event baru untuk mulai menyusun agenda classmeet.</p>
        </div>
    @else
        <section class="row g-3">
            @foreach ($events as $event)
                @php
                    $statusText = strtoupper($event->status);
                    $statusClass = 'status-'.$event->status;
                @endphp
                <div class="col-12 col-xl-6">
                    <article class="event-tile p-3 p-lg-4" style="animation-delay: {{ $loop->iteration * 70 }}ms;">
                        <div class="tile-head d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="event-title">{{ $event->title }}</div>
                                <div class="meta">
                                    {{ $event->classmeet?->name ?? 'Belum terhubung classmeet' }}
                                </div>
                            </div>
                            <span class="status-pill {{ $statusClass }}">{{ $statusText }}</span>
                        </div>

                        <div class="row g-2 mt-1">
                            <div class="col-6">
                                <div class="event-rule h-100">
                                    <div class="rule-key">Tanggal Event</div>
                                    <div class="rule-value">{{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'Belum diatur' }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="event-rule h-100">
                                    <div class="rule-key">Jam Event</div>
                                    <div class="rule-value">
                                        {{ $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '-' }}
                                        -
                                        {{ $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="event-rule h-100">
                                    <div class="rule-key">Aturan Anggota</div>
                                    <div class="rule-value">{{ $event->min_members }} - {{ $event->max_members }} orang</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="event-rule h-100">
                                    <div class="rule-key">Sifat Event</div>
                                    <div class="rule-value">{{ $event->is_mandatory ? 'Wajib Diikuti' : 'Opsional' }}</div>
                                </div>
                            </div>
                        </div>

                        <p class="event-description mt-3 mb-3">{{ $event->description ?: 'Belum ada deskripsi event.' }}</p>

                        <div class="footer-line d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>Lokasi: <strong>{{ $event->location ?: '-' }}</strong></div>
                            <div>Pendaftar: <strong>{{ $event->registrations_count }}</strong></div>
                        </div>

                        @if ($canManageEvent)
                            <div class="d-flex justify-content-end mt-3">
                                <button class="btn btn-warning btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#editEventModal{{ $event->id }}">Edit Event</button>
                            </div>
                        @endif
                    </article>
                </div>

                <div class="modal fade" id="editEventModal{{ $event->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form id="editEventForm{{ $event->id }}" method="POST" action="{{ route('events.update', $event) }}" data-ajax-event="edit">
                                @csrf
                                @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label class="form-label">Classmeet Aktif</label>
                                        <select class="form-select" name="classmeet_id" required @disabled($activeClassmeets->isEmpty())>
                                            @forelse ($activeClassmeets as $classmeet)
                                                <option value="{{ $classmeet->id }}" @selected((int) $event->classmeet_id === (int) $classmeet->id)>{{ $classmeet->name }}</option>
                                            @empty
                                                <option value="">Belum ada classmeet aktif</option>
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="mb-2"><label class="form-label">Judul</label><input class="form-control" name="title" value="{{ $event->title }}" required></div>
                                    <div class="mb-2"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description">{{ $event->description }}</textarea></div>
                                    <div class="alert alert-info py-2 mb-2">
                                        Tanggal event mengikuti pengaturan Day di menu Alur Classmeet.
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6"><label class="form-label">Jam Mulai Event</label><input type="time" class="form-control" name="start_time" value="{{ $event->start_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->start_time)->format('H:i') : '' }}" required></div>
                                        <div class="col-6"><label class="form-label">Jam Selesai Event</label><input type="time" class="form-control" name="end_time" value="{{ $event->end_time ? \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->end_time)->format('H:i') : '' }}" required></div>
                                    </div>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="is_mandatory" value="1" id="mandatoryEdit{{ $event->id }}" @checked($event->is_mandatory)>
                                        <label class="form-check-label" for="mandatoryEdit{{ $event->id }}">Wajib Diikuti</label>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6"><label class="form-label">Min Anggota</label><input type="number" min="1" max="100" class="form-control" name="min_members" value="{{ $event->min_members }}" required></div>
                                        <div class="col-6"><label class="form-label">Max Anggota</label><input type="number" min="1" max="100" class="form-control" name="max_members" value="{{ $event->max_members }}" required></div>
                                    </div>
                                    <div class="mb-2"><label class="form-label">Lokasi</label><input class="form-control" name="location" value="{{ $event->location }}"></div>
                                    <div><label class="form-label">Status</label>
                                        <select class="form-select" name="status" required>
                                            @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $k => $v)
                                                <option value="{{ $k }}" @selected($event->status === $k)>{{ $v }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </form>
                            <form id="deleteEventForm{{ $event->id }}" method="POST" action="{{ route('events.destroy', $event) }}" class="d-none" data-ajax-event="delete">
                                @csrf
                                @method('DELETE')
                            </form>
                            <div class="modal-footer justify-content-between">
                                    <button type="submit" form="deleteEventForm{{ $event->id }}" class="btn btn-danger">Hapus</button>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" form="editEventForm{{ $event->id }}" class="btn btn-primary" @disabled($activeClassmeets->isEmpty())>Simpan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    @endif
</div>

<div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('events.store') }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tambah Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Classmeet Aktif</label>
                        <select class="form-select" name="classmeet_id" required @disabled($activeClassmeets->isEmpty())>
                            @forelse ($activeClassmeets as $classmeet)
                                <option value="{{ $classmeet->id }}">{{ $classmeet->name }}</option>
                            @empty
                                <option value="">Belum ada classmeet aktif</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label">Judul</label><input class="form-control" name="title" required></div>
                    <div class="mb-2"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description"></textarea></div>
                    <div class="alert alert-info py-2 mb-2">
                        Tanggal event akan otomatis mengikuti Day 1 classmeet, lalu dapat dipindahkan lewat menu Alur Classmeet.
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Jam Mulai Event</label><input type="time" class="form-control" name="start_time" required></div>
                        <div class="col-6"><label class="form-label">Jam Selesai Event</label><input type="time" class="form-control" name="end_time" required></div>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_mandatory" value="1" id="mandatoryCreate">
                        <label class="form-check-label" for="mandatoryCreate">Wajib Diikuti</label>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Min Anggota</label><input type="number" min="1" max="100" class="form-control" name="min_members" value="5" required></div>
                        <div class="col-6"><label class="form-label">Max Anggota</label><input type="number" min="1" max="100" class="form-control" name="max_members" value="5" required></div>
                    </div>
                    <div class="mb-2"><label class="form-label">Lokasi</label><input class="form-control" name="location"></div>
                    <div><label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="draft">Draft</option>
                            <option value="open" selected>Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary" @disabled($activeClassmeets->isEmpty())>Tambah</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="importEventsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('events.import.xlsx') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Event Classmeet (.xlsx)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Header wajib: <strong>classmeet_name, title, start_time, end_time, status, min_members, max_members</strong>.<br>
                        Header opsional: event_id, description, event_date, location, is_mandatory.<br>
                        Format jam: <strong>HH:MM</strong> (contoh 08:00).
                    </div>
                    <label class="form-label">File Excel Event (.xlsx)</label>
                    <input type="file" class="form-control" name="events_xlsx" accept=".xlsx" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Import Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const forms = document.querySelectorAll('form[data-ajax-event]');

        forms.forEach(function (form) {
            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                const type = form.getAttribute('data-ajax-event');
                if (type === 'delete' && !confirm('Hapus event ini?')) {
                    return;
                }

                const triggerButton = document.querySelector('button[form="' + form.id + '"]');
                const originalText = triggerButton ? triggerButton.textContent : '';
                if (triggerButton) {
                    triggerButton.disabled = true;
                    triggerButton.textContent = type === 'delete' ? 'Menghapus...' : 'Menyimpan...';
                }

                try {
                    const response = await fetch(form.action, {
                        method: form.method || 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(form)
                    });

                    const data = await response.json().catch(function () {
                        return {};
                    });

                    if (!response.ok) {
                        if (response.status === 422 && data.errors) {
                            const firstKey = Object.keys(data.errors)[0];
                            const firstError = firstKey ? data.errors[firstKey][0] : 'Validasi gagal.';
                            alert(firstError);
                        } else {
                            alert(data.message || 'Proses gagal.');
                        }
                        return;
                    }

                    const modalEl = form.closest('.modal');
                    if (modalEl) {
                        const instance = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
                        instance.hide();
                    }

                    window.location.reload();
                } catch (error) {
                    alert('Gagal memproses request. Coba lagi.');
                } finally {
                    if (triggerButton) {
                        triggerButton.disabled = false;
                        triggerButton.textContent = originalText;
                    }
                }
            });
        });
    })();
</script>
