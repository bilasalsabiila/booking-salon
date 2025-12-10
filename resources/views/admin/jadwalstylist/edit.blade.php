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
                    <li class="breadcrumb-item active">Edit Jadwal</li>
                </ol>
            </nav>
            
            <div class="header-section">
                <div class="d-flex align-items-center">
                   
                        <i class="fas fa-edit"></i>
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
                            <h4 class="mb-0 text-white fw-bold">Form Edit Jadwal</h4>
                            
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('admin.jadwalstylist.update', $schedule->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Stylist Selection -->
                        <div class="form-group-custom mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-user-tie text-purple me-2"></i>
                                <span>Pilih Stylist</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="stylist_id" class="form-select-custom" required>
                                    <option value="" disabled>-- Pilih Stylist --</option>
                                    @foreach($stylists as $stylist)
                                        <option value="{{ $stylist->id }}" 
                                            {{ $schedule->stylist_id == $stylist->id ? 'selected' : '' }}>
                                            {{ $stylist->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-icon"></i>
                            </div>
                            <small class="form-hint">
                                <i class="fas fa-info-circle me-1"></i>Pilih stylist yang akan dijadwalkan
                            </small>
                        </div>

                        <!-- Day Selection -->
                        <div class="form-group-custom mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-calendar-day text-blue me-2"></i>
                                <span>Hari Kerja</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="day" class="form-select-custom" required>
                                    <option value="" disabled>-- Pilih Hari --</option>
                                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                                        <option value="{{ $day }}" {{ $schedule->day == $day ? 'selected' : '' }}>
                                            {{ $day }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-icon"></i>
                            </div>
                            <small class="form-hint">
                                <i class="fas fa-info-circle me-1"></i>Tentukan hari kerja stylist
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
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-hourglass-start input-prefix-icon"></i>
                                        <input type="time" 
                                               name="start_time" 
                                               class="form-control-custom" 
                                               value="{{ $schedule->start_time }}" 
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
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-hourglass-end input-prefix-icon"></i>
                                        <input type="time" 
                                               name="end_time" 
                                               class="form-control-custom" 
                                               value="{{ $schedule->end_time }}" 
                                               required>
                                    </div>
                                    <small class="form-hint">
                                        <i class="fas fa-info-circle me-1"></i>Waktu selesai kerja
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions mt-5">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="{{ route('admin.jadwalstylist.index') }}" class="btn btn-cancel">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-update">
                                    <i class="fas fa-save me-2"></i>Update Jadwal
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
                        <h6 class="fw-bold mb-2">Tips Mengatur Jadwal</h6>
                        <ul class="mb-0">
                            <li>Pastikan waktu mulai lebih awal dari waktu selesai</li>
                            <li>Hindari jadwal yang bertumpuk untuk stylist yang sama</li>
                            <li>Berikan jeda waktu istirahat yang cukup</li>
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.header-icon i {
    font-size: 2rem;
    color: white;
}

.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    background: #f8f9fa;
}

.select-icon {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #667eea;
    pointer-events: none;
    transition: all 0.3s ease;
}

.select-wrapper:hover .select-icon {
    color: #764ba2;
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
    color: #667eea;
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
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    background: #f8f9fa;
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

.btn-update {
    padding: 14px 35px;
    font-size: 1.05rem;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-update:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
    color: white;
}

/* Info Card */
.info-card {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    padding: 25px;
    border-radius: 20px;
    border-left: 6px solid #fa709a;
    box-shadow: 0 8px 25px rgba(252, 182, 159, 0.3);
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
    color: #fa709a;
}

.info-content h6 {
    font-family: 'Poppins', sans-serif;
    color: #8b4513;
    margin-bottom: 12px;
}

.info-content ul {
    padding-left: 20px;
    color: #8b4513;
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
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-cancel,
    .btn-update {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .info-card {
        padding: 20px;
    }
}
</style>

@endsection