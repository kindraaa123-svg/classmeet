<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Alur Classmeet</h4>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h6 class="mb-3">Tambah Classmeet</h6>
        <form method="POST" action="{{ route('classmeet-flow.store') }}" id="addClassmeetForm">
            @csrf
            <div class="row g-2">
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
            <div class="mt-3 text-end">
                <button class="btn btn-primary" type="submit">Tambah Classmeet</button>
            </div>
        </form>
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
                        'Accept': 'application/json',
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

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Nama Classmeet</th>
                    <th>Status</th>
                    <th>Periode</th>
                    <th>Total Hari</th>
                    <th>Day</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classmeets as $classmeet)
                    @php
                        $classmeetEvents = $events->where('classmeet_id', $classmeet->id);
                    @endphp
                    <tr>
                        <td>{{ $classmeet->name }}</td>
                        <td>
                            @if ($classmeet->is_active)
                                <span class="badge text-bg-success">AKTIF</span>
                            @else
                                <span class="badge text-bg-secondary">NONAKTIF</span>
                            @endif
                        </td>
                        <td>{{ $classmeet->start_date?->format('d M Y') }} s/d {{ $classmeet->end_date?->format('d M Y') }}</td>
                        <td>{{ $classmeet->total_days }} hari</td>
                        <td>
                            @for ($day = 1; $day <= $classmeet->total_days; $day++)
                                <span class="badge text-bg-light border me-1 mb-1">Day {{ $day }}</span>
                            @endfor
                            <div class="mt-2 small text-muted">
                                @for ($day = 1; $day <= $classmeet->total_days; $day++)
                                    @php
                                        $dayDate = $classmeet->start_date?->copy()->addDays($day - 1)?->toDateString();
                                        $dayEvents = $classmeetEvents->where('event_date', $dayDate);
                                    @endphp
                                    <div>
                                        <strong>Day {{ $day }}:</strong>
                                        {{ $dayEvents->pluck('title')->join(', ') ?: '-' }}
                                    </div>
                                @endfor
                            </div>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#assignDayModal{{ $classmeet->id }}">Atur Day Event</button>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editClassmeetModal{{ $classmeet->id }}">Edit</button>
                        </td>
                    </tr>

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
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada classmeet. Tambahkan dulu dari form di atas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
