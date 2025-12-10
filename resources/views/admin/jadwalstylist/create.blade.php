@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <!-- Breadcrumb & Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb-custom">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.jadwalstylist.index') }}">
                        </a>
                    </li>
                </ol>
            </nav>
            
            <div class="header-section">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="lead text-muted mb-0">Buat jadwal kerja baru untuk stylist Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            
            <!-- Card Form -->
            <div class="card card-modern border-0 shadow-2xl">
                
                <!-- Card Header -->
                <div class="card-header-gradient py-4 px-4">
                    <div class="d-flex align-items-center">
                        
                        <div>
                            <h4 class="mb-0 text-white fw-bold">Form Tambah Jadwal</h4>
                          
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('admin.jadwalstylist.store') }}" method="POST" id="scheduleForm">
                        @csrf

                        <!-- Stylist Selection -->
                        <div class="form-group-custom mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-user-tie text-purple me-2"></i>
                                <span>Pilih Stylist</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="stylist_id" class="form-select-custom" required>
                                    <option value="" disabled selected>🎨 Pilih stylist dari daftar...</option>
                                    @foreach($stylists as $stylist)
                                        <option value="{{ $stylist->id }}">{{ $stylist->name }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-icon"></i>
                            </div>
                            <small class="form-hint">
                                <i class="fas fa-info-circle me-1"></i>Pilih stylist yang akan dijadwalkan untuk bekerja
                            </small>
                        </div>

                        <!-- Day Selection -->
                        <div class="form-group-custom mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-calendar-day text-blue me-2"></i>
                                <span>Hari Kerja</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="day" class="form-select-custom" required>
                                    <option value="" disabled selected>📅 Pilih hari kerja...</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                                <i class="fas fa-chevron-down select-icon"></i>
                            </div>
                            <small class="form-hint">
                                <i class="fas fa-info-circle me-1"></i>Tentukan hari kerja dalam seminggu
                            </small>
                        </div>

                        <!-- Time Inputs Row -->
                        <div class="row g-3 mb-4">
                            <!-- Start Time -->
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label class="form-label-custom">
                                        <i class="fas fa-clock text-green me-2"></i>
                                        <span>Jam Mulai</span>
                                        <span class="badge-required">Wajib</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-hourglass-start input-prefix-icon"></i>
                                        <input type="time" 
                                               name="start_time" 
                                               class="form-control-custom" 
                                               placeholder="00:00"
                                               required>
                                    </div>
                                    <small class="form-hint">
                                        <i class="fas fa-info-circle me-1"></i>Waktu mulai kerja
                                    </small>
                                </div>
                            </div>

                            <!-- End Time -->
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label class="form-label-custom">
                                        <i class="fas fa-clock text-orange me-2"></i>
                                        <span>Jam Selesai</span>
                                        <span class="badge-required">Wajib</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-hourglass-end input-prefix-icon"></i>
                                        <input type="time" 
                                               name="end_time" 
                                               class="form-control-custom" 
                                               placeholder="00:00"
                                               required>
                                    </div>
                                    <small class="form-hint">
                                        <i class="fas fa-info-circle me-1"></i>Waktu selesai kerja
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="preview-section mb-4">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-eye me-2"></i>Preview Jadwal
                            </h6>
                            <div class="preview-card">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="preview-item">
                                            <small class="preview-label">Stylist:</small>
                                            <div class="preview-value" id="previewStylist">-</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="preview-item">
                                            <small class="preview-label">Hari:</small>
                                            <div class="preview-value" id="previewDay">-</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="preview-item">
                                            <small class="preview-label">Jam Mulai:</small>
                                            <div class="preview-value" id="previewStart">-</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="preview-item">
                                            <small class="preview-label">Jam Selesai:</small>
                                            <div class="preview-value" id="previewEnd">-</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions mt-5">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="{{ route('admin.jadwalstylist.index') }}" class="btn btn-cancel">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-save">
                                    <i class="fas fa-check-circle me-2"></i>Simpan Jadwal
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

            <!-- Info Card -->
            <div class="info-card mt-4">
                <div class="d-flex align-items-start">
                    
                    <div class="info-content">
                        <h6 class="fw-bold mb-2">Perhatian Penting!</h6>
                        <ul class="mb-0">
                            <li>Pastikan waktu mulai lebih awal dari waktu selesai</li>
                            <li>Cek ketersediaan stylist di hari yang sama</li>
                            <li>Hindari jadwal yang bertumpuk atau terlalu padat</li>
                            <li>Berikan jeda waktu istirahat minimal 1 jam untuk makan</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<style>
/* Import Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap');

/* Global Styles */
* {
    font-family: 'Inter', sans-serif;
}

h1, h2, h3, h4, h5, h6, label {
    font-family: 'Poppins', sans-serif;
}

/* Breadcrumb Custom */
.breadcrumb-custom {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 15px 20px;
    border-radius: 15px;
    margin-bottom: 0;
}

.breadcrumb-custom .breadcrumb-item {
    font-weight: 600;
    font-size: 0.95rem;
}

.breadcrumb-custom .breadcrumb-item a {
    color: #667eea;
    text-decoration: none;
    transition: all 0.3s ease;
}

.breadcrumb-custom .breadcrumb-item a:hover {
    color: #764ba2;
}

.breadcrumb-custom .breadcrumb-item.active {
    color: #6c757d;
}

.breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-size: 1.3rem;
    color: #667eea;
}

/* Header Section */
.header-section {
    margin-bottom: 2rem;
}

.header-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    box-shadow: 0 8px 25px rgba(67, 233, 123, 0.4);
}

.header-icon i {
    font-size: 2rem;
    color: white;
}

.gradient-text {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 50%, #4facfe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -1.5px;
}

.lead {
    font-size: 1.15rem;
    font-weight: 500;
}

/* Card Modern */
.card-modern {
    border-radius: 25px;
    overflow: hidden;
}

.shadow-2xl {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15) !important;
}

/* Card Header Gradient */
.card-header-gradient {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    border: none;
}

.icon-wrapper {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Form Group Custom */
.form-group-custom {
    margin-bottom: 1.5rem;
}

.form-label-custom {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 1.05rem;
    color: #2d3748;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.badge-required {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* Color Icons */
.text-purple { color: #667eea; }
.text-blue { color: #4facfe; }
.text-green { color: #43e97b; }
.text-orange { color: #fa709a; }

/* Select Wrapper */
.select-wrapper {
    position: relative;
}

.form-select-custom {
    width: 100%;
    padding: 16px 45px 16px 20px;
    font-size: 1rem;
    font-weight: 500;
    border: 3px solid #e2e8f0;
    border-radius: 15px;
    background: #ffffff;
    color: #2d3748;
    transition: all 0.3s ease;
    appearance: none;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
}

.form-select-custom:focus {
    outline: none;
    border-color: #43e97b;
    box-shadow: 0 0 0 4px rgba(67, 233, 123, 0.15);
    background: #f0fdf4;
}

.select-icon {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #43e97b;
    pointer-events: none;
    transition: all 0.3s ease;
}

.select-wrapper:hover .select-icon {
    color: #38f9d7;
}

/* Input Icon Wrapper */
.input-icon-wrapper {
    position: relative;
}

.input-prefix-icon {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #43e97b;
    font-size: 1.1rem;
    z-index: 1;
}

.form-control-custom {
    width: 100%;
    padding: 16px 20px 16px 50px;
    font-size: 1rem;
    font-weight: 600;
    border: 3px solid #e2e8f0;
    border-radius: 15px;
    background: #ffffff;
    color: #2d3748;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
    letter-spacing: 1px;
}

.form-control-custom:focus {
    outline: none;
    border-color: #43e97b;
    box-shadow: 0 0 0 4px rgba(67, 233, 123, 0.15);
    background: #f0fdf4;
}

/* Form Hint */
.form-hint {
    display: block;
    margin-top: 8px;
    color: #718096;
    font-size: 0.875rem;
    font-weight: 500;
    font-style: italic;
}

/* Preview Section */
.preview-section {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    padding: 20px;
    border-radius: 20px;
    border: 3px dashed #fbbf24;
}

.preview-section h6 {
    color: #92400e;
    font-size: 1.1rem;
}

.preview-card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.preview-item {
    text-align: center;
}

.preview-label {
    display: block;
    color: #6b7280;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.preview-value {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    color: #1f2937;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    padding: 12px;
    border-radius: 10px;
    border-left: 4px solid #43e97b;
}

/* Action Buttons */
.form-actions {
    padding-top: 2rem;
    border-top: 2px dashed #e2e8f0;
}

.btn-cancel {
    padding: 14px 30px;
    font-size: 1.05rem;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    border-radius: 15px;
    border: 3px solid #e2e8f0;
    background: white;
    color: #718096;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #f7fafc;
    border-color: #cbd5e0;
    color: #4a5568;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.btn-save {
    padding: 14px 35px;
    font-size: 1.05rem;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(67, 233, 123, 0.4);
}

.btn-save:hover {
    background: linear-gradient(135deg, #38f9d7 0%, #43e97b 100%);
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(67, 233, 123, 0.6);
    color: white;
}

/* Info Card */
.info-card {
    background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
    padding: 25px;
    border-radius: 20px;
    border-left: 6px solid #ef4444;
    box-shadow: 0 8px 25px rgba(254, 202, 202, 0.3);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    flex-shrink: 0;
}

.info-icon i {
    font-size: 1.5rem;
    color: #ef4444;
}

.info-content h6 {
    font-family: 'Poppins', sans-serif;
    color: #991b1b;
    margin-bottom: 12px;
}

.info-content ul {
    padding-left: 20px;
    color: #991b1b;
    font-weight: 500;
}

.info-content ul li {
    margin-bottom: 8px;
    font-size: 0.95rem;
}

/* Animations */
.card-modern {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .gradient-text {
        font-size: 2rem;
        letter-spacing: -1px;
    }
    
    .lead {
        font-size: 1rem;
    }
    
    .header-icon {
        width: 60px;
        height: 60px;
        margin-right: 15px;
    }
    
    .header-icon i {
        font-size: 1.5rem;
    }
    
    .form-select-custom,
    .form-control-custom {
        padding: 14px 40px 14px 18px;
        font-size: 0.95rem;
    }
    
    .form-control-custom {
        padding-left: 45px;
    }
    
    .form-actions .d-flex {
        flex-direction: column;
    }
    
    .btn-cancel,
    .btn-save {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .info-card {
        padding: 20px;
    }
    
    .preview-section {
        padding: 15px;
    }
}
</style>

<script>
// Live Preview Functionality
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('scheduleForm');
    
    // Update preview when form changes
    form.addEventListener('input', updatePreview);
    form.addEventListener('change', updatePreview);
    
    function updatePreview() {
        // Stylist preview
        const stylistSelect = document.querySelector('select[name="stylist_id"]');
        const stylistPreview = document.getElementById('previewStylist');
        if (stylistSelect.value) {
            stylistPreview.textContent = stylistSelect.options[stylistSelect.selectedIndex].text;
            stylistPreview.style.color = '#667eea';
        } else {
            stylistPreview.textContent = '-';
            stylistPreview.style.color = '#9ca3af';
        }
        
        // Day preview
        const daySelect = document.querySelector('select[name="day"]');
        const dayPreview = document.getElementById('previewDay');
        if (daySelect.value) {
            dayPreview.textContent = daySelect.value;
            dayPreview.style.color = '#4facfe';
        } else {
            dayPreview.textContent = '-';
            dayPreview.style.color = '#9ca3af';
        }
        
        // Start time preview
        const startTime = document.querySelector('input[name="start_time"]');
        const startPreview = document.getElementById('previewStart');
        if (startTime.value) {
            startPreview.textContent = startTime.value;
            startPreview.style.color = '#43e97b';
        } else {
            startPreview.textContent = '-';
            startPreview.style.color = '#9ca3af';
        }
        
        // End time preview
        const endTime = document.querySelector('input[name="end_time"]');
        const endPreview = document.getElementById('previewEnd');
        if (endTime.value) {
            endPreview.textContent = endTime.value;
            endPreview.style.color = '#fa709a';
        } else {
            endPreview.textContent = '-';
            endPreview.style.color = '#9ca3af';
        }
    }
});
</script>

@endsection