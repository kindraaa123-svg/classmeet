<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

<style>
    .setting-shell {
        --set-ink: #1d2c38;
        --set-muted: #617b8f;
        --set-border: #d7e1eb;
        --set-soft: #eef5fb;
        --set-deep: #2f4f6d;
        --set-sky: #3f6f95;
        --set-sea: #1f7b88;
    }

    .setting-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(35, 71, 101, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2f4f6d 0%, #3f6f95 55%, #1f7b88 100%);
    }

    .setting-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.82rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.13);
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.25px;
    }

    .setting-panel {
        border: 1px solid var(--set-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f8fbfe 100%);
        box-shadow: 0 10px 22px rgba(16, 36, 53, 0.06);
    }

    .setting-panel .panel-head {
        border-bottom: 1px dashed var(--set-border);
        margin-bottom: 0.9rem;
        padding-bottom: 0.75rem;
    }

    .brand-preview {
        border: 1px solid var(--set-border);
        border-radius: 14px;
        background: var(--set-soft);
        padding: 0.85rem;
    }

    .brand-preview .logo-box {
        width: 82px;
        height: 82px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid var(--set-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .brand-preview .logo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-name {
        font-size: 1rem;
        font-weight: 800;
        color: var(--set-ink);
        margin-bottom: 0.1rem;
    }

    .preview-sub {
        color: var(--set-muted);
        font-size: 0.82rem;
        margin: 0;
    }

    @media (max-width: 767.98px) {
        .setting-hero {
            border-radius: 16px;
        }
    }

</style>

<div class="setting-shell">
    <section class="setting-hero p-4 p-lg-5 mb-3">
        <span class="setting-chip mb-3">Website Setting</span>
        <h4 class="mb-2 fw-bold">Konfigurasi Identitas Website</h4>
        <p class="mb-0 text-white-50">Atur nama website, logo, kontak, dan informasi pendukung untuk seluruh halaman aplikasi.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12 col-xl-4">
                <section class="setting-panel p-3 p-lg-4 h-100">
                    <div class="panel-head">
                        <h6 class="mb-1 fw-bold">Preview Branding</h6>
                        <small class="text-muted">Ringkasan tampilan brand yang sedang aktif.</small>
                    </div>

                    <div class="brand-preview mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="logo-box">
                                @if (!empty($websiteSetting?->website_logo))
                                    <img src="{{ asset('storage/'.$websiteSetting->website_logo) }}" alt="Logo saat ini">
                                @else
                                    <span class="small text-muted">No Logo</span>
                                @endif
                            </div>
                            <div>
                                <div class="preview-name">{{ old('website_name', $websiteSetting->website_name ?? 'Classmeet') }}</div>
                                <p class="preview-sub">{{ old('website_tagline', $websiteSetting->website_tagline ?? 'Sistem Informasi Kegiatan Sekolah') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Logo Website</label>
                        <input type="file" class="form-control" id="website_logo" name="website_logo" accept="image/*">
                        <input type="hidden" name="website_logo_cropped" id="website_logo_cropped">
                        <small class="text-muted">Setelah memilih gambar, modal crop akan muncul otomatis.</small>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-8">
                <section class="setting-panel p-3 p-lg-4 h-100">
                    <div class="panel-head">
                        <h6 class="mb-1 fw-bold">Detail Pengaturan</h6>
                        <small class="text-muted">Pastikan data sesuai identitas sekolah atau institusi.</small>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Website</label>
                            <input class="form-control" name="website_name" value="{{ old('website_name', $websiteSetting->website_name ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kontak Telepon</label>
                            <input class="form-control" name="contact_phone" value="{{ old('contact_phone', $websiteSetting->contact_phone ?? '') }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Tagline Website</label>
                            <input class="form-control" name="website_tagline" value="{{ old('website_tagline', $websiteSetting->website_tagline ?? '') }}" placeholder="Contoh: Sistem Informasi Kegiatan Sekolah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kontak Email</label>
                            <input type="email" class="form-control" name="contact_email" value="{{ old('contact_email', $websiteSetting->contact_email ?? '') }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="address" rows="2">{{ old('address', $websiteSetting->address ?? '') }}</textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Informasi Pendukung</label>
                            <textarea class="form-control" name="support_info" rows="4">{{ old('support_info', $websiteSetting->support_info ?? '') }}</textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Teks Ribbon Login</label>
                            <input class="form-control" name="login_ribbon_text" value="{{ old('login_ribbon_text', $websiteSetting->login_ribbon_text ?? '') }}" placeholder="Contoh: Portal Sekolah">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Judul Sambutan Login</label>
                            <input class="form-control" name="login_welcome_title" value="{{ old('login_welcome_title', $websiteSetting->login_welcome_title ?? '') }}" placeholder="Contoh: Selamat datang di portal kegiatan sekolah.">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Deskripsi Sambutan Login</label>
                            <textarea class="form-control" name="login_welcome_description" rows="3">{{ old('login_welcome_description', $websiteSetting->login_welcome_description ?? '') }}</textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Teks Bawah Judul Form Login</label>
                            <input class="form-control" name="login_form_lead" value="{{ old('login_form_lead', $websiteSetting->login_form_lead ?? '') }}" placeholder="Contoh: Silakan masuk menggunakan akun resmi sekolah Anda.">
                        </div>
                    </div>

                    <div class="mt-3 text-end">
                        <button class="btn btn-primary fw-semibold px-4" type="submit">Simpan Perubahan</button>
                    </div>
                </section>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="logoCropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Logo Website</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div style="max-height: 60vh; overflow: hidden;">
                    <img id="cropper_target" src="" alt="Crop target" style="display:block; max-width:100%;">
                </div>
                <small class="text-muted">Atur area crop, lalu klik Gunakan Hasil Crop.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="use_cropped_logo">Gunakan Hasil Crop</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
    window.addEventListener('load', function () {
        const input = document.getElementById('website_logo');
        const cropTarget = document.getElementById('cropper_target');
        const croppedInput = document.getElementById('website_logo_cropped');
        const useCropBtn = document.getElementById('use_cropped_logo');
        const modalEl = document.getElementById('logoCropModal');
        if (!input || !cropTarget || !croppedInput || !useCropBtn || !modalEl || !window.bootstrap) {
            return;
        }

        const modal = new window.bootstrap.Modal(modalEl);
        let cropper = null;

        input.addEventListener('change', function (e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (ev) {
                cropTarget.src = ev.target.result;
                modal.show();
            };
            reader.readAsDataURL(file);
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
            }
            cropper = new Cropper(cropTarget, {
                viewMode: 1,
                autoCropArea: 0.9,
                responsive: true,
                background: false,
                aspectRatio: 1
            });
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });

        useCropBtn.addEventListener('click', function () {
            if (!cropper) return;

            const squareCanvas = cropper.getCroppedCanvas({
                width: 600,
                height: 600,
                imageSmoothingQuality: 'high'
            });

            croppedInput.value = squareCanvas.toDataURL('image/png');
            modal.hide();
        });
    });
</script>
