<style>
    .profile-shell {
        --pro-ink: #1b2c3a;
        --pro-muted: #647d90;
        --pro-border: #d6e2ec;
        --pro-soft: #eef5fc;
        --pro-deep: #2b4f6a;
        --pro-blue: #3d7194;
        --pro-teal: #1f8687;
    }

    .profile-hero {
        border: 0;
        border-radius: 20px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 16px 30px rgba(30, 69, 97, 0.24);
        background:
            radial-gradient(130% 120% at 100% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 58%),
            linear-gradient(125deg, #2b4f6a 0%, #3d7194 55%, #1f8687 100%);
    }

    .profile-chip {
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

    .profile-panel {
        border: 1px solid var(--pro-border);
        border-radius: 16px;
        background: linear-gradient(180deg, #fff 0%, #f9fbfe 100%);
        box-shadow: 0 10px 22px rgba(16, 36, 53, 0.06);
    }

    .profile-panel .panel-head {
        border-bottom: 1px dashed var(--pro-border);
        margin-bottom: 0.85rem;
        padding-bottom: 0.75rem;
    }

    .identity-card {
        border: 1px solid var(--pro-border);
        border-radius: 14px;
        background: var(--pro-soft);
        padding: 0.9rem;
    }

    .identity-avatar {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid var(--pro-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        font-weight: 800;
        color: #325673;
        overflow: hidden;
    }

    .identity-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .identity-name {
        margin: 0;
        color: var(--pro-ink);
        font-size: 1rem;
        font-weight: 800;
    }

    .identity-sub {
        margin: 0;
        color: var(--pro-muted);
        font-size: 0.82rem;
    }

    .crop-canvas-wrap {
        width: 100%;
        max-width: 340px;
        margin: 0 auto;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--pro-border);
        background: #eef4fb;
    }

    #cropCanvas {
        width: 100%;
        aspect-ratio: 1 / 1;
        display: block;
        cursor: grab;
    }
</style>

<div class="profile-shell">
    <section class="profile-hero p-4 p-lg-5 mb-3">
        <span class="profile-chip mb-3">Profile</span>
        <h4 class="mb-2 fw-bold">Pengaturan Akun</h4>
        <p class="mb-0 text-white-50">Perbarui data profil dan ubah password akun Anda secara aman.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3">
        <div class="col-12 col-xl-4">
            <section class="profile-panel p-3 p-lg-4 h-100">
                <div class="panel-head">
                    <h6 class="mb-1 fw-bold">Ringkasan Akun</h6>
                    <small class="text-muted">Informasi identitas akun yang sedang login.</small>
                </div>
                <div class="identity-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="identity-avatar">
                            @if ($user->profile_picture)
                                <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Profile Picture">
                            @else
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <p class="identity-name">{{ $user->name }}</p>
                            <p class="identity-sub">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted">
                        Username: <strong>{{ $user->username }}</strong><br>
                        Telepon: <strong>{{ $user->phone_number ?: '-' }}</strong>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-8">
            <section class="profile-panel p-3 p-lg-4 h-100">
                <div class="panel-head">
                    <h6 class="mb-1 fw-bold">Edit Data Profil</h6>
                    <small class="text-muted">Untuk ganti password, isi password lama, lalu password baru dan konfirmasinya.</small>
                </div>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input class="form-control" name="username" value="{{ old('username', $user->username) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No Telepon</label>
                            <input class="form-control" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" class="form-control" name="profile_picture" id="profile_picture_input" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            <input type="hidden" name="profile_picture_cropped" id="profile_picture_cropped">
                            <small class="text-muted">Maks 2MB. Format: JPG, JPEG, PNG, WEBP. Setelah pilih foto, crop dulu sebelum simpan.</small>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            @if ($user->profile_picture)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="1" name="remove_profile_picture" id="remove_profile_picture">
                                    <label class="form-check-label" for="remove_profile_picture">
                                        Hapus profile picture saat simpan
                                    </label>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password Lama</label>
                            <input type="password" class="form-control" name="current_password" placeholder="Isi jika ingin ganti password">
                        </div>
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak diubah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Profile</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>

<div class="modal fade" id="profileCropModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="crop-canvas-wrap mb-3">
                    <canvas id="cropCanvas" width="320" height="320"></canvas>
                </div>
                <label class="form-label">Zoom</label>
                <input type="range" class="form-range" id="cropZoom" min="1" max="3" step="0.01" value="1">
                <div class="small text-muted">
                    Geser gambar dengan drag untuk menentukan area crop.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="applyCropBtn">Gunakan Hasil Crop</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const input = document.getElementById('profile_picture_input');
        const croppedInput = document.getElementById('profile_picture_cropped');
        const form = document.getElementById('profileForm');
        const modalEl = document.getElementById('profileCropModal');
        const canvas = document.getElementById('cropCanvas');
        const zoomInput = document.getElementById('cropZoom');
        const applyBtn = document.getElementById('applyCropBtn');
        const avatarImage = document.querySelector('.identity-avatar img');

        if (!input || !modalEl || !canvas || !zoomInput || !applyBtn) {
            return;
        }

        const ctx = canvas.getContext('2d');
        const cropModal = (window.bootstrap && window.bootstrap.Modal)
            ? new window.bootstrap.Modal(modalEl)
            : null;
        let image = null;
        let zoom = 1;
        let offsetX = 0;
        let offsetY = 0;
        let isDragging = false;
        let lastX = 0;
        let lastY = 0;
        let cropApplied = false;

        function draw() {
            if (!image) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                return;
            }

            const baseScale = Math.max(canvas.width / image.width, canvas.height / image.height);
            const scale = baseScale * zoom;
            const drawW = image.width * scale;
            const drawH = image.height * scale;
            const x = (canvas.width - drawW) / 2 + offsetX;
            const y = (canvas.height - drawH) / 2 + offsetY;

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#f5f9ff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(image, x, y, drawW, drawH);
        }

        function openCropModal() {
            if (cropModal) {
                cropModal.show();
                return;
            }
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
            modalEl.setAttribute('aria-modal', 'true');
            modalEl.removeAttribute('aria-hidden');
        }

        function closeCropModal() {
            if (cropModal) {
                cropModal.hide();
                return;
            }
            modalEl.classList.remove('show');
            modalEl.style.display = 'none';
            modalEl.setAttribute('aria-hidden', 'true');
            modalEl.removeAttribute('aria-modal');
            modalEl.dispatchEvent(new Event('hidden.bs.modal'));
        }

        modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (!cropModal) {
                    closeCropModal();
                }
            });
        });

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            croppedInput.value = '';
            cropApplied = false;
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const img = new Image();
                img.onload = function () {
                    image = img;
                    zoom = 1;
                    offsetX = 0;
                    offsetY = 0;
                    zoomInput.value = '1';
                    draw();
                    openCropModal();
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            if (!cropApplied) {
                input.value = '';
                croppedInput.value = '';
            }
        });

        zoomInput.addEventListener('input', function () {
            zoom = parseFloat(this.value || '1');
            draw();
        });

        function startDrag(clientX, clientY) {
            isDragging = true;
            lastX = clientX;
            lastY = clientY;
            canvas.style.cursor = 'grabbing';
        }

        function moveDrag(clientX, clientY) {
            if (!isDragging) return;
            offsetX += clientX - lastX;
            offsetY += clientY - lastY;
            lastX = clientX;
            lastY = clientY;
            draw();
        }

        function stopDrag() {
            isDragging = false;
            canvas.style.cursor = 'grab';
        }

        canvas.addEventListener('mousedown', function (e) {
            startDrag(e.clientX, e.clientY);
        });
        window.addEventListener('mousemove', function (e) {
            moveDrag(e.clientX, e.clientY);
        });
        window.addEventListener('mouseup', stopDrag);

        canvas.addEventListener('touchstart', function (e) {
            if (!e.touches[0]) return;
            startDrag(e.touches[0].clientX, e.touches[0].clientY);
        }, { passive: true });
        window.addEventListener('touchmove', function (e) {
            if (!e.touches[0]) return;
            moveDrag(e.touches[0].clientX, e.touches[0].clientY);
        }, { passive: true });
        window.addEventListener('touchend', stopDrag);

        applyBtn.addEventListener('click', function () {
            if (!image) return;
            const croppedData = canvas.toDataURL('image/jpeg', 0.9);
            croppedInput.value = croppedData;
            cropApplied = true;
            if (avatarImage) {
                avatarImage.src = croppedData;
            }
            closeCropModal();
        });

        if (form) {
            form.addEventListener('submit', function (e) {
                if (input.files && input.files.length > 0 && !croppedInput.value) {
                    e.preventDefault();
                    openCropModal();
                }
            });
        }
    })();
</script>
