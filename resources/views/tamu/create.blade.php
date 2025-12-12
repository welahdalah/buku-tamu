<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <title>Tambah data</title>
</head>
<body>
<div class="min-vh-100 py-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <!-- Header -->
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold text-slate-800 mb-2">Registrasi Tamu</h1>
                    <p class="text-slate-600 mb-0">Silakan lengkapi data untuk pendaftaran kunjungan</p>
                </div>

                <!-- Main Form Card -->
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <form action="{{ route('tamu.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-4">
                                <!-- Left Column - Personal Info -->
                                <div class="col-lg-6">
                                    <div class="form-section">
                                        <h6 class="section-title">Informasi Personal</h6>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control modern-input" name="nama" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Jenis Kelamin</label>
                                            <select class="form-select modern-input" name="gender" required>
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="Laki">Laki-laki</option>
                                                <option value="PEREMPUAN">Perempuan</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Instansi/Perusahaan</label>
                                            <input type="text" class="form-control modern-input" name="instansi" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Alamat</label>
                                            <textarea class="form-control modern-input" name="alamat" rows="3" style="resize: none;"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">No. HP/WhatsApp</label>
                                            <input type="text" class="form-control modern-input" name="no_hp">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="text" class="form-control modern-input" name="email">
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column - Photo & Visit Info -->
                                <div class="col-lg-6">
                                    <!-- Photo Section -->
                                    <div class="form-section mb-4">
                                        <h6 class="section-title">Foto Identitas</h6>
                                        
                                        <div class="camera-container">
                                            <div class="camera-wrapper">
                                                <video id="webcam" autoplay playsinline style="display:none;"></video>
                                                <canvas id="canvas" style="display:none;"></canvas>
                                                <img id="photo-preview" class="d-none" alt="Preview Foto">
                                                <div id="camera-placeholder" class="camera-placeholder">
                                                    <i class="fas fa-camera mb-2"></i>
                                                    <p class="mb-0 small">Kamera akan aktif otomatis</p>
                                                </div>
                                            </div>
                                            
                                            <div class="camera-controls mt-3">
                                                <button type="button" id="take-photo" class="btn btn-primary btn-sm" disabled>
                                                    <i class="fas fa-camera me-1"></i>Ambil Foto
                                                </button>
                                                <button type="button" id="retake-photo" class="btn btn-outline-secondary btn-sm" disabled>
                                                    <i class="fas fa-redo me-1"></i>Ulangi
                                                </button>
                                            </div>
                                            <input type="hidden" id="photo-data" name="foto">
                                        </div>
                                    </div>

                                    <!-- Visit Information -->
                                    <div class="form-section">
                                        <h6 class="section-title">Informasi Kunjungan</h6>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Berkunjung</label>
                                            <input type="date" class="form-control modern-input" id="tgl_berkunjung" name="tgl_berkunjung" required readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Bertemu Dengan</label>
                                            <select class="form-select modern-input" name="ket" required>
                                            <option value="">Pilih Bertemu</option>
                                            @foreach(App\Models\Bertemu::all() as $orang)
                                                <option value="{{ $orang->nama }}">{{ $orang->nama }}</option>
                                            @endforeach
                                        </select>
                                        </div>

                                        <div class="mb-3">
                                        <label class="form-label">Keperluan</label>
                                        <select class="form-select modern-input" name="tujuan" required>
                                            <option value="">Pilih Keperluan</option>
                                            @foreach(App\Models\Keperluan::all() as $keperluan)
                                                <option value="{{ $keperluan->nama }}">{{ $keperluan->nama }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                <a href="{{ route('tamu.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Modern Color Palette */
:root {
    --primary-color: #3b82f6;
    --primary-hover: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --border-color: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --bg-light: #f8fafc;
}

/* Typography */
.text-slate-800 { color: var(--text-primary) !important; }
.text-slate-600 { color: var(--text-secondary) !important; }

/* Form Sections */
.form-section {
    margin-bottom: 1.5rem;
}

.section-title {
    color: var(--text-primary);
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--border-color);
    position: relative;
}

.section-title::before {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 30px;
    height: 2px;
    background: var(--primary-color);
}

/* Modern Form Controls */
.modern-input {
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    background: white;
}

.modern-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

.form-label {
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

/* Camera Section */
.camera-container {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1rem;
}

.camera-wrapper {
    position: relative;
    width: 100%;
    height: 300px;
    border-radius: 8px;
    overflow: hidden;
    background: var(--bg-light);
    display: flex;
    align-items: center;
    justify-content: center;
}

.camera-placeholder {
    text-align: center;
    color: var(--text-secondary);
}

.camera-placeholder i {
    font-size: 2rem;
    color: var(--secondary-color);
}

#webcam, #photo-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

.camera-controls {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

/* Buttons */
.btn {
    border-radius: 8px;
    font-weight: 500;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
    border: none;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
}

.btn-outline-secondary {
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    background: white;
}

.btn-outline-secondary:hover {
    background: var(--bg-light);
    border-color: var(--secondary-color);
    color: var(--text-primary);
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Card */
.card {
    background: white;
    border: 1px solid var(--border-color);
}

/* Responsive */
@media (max-width: 768px) {
    .camera-wrapper {
        height: 180px;
    }
    
    .container {
        padding: 0 1rem;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const photoPreview = document.getElementById('photo-preview');
    const takeBtn = document.getElementById('take-photo');
    const retakeBtn = document.getElementById('retake-photo');
    const photoInput = document.getElementById('photo-data');
    const placeholder = document.getElementById('camera-placeholder');
    let stream = null;

    // Set canvas size
    canvas.width = 320;
    canvas.height = 240;

    // Fungsi untuk memulai kamera
    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { 
                    width: { ideal: 320 },
                    height: { ideal: 240 },
                    facingMode: 'user' 
                },
                audio: false 
            });
            video.srcObject = stream;
            video.style.display = 'block';
            placeholder.style.display = 'none';
            takeBtn.disabled = false;
        } catch (err) {
            console.error("Error accessing camera: ", err);
            placeholder.innerHTML = `
                <i class="fas fa-exclamation-triangle mb-2" style="font-size: 2rem; color: #ef4444;"></i>
                <p class="mb-0 small text-danger">Tidak dapat mengakses kamera</p>
                <p class="mb-0 small text-muted">Pastikan izin kamera telah diberikan</p>
            `;
            takeBtn.disabled = true;
        }
    }

    // Set tanggal otomatis
    const today = new Date();
    const day = String(today.getDate()).padStart(2, '0');
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const year = today.getFullYear();
    document.getElementById('tgl_berkunjung').value = `${year}-${month}-${day}`;

    // Mulai kamera otomatis saat halaman dimuat
    startCamera();

    // Ambil foto
    takeBtn.addEventListener('click', function() {
        if (!stream) return;
        
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        const imageData = canvas.toDataURL('image/jpeg', 0.8);
        photoPreview.src = imageData;
        photoInput.value = imageData;
        
        photoPreview.classList.remove('d-none');
        video.style.display = 'none';
        placeholder.style.display = 'none';
        takeBtn.disabled = true;
        retakeBtn.disabled = false;
        
        // Hentikan stream kamera setelah mengambil foto
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
    });

    // Ulangi foto
    retakeBtn.addEventListener('click', function() {
        photoPreview.classList.add('d-none');
        photoInput.value = '';
        takeBtn.disabled = false;
        retakeBtn.disabled = true;
        
        // Mulai ulang kamera
        startCamera();
    });
});
</script>
</body>
</html>