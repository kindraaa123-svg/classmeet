@php
    $roleCount = $roles->count();
    $menuCount = count($menus);
    $checkedCount = collect($matrix)->sum(fn ($row) => collect($row)->filter()->count());
@endphp

<style>
    .perm-shell {
        --perm-ink: #1b2c3a;
        --perm-muted: #617b8f;
        --perm-border: #d6e2ed;
    }

    .perm-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(36, 70, 102, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2f4f6d 0%, #3f6f95 55%, #1f7b88 100%);
    }

    .perm-chip {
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

    .perm-kpi {
        border: 1px solid var(--perm-border);
        border-radius: 14px;
        background: #fff;
        padding: 0.9rem 1rem;
    }

    .perm-kpi .label {
        margin: 0;
        color: var(--perm-muted);
        text-transform: uppercase;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .perm-kpi .value {
        margin: 0.25rem 0 0;
        color: var(--perm-ink);
        font-size: 1.4rem;
        line-height: 1;
        font-weight: 800;
    }

    .perm-panel {
        border: 1px solid var(--perm-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 22px rgba(16, 35, 52, 0.06);
    }

    .perm-panel .panel-head {
        border-bottom: 1px dashed var(--perm-border);
        margin-bottom: 0.9rem;
        padding-bottom: 0.75rem;
    }

    .perm-table thead th {
        background: #e9f2fc;
        color: #2f4d68;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        font-weight: 800;
        white-space: nowrap;
    }

    .perm-role-col {
        position: sticky;
        left: 0;
        z-index: 2;
        background: #f4f8fd;
    }

    .perm-table tbody tr:hover td {
        background: #f5faff;
    }

    .perm-check {
        width: 18px;
        height: 18px;
        margin: 0;
    }

    .perm-actionbar {
        border-top: 1px dashed var(--perm-border);
        margin-top: 0.8rem;
        padding-top: 0.9rem;
    }
</style>

<div class="perm-shell">
    <section class="perm-hero p-4 p-lg-5 mb-3">
        <span class="perm-chip mb-3">Sidebar Access</span>
        <h4 class="mb-2 fw-bold">Manajemen Hak Akses Sidebar</h4>
        <p class="mb-0 text-white-50">Atur menu sidebar yang dapat dilihat setiap role untuk menjaga kontrol akses tetap rapi.</p>
    </section>

    <section class="row g-2 g-lg-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="perm-kpi">
                <p class="label">Total Role</p>
                <p class="value">{{ $roleCount }}</p>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="perm-kpi">
                <p class="label">Total Sidebar</p>
                <p class="value text-info">{{ $menuCount }}</p>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="perm-kpi">
                <p class="label">Akses Aktif</p>
                <p class="value" style="color:#1f7b88;">{{ $checkedCount }}</p>
            </div>
        </div>
    </section>

    <section class="perm-panel p-3 p-lg-4">
        <div class="panel-head d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1 fw-bold">Matriks Akses Role x Sidebar</h6>
                <small class="text-muted">Centang jika menu sidebar boleh ditampilkan pada role terkait.</small>
            </div>
            <span class="badge text-bg-primary">Role x Sidebar</span>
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

        <form method="POST" action="{{ route('sidebar-access.update') }}">
            @csrf
            <div class="table-responsive">
                <table class="table perm-table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="perm-role-col" style="min-width: 200px;">Role</th>
                            @foreach ($menus as $menu)
                                <th class="text-center">{{ $menu['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <th class="perm-role-col">
                                    {{ $role->name }}
                                    <div class="small text-muted fw-normal">{{ $role->slug }}</div>
                                </th>
                                @foreach ($menus as $menuKey => $menu)
                                    @php
                                        $isLocked = $menuKey === 'sidebar_access' && $role->slug === 'superadmin';
                                    @endphp
                                    <td class="text-center">
                                        <input
                                            class="form-check-input perm-check"
                                            type="checkbox"
                                            name="access[{{ $role->id }}][]"
                                            value="{{ $menuKey }}"
                                            {{ !empty($matrix[$role->id][$menuKey]) ? 'checked' : '' }}
                                            {{ $isLocked ? 'disabled' : '' }}
                                        >
                                        @if ($isLocked)
                                            <input type="hidden" name="access[{{ $role->id }}][]" value="{{ $menuKey }}">
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="perm-actionbar d-flex justify-content-between align-items-center">
                <small class="text-muted">Perubahan akan langsung mempengaruhi menu sidebar tiap role.</small>
                <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Hak Akses</button>
            </div>
        </form>
    </section>
</div>
