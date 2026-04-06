@php
    $activeCount = $classmeets->where('is_active', true)->count();
    $assignedEventCount = $events->whereNotNull('classmeet_id')->count();
    $unassignedEventCount = $events->count() - $assignedEventCount;
@endphp

<style>
    .cmflow-page {
        --cm-ink: #0f2841;
        --cm-blue: #1f5f97;
        --cm-cyan: #3f93bb;
        --cm-gold: #f0bd57;
        --cm-soft: #edf4fa;
        --cm-white: #ffffff;
    }

    .cmflow-hero {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background: linear-gradient(125deg, #102e4c 0%, #1f5f97 55%, #3f93bb 100%);
        color: var(--cm-white);
        box-shadow: 0 16px 34px rgba(16, 46, 76, 0.28);
    }

    .cmflow-hero::before,
    .cmflow-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .cmflow-hero::before {
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(240, 189, 87, 0.34), rgba(240, 189, 87, 0));
        top: -80px;
        right: -80px;
    }

    .cmflow-hero::after {
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22), rgba(255, 255, 255, 0));
        bottom: -120px;
        left: -90px;
    }

    .cmflow-chip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        border-radius: 999px;
        padding: .38rem .85rem;
        font-size: .74rem;
        font-weight: 700;
        letter-spacing: .3px;
        text-transform: uppercase;
        border: 1px solid rgba(255, 255, 255, 0.45);
        background: rgba(255, 255, 255, 0.15);
    }

    .cmflow-title {
        font-size: clamp(1.35rem, 1.2rem + 1vw, 2rem);
        font-weight: 800;
        margin: .9rem 0 .45rem;
        line-height: 1.18;
    }

    .cmflow-subtitle {
        max-width: 780px;
        margin: 0;
        color: rgba(234, 244, 253, 0.95);
    }

    .cmflow-stat-card {
        border: 0;
        border-radius: 16px;
        background: var(--cm-white);
        box-shadow: 0 10px 24px rgba(20, 45, 76, 0.12);
        height: 100%;
    }

    .cmflow-stat-label {
        font-size: .76rem;
        color: #60778f;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .cmflow-stat-value {
        font-weight: 800;
        color: var(--cm-ink);
        font-size: 1.7rem;
        margin: .1rem 0 0;
    }

    .cmflow-form-card,
    .cmflow-list-card {
        border: 0;
        border-radius: 16px;
        background: var(--cm-white);
        box-shadow: 0 14px 30px rgba(18, 43, 72, 0.1);
    }

    .cmflow-form-card .form-label {
        font-size: .82rem;
        font-weight: 700;
        color: #305275;
    }

    .cmflow-form-card .form-control {
        border-color: #d2dfec;
    }

    .cmflow-form-card .form-control:focus {
        border-color: #4f8fc8;
        box-shadow: 0 0 0 .2rem rgba(50, 110, 170, 0.14);
    }

    .cmflow-list-title {
        font-size: 1.12rem;
        font-weight: 800;
        color: #163757;
    }

    .cmflow-classmeet-item {
        border: 1px solid #d9e5f1;
        border-radius: 14px;
        background: linear-gradient(180deg, #fff 0%, #f9fcff 100%);
    }

    .cmflow-classmeet-name {
        font-size: 1.04rem;
        font-weight: 800;
        color: #12395d;
    }

    .cmflow-period {
        font-size: .87rem;
        color: #4c6883;
        margin-top: .15rem;
    }

    .cmflow-day-chip {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: .3rem .65rem;
        margin: 0 .35rem .35rem 0;
        border: 1px solid #c2d6e8;
        background: #f4f9ff;
        color: #245481;
        font-size: .76rem;
        font-weight: 700;
    }

    .cmflow-day-list {
        display: grid;
        gap: .5rem;
    }

    .cmflow-day-row {
        border-radius: 10px;
        background: #f2f7fc;
        border: 1px solid #d6e4f2;
        padding: .5rem .65rem;
        font-size: .84rem;
    }

    .cmflow-day-row strong {
        color: #21476a;
    }

    .cmflow-day-row span {
        color: #41617f;
    }

    .cmflow-alert {
        border: 0;
        border-radius: 12px;
    }

    @media (max-width: 767.98px) {
        .cmflow-hero {
            border-radius: 14px;
        }

        .cmflow-stat-value {
            font-size: 1.4rem;
        }
    }
</style>

<div class="cmflow-page">
    <section class="cmflow-hero p-4 p-md-5 mb-4">
        <span class="cmflow-chip">Classmeet Flow</span>
        <h1 class="cmflow-title">Desain Alur Classmeet yang Rapi, Jelas, dan Siap Eksekusi</h1>
        <p class="cmflow-subtitle">Buat periode classmeet, tentukan status aktif, lalu atur event ke Day yang sesuai agar timeline kegiatan terkontrol dari satu halaman.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success cmflow-alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger cmflow-alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger cmflow-alert">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card cmflow-stat-card">
                <div class="card-body">
                    <div class="cmflow-stat-label">Total Classmeet</div>
                    <div class="cmflow-stat-value">{{ $classmeets->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card cmflow-stat-card">
                <div class="card-body">
                    <div class="cmflow-stat-label">Classmeet Aktif</div>
                    <div class="cmflow-stat-value">{{ $activeCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card cmflow-stat-card">
                <div class="card-body">
                    <div class="cmflow-stat-label">Event Terpasang</div>
                    <div class="cmflow-stat-value">{{ $assignedEventCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card cmflow-stat-card">
                <div class="card-body">
                    <div class="cmflow-stat-label">Event Belum Masuk</div>
                    <div class="cmflow-stat-value">{{ $unassignedEventCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card cmflow-form-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h2 class="h5 mb-0 fw-bold text-primary-emphasis">Tambah Classmeet Baru</h2>
                <span class="badge text-bg-light border">Sinkron otomatis ke timeline</span>
            </div>
            <form method="POST" action="{{ route('classmeet-flow.store') }}" id="addClassmeetForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Classmeet</label>
                        <input class="form-control" name="name" value="{{ old('name') }}" placeholder="Contoh: Classmeet Kenaikan Kelas 2026" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label d-block">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeCreate">
                            <label class="form-check-label" for="activeCreate">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button class="btn btn-primary px-4" type="submit">Tambah Classmeet</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card cmflow-list-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h2 class="cmflow-list-title mb-0">Timeline Classmeet</h2>
                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Klik "Atur Day Event" untuk mapping kegiatan</span>
            </div>

            <div class="d-grid gap-3">
                @forelse ($classmeets as $classmeet)
                    @php
                        $classmeetEvents = $events->where('classmeet_id', $classmeet->id);
                    @endphp
                    <article class="cmflow-classmeet-item p-3 p-md-4">
                        <div class="d-flex justify-content-between gap-3 flex-wrap mb-2">
                            <div>
                                <div class="cmflow-classmeet-name">{{ $classmeet->name }}</div>
                                <div class="cmflow-period">
                                    {{ $classmeet->start_date?->format('d M Y') }} s/d {{ $classmeet->end_date?->format('d M Y') }}
                                    <span class="ms-2 badge text-bg-light border">{{ $classmeet->total_days }} Hari</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-2 flex-wrap">
                                @if ($classmeet->is_active)
                                    <span class="badge text-bg-success">AKTIF</span>
                                @else
                                    <span class="badge text-bg-secondary">NONAKTIF</span>
                                @endif
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignDayModal{{ $classmeet->id }}">Atur Day Event</button>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editClassmeetModal{{ $classmeet->id }}">Edit</button>
                            </div>
                        </div>

                        <div class="mb-2">
                            @for ($day = 1; $day <= $classmeet->total_days; $day++)
                                <span class="cmflow-day-chip">Day {{ $day }}</span>
                            @endfor
                        </div>

                        <div class="cmflow-day-list">
                            @for ($day = 1; $day <= $classmeet->total_days; $day++)
                                @php
                                    $dayDate = $classmeet->start_date?->copy()->addDays($day - 1)?->toDateString();
                                    $dayEvents = $classmeetEvents->where('event_date', $dayDate);
                                @endphp
                                <div class="cmflow-day-row">
                                    <strong>Day {{ $day }}:</strong>
                                    <span>{{ $dayEvents->pluck('title')->join(', ') ?: 'Belum ada event.' }}</span>
                                </div>
                            @endfor
                        </div>
                    </article>

                    <div class="modal fade" id="assignDayModal{{ $classmeet->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('classmeet-flow.assign-day', $classmeet) }}">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Atur Event ke Day - {{ $classmeet->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <label class="form-label">Pilih Event (Bisa Banyak)</label>
                                            <div class="border rounded p-2" style="max-height: 220px; overflow:auto;">
                                                @forelse ($events as $event)
                                                    @php
                                                        $isAssignedToThisClassmeet = (int) $event->classmeet_id === (int) $classmeet->id;
                                                        $assignedDay = null;
                                                        if ($isAssignedToThisClassmeet && $event->event_date && $classmeet->start_date) {
                                                            $assignedDay = \Illuminate\Support\Carbon::parse($classmeet->start_date)->diffInDays(\Illuminate\Support\Carbon::parse($event->event_date)) + 1;
                                                        }
                                                    @endphp
                                                    <div class="form-check mb-1">
                                                        <input class="form-check-input" type="checkbox" name="event_ids[]" value="{{ $event->id }}" id="eventAssign{{ $classmeet->id }}_{{ $event->id }}" @checked($isAssignedToThisClassmeet)>
                                                        <label class="form-check-label" for="eventAssign{{ $classmeet->id }}_{{ $event->id }}">
                                                            {{ $event->title }}
                                                            <small class="text-muted">
                                                                @if ($event->classmeet)
                                                                    ({{ $event->classmeet->name }} - {{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('d M Y') : 'belum diatur' }})
                                                                    @if ($isAssignedToThisClassmeet && $assignedDay)
                                                                        | Day {{ $assignedDay }}
                                                                    @endif
                                                                @else
                                                                    (belum masuk classmeet)
                                                                @endif
                                                            </small>
                                                        </label>
                                                    </div>
                                                @empty
                                                    <small class="text-muted">Belum ada event.</small>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div>
                                            <label class="form-label">Masuk ke Day</label>
                                            <select class="form-select" name="day_number" required>
                                                @for ($day = 1; $day <= $classmeet->total_days; $day++)
                                                    <option value="{{ $day }}">Day {{ $day }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <small class="text-muted d-block mt-2">Saat disimpan, tanggal event akan otomatis mengikuti Day yang dipilih.</small>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-primary" @disabled($events->isEmpty())>Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="editClassmeetModal{{ $classmeet->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form id="editClassmeetForm{{ $classmeet->id }}" method="POST" action="{{ route('classmeet-flow.update', $classmeet) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Classmeet</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <label class="form-label">Nama Classmeet</label>
                                            <input class="form-control" name="name" value="{{ $classmeet->name }}" required>
                                        </div>
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label">Tanggal Mulai</label>
                                                <input type="date" class="form-control" name="start_date" value="{{ $classmeet->start_date?->format('Y-m-d') }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Tanggal Selesai</label>
                                                <input type="date" class="form-control" name="end_date" value="{{ $classmeet->end_date?->format('Y-m-d') }}" required>
                                            </div>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeEdit{{ $classmeet->id }}" @checked($classmeet->is_active)>
                                            <label class="form-check-label" for="activeEdit{{ $classmeet->id }}">Jadikan classmeet aktif</label>
                                        </div>
                                    </div>
                                </form>
                                <form id="deleteClassmeetForm{{ $classmeet->id }}" method="POST" action="{{ route('classmeet-flow.destroy', $classmeet) }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <div class="modal-footer justify-content-between">
                                    <button type="submit" form="deleteClassmeetForm{{ $classmeet->id }}" class="btn btn-danger" onclick="return confirm('Hapus classmeet ini?')">Hapus</button>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" form="editClassmeetForm{{ $classmeet->id }}" class="btn btn-primary">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 border rounded-3 bg-light-subtle">
                        Belum ada classmeet. Tambahkan dulu dari form di atas.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('addClassmeetForm');
        if (!form) {
            return;
        }

        const submitButton = form.querySelector('button[type="submit"]');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const originalText = submitButton ? submitButton.textContent : '';
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Menyimpan...';
            }

            try {
                const response = await fetch(form.action, {
                    method: form.method || 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: new FormData(form)
                });

                const contentType = response.headers.get('content-type') || '';
                const isJson = contentType.includes('application/json');
                const data = isJson ? await response.json() : {};
                const fallbackText = !isJson ? await response.text() : '';

                if (!response.ok) {
                    if (response.status === 422 && data.errors) {
                        const firstKey = Object.keys(data.errors)[0];
                        const firstError = firstKey ? data.errors[firstKey][0] : 'Validasi gagal.';
                        alert(firstError);
                    } else if (response.status === 419) {
                        alert('Sesi login habis. Refresh halaman lalu coba lagi.');
                    } else {
                        const serverMessage = data.message || (fallbackText ? fallbackText.slice(0, 180) : '');
                        alert(serverMessage || 'Gagal menambahkan classmeet.');
                    }
                    return;
                }

                if (!isJson) {
                    alert('Server tidak mengembalikan JSON. Refresh halaman lalu coba lagi.');
                    return;
                }

                form.reset();
                window.location.reload();
            } catch (error) {
                alert('Gagal mengirim data classmeet. Coba lagi.');
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            }
        });
    })();
</script>
