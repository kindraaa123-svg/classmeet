@php
    $totalUsers = $users->count();
    $totalStudents = $users->filter(fn ($user) => optional($user->role)->slug === 'student')->count();
    $totalClasses = $classes->count();
    $totalAdmins = $users->filter(fn ($user) => in_array(optional($user->role)->slug, ['admin', 'superadmin'], true))->count();
@endphp

<style>
    .users-shell {
        --usr-ink: #1a2a38;
        --usr-muted: #627b8f;
        --usr-border: #d6e1ec;
        --usr-soft: #f0f6fc;
        --usr-navy: #1b496d;
        --usr-cyan: #1b6f8a;
        --usr-teal: #188070;
        --usr-gold: #a77616;
    }

    .users-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 32px rgba(23, 67, 100, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #1b496d 0%, #1f5f80 52%, #1b6f8a 100%);
    }

    .users-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.82rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.25px;
    }

    .users-kpi {
        border: 1px solid var(--usr-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.9rem 1rem;
    }

    .users-kpi .label {
        margin: 0;
        color: var(--usr-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .users-kpi .value {
        margin: 0.25rem 0 0;
        font-size: 1.42rem;
        line-height: 1;
        font-weight: 800;
        color: var(--usr-ink);
    }

    .users-panel {
        border: 1px solid var(--usr-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 22px rgba(15, 35, 52, 0.06);
    }

    .users-panel .panel-head {
        border-bottom: 1px dashed var(--usr-border);
        margin-bottom: 0.85rem;
        padding-bottom: 0.75rem;
    }

    .role-pill {
        border-radius: 999px;
        padding: 0.26rem 0.6rem;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        border: 1px solid transparent;
    }

    .role-pill.role-student {
        background: #e8f5ff;
        border-color: #b7ddfa;
        color: #1d6ea4;
    }

    .role-pill.role-admin {
        background: #e7f5ef;
        border-color: #bde6d6;
        color: #157455;
    }

    .role-pill.role-superadmin {
        background: #fff1d9;
        border-color: #f0d3a3;
        color: #976106;
    }

    .role-pill.role-other {
        background: #eef2f6;
        border-color: #d8e0e8;
        color: #5b6e82;
    }

    .users-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .users-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        white-space: nowrap;
        background: #e9f2fc;
        color: #2f4c67;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        font-weight: 800;
        border-bottom: 1px solid var(--usr-border);
    }

    .users-table tbody tr:hover {
        background: #f5faff;
    }

    .class-chip {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        border: 1px solid #d5e4f2;
        background: #f2f8ff;
        color: #31577a;
        padding: 0.35rem 0.72rem;
        font-size: 0.8rem;
        font-weight: 700;
    }

    @media (max-width: 767.98px) {
        .users-hero {
            border-radius: 16px;
        }
    }
</style>

<div class="users-shell">
    <section class="users-hero p-4 p-lg-5 mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="users-chip mb-3">User Management</span>
                <h4 class="mb-2 fw-bold">Manajemen Akun Pengguna</h4>
                <p class="mb-0 text-white-50">Kelola akun user, role, kelas, serta reset password dari satu dashboard.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-outline-light fw-semibold" data-bs-toggle="modal" data-bs-target="#addClassModal">Tambah Kelas</button>
                <button class="btn btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#addUserModal">Tambah User</button>
            </div>
        </div>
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
            <div class="users-kpi">
                <p class="label">Total User</p>
                <p class="value">{{ $totalUsers }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="users-kpi">
                <p class="label">Total Siswa</p>
                <p class="value text-info">{{ $totalStudents }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="users-kpi">
                <p class="label">Admin + Superadmin</p>
                <p class="value" style="color: var(--usr-teal);">{{ $totalAdmins }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="users-kpi">
                <p class="label">Total Kelas</p>
                <p class="value" style="color: var(--usr-gold);">{{ $totalClasses }}</p>
            </div>
        </div>
    </section>

    <section class="users-panel p-3 p-lg-4 mb-3">
        <div class="panel-head d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold">Daftar User</h6>
                <small class="text-muted">{{ $users->count() }} akun</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-primary fw-semibold" href="{{ route('users.export.xlsx') }}">Export User .xlsx</a>
                <button class="btn btn-sm btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#importUsersModal">Import User .xlsx</button>
            </div>
        </div>
        <div class="table-responsive" style="max-height: 62vh;">
            <table class="table users-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No Telepon</th>
                        <th>Kelas</th>
                        <th>Role</th>
                        <th>Level</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        @php
                            $slug = $user->role->slug ?? '';
                            $roleClass = match ($slug) {
                                'student' => 'role-student',
                                'admin' => 'role-admin',
                                'superadmin' => 'role-superadmin',
                                default => 'role-other',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $user->username }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone_number ?: '-' }}</td>
                            <td>{{ $user->schoolClass->name ?? '-' }}</td>
                            <td><span class="role-pill {{ $roleClass }}">{{ $user->role->name ?? '-' }}</span></td>
                            <td>{{ $user->level ?: '-' }}</td>
                            <td class="text-end">
                                <form class="d-inline" method="POST" action="{{ route('users.reset-password', $user) }}" onsubmit="return confirm('Reset password user ini ke 12345?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-warning fw-semibold" type="submit">Reset 12345</button>
                                </form>
                                <form class="d-inline" method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger fw-semibold" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="users-panel p-3 p-lg-4">
        <div class="panel-head d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1 fw-bold">Daftar Kelas</h6>
                <small class="text-muted">Referensi kelas untuk penempatan user siswa.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-secondary fw-semibold" href="{{ route('users.classes.export.xlsx') }}">Export Kelas .xlsx</a>
                <button class="btn btn-sm btn-outline-secondary fw-semibold" data-bs-toggle="modal" data-bs-target="#importClassesModal">Import Kelas .xlsx</button>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @forelse ($classes as $class)
                <span class="class-chip">{{ $class->name }}{{ $class->grade_level ? ' | Tingkat '.$class->grade_level : '' }}</span>
            @empty
                <span class="text-muted">Belum ada data kelas.</span>
            @endforelse
        </div>
    </section>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.store') }}" id="addUserForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="alert alert-info mb-0 py-2">
                                Password default otomatis mengikuti <strong>username</strong> user saat dibuat.
                            </div>
                        </div>
                        <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
                        <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="name" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
                        <div class="col-md-6"><label class="form-label">No Telepon</label><input class="form-control" name="phone_number"></div>
                        <div class="col-md-6"><label class="form-label">Role</label>
                            <select class="form-select" name="role_id" required>
                                <option value="">- Pilih Role -</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Kelas</label>
                            <select class="form-select" name="class_id">
                                <option value="">- Tanpa Kelas -</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Level</label><input class="form-control" name="level" placeholder="Contoh: operator"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addClassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.classes.store') }}" id="addClassForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama Kelas</label><input class="form-control" name="name" placeholder="Contoh: XI IPA 1" required></div>
                    <div><label class="form-label">Tingkat Kelas</label><input class="form-control" name="grade_level" placeholder="Contoh: 11"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        function setupAjaxForm(formId, modalId) {
            const form = document.getElementById(formId);
            const modalEl = document.getElementById(modalId);
            if (!form || !modalEl) {
                return;
            }

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const submitButton = form.querySelector('button[type="submit"]');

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
                            alert(data.message || 'Terjadi kesalahan saat menyimpan data.');
                        }
                        return;
                    }

                    modal.hide();
                    form.reset();
                    window.location.reload();
                } catch (error) {
                    alert('Gagal mengirim data. Coba lagi.');
                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = originalText;
                    }
                }
            });
        }

        setupAjaxForm('addUserForm', 'addUserModal');
        setupAjaxForm('addClassForm', 'addClassModal');
    })();
</script>

<div class="modal fade" id="importUsersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.import.xlsx') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import User (.xlsx)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Header wajib: <strong>username, name, email, role_slug</strong>.<br>
                        Header opsional: phone_number, class_name, level, password.<br>
                        Jika kolom <strong>password</strong> kosong/tidak ada, password otomatis diisi sama dengan <strong>username</strong>.
                    </div>
                    <label class="form-label">File Excel (.xlsx)</label>
                    <input type="file" class="form-control" name="users_xlsx" accept=".xlsx" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="importClassesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.classes.import.xlsx') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Kelas (.xlsx)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Header wajib: <strong>class_name</strong>.<br>
                        Header opsional: grade_level.
                    </div>
                    <label class="form-label">File Excel Kelas (.xlsx)</label>
                    <input type="file" class="form-control" name="classes_xlsx" accept=".xlsx" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Import Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>
