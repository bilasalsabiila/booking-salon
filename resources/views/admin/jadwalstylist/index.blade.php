@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <!-- Header Section dengan Gradient -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="header-wrapper d-flex justify-content-between align-items-center">
                <div class="header-content">
                </div>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.jadwalstylist.create') }}" class="btn btn-gradient-primary btn-lg px-4 py-3 shadow-lg">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Jadwal
                    </a>
                @endif
            </div>
        </div>
    </div>

    

    <!-- Card Table dengan Design Modern -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom border-0 shadow-2xl">
                
                <!-- Card Header dengan Gradient -->
                <div class="card-header-gradient py-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0 text-white fw-bold">
                            <i class="fas fa-clipboard-list me-3"></i>Daftar Jadwal Kerja
                        </h3>
                        <div class="badge-custom">
                            <i class="fas fa-users me-2"></i>
                            Total: {{ $schedules->count() }} Jadwal
                        </div>
                    </div>
                </div>

                <!-- Card Body dengan Table -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th class="py-4">
                                        <i class="fas fa-user-tie text-purple me-2"></i>
                                        <span class="fw-bold">Stylist</span>
                                    </th>
                                    <th class="py-4">
                                        <i class="fas fa-calendar-day text-blue me-2"></i>
                                        <span class="fw-bold">Hari</span>
                                    </th>
                                    <th class="py-4">
                                        <i class="fas fa-hourglass-start text-green me-2"></i>
                                        <span class="fw-bold">Jam Mulai</span>
                                    </th>
                                    <th class="py-4">
                                        <i class="fas fa-hourglass-end text-orange me-2"></i>
                                        <span class="fw-bold">Jam Selesai</span>
                                    </th>
                                    @if(auth()->user()->isAdmin())
                                        <th class="py-4 text-center" style="width: 220px;">
                                            <i class="fas fa-cogs text-red me-2"></i>
                                            <span class="fw-bold">Aksi</span>
                                        </th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schedules as $schedule)
                                <tr class="table-row-hover">
                                    <!-- Stylist Column -->
                                    <td class="px-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <h5 class="mb-1 fw-bold text-dark">{{ $schedule->stylist->name }}</h5>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Day Column -->
                                    <td class="py-4">
                                        <span class="badge-day badge-{{ strtolower($schedule->day) }}">
                                            <i class="fas fa-calendar me-2"></i>{{ $schedule->day }}
                                        </span>
                                    </td>

                                    <!-- Start Time Column -->
                                    <td class="py-4">
                                        <div class="time-box time-start">
                                            <i class="fas fa-clock me-2"></i>
                                            <span class="time-value">{{ $schedule->start_time }}</span>
                                        </div>
                                    </td>

                                    <!-- End Time Column -->
                                    <td class="py-4">
                                        <div class="time-box time-end">
                                            <i class="fas fa-clock me-2"></i>
                                            <span class="time-value">{{ $schedule->end_time }}</span>
                                        </div>
                                    </td>

                                    <!-- Action Column -->
                                    @if(auth()->user()->isAdmin())
                                    <td class="py-4 text-center">
                                        <div class="btn-group-custom">
                                            <a href="{{ route('admin.jadwalstylist.edit', $schedule->id) }}" 
                                               class="btn btn-edit"
                                               data-bs-toggle="tooltip"
                                               title="Edit Jadwal">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a>

                                            <form action="{{ route('admin.jadwalstylist.destroy', $schedule->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('⚠️ Yakin ingin menghapus jadwal ini?\n\n👤 Stylist: {{ $schedule->stylist->name }}\n📅 Hari: {{ $schedule->day }}\n⏰ Waktu: {{ $schedule->start_time }} - {{ $schedule->end_time }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-delete"
                                                        data-bs-toggle="tooltip"
                                                        title="Hapus Jadwal">
                                                    <i class="fas fa-trash-alt me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? '5' : '4' }}" class="text-center py-5">
                                        <div class="empty-state-wrapper">
                                            <div class="empty-icon mb-4">
                                                <i class="fas fa-calendar-times fa-5x"></i>
                                            </div>
                                            <h3 class="fw-bold mb-3">Belum Ada Jadwal</h3>
                                            <p class="text-muted mb-4 fs-5">Tidak ada jadwal stylist yang tersedia saat ini.</p>
                                            @if(auth()->user()->isAdmin())
                                                <a href="{{ route('admin.jadwalstylist.create') }}" class="btn btn-gradient-primary btn-lg px-5">
                                                    <i class="fas fa-plus-circle me-2"></i>Buat Jadwal Pertama
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<style>
/* Import Google Fonts - Poppins & Inter */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap');

/* Global Styles */
* {
    font-family: 'Inter', sans-serif;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Poppins', sans-serif;
}

/* Gradient Text untuk Judul */
.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -2px;
    text-shadow: none;
}

.lead {
    font-size: 1.2rem;
    font-weight: 500;
    color: #6c757d;
}

/* Button Gradient Primary */
.btn-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: 700;
    letter-spacing: 0.5px;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

.btn-gradient-primary:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
    color: white;
}

/* Alert Success Custom */
.alert-success-custom {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    border-radius: 20px;
    padding: 25px;
}

.alert-icon-wrapper {
    background: rgba(255, 255, 255, 0.3);
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.animate-fade-in {
    animation: fadeInDown 0.6s ease-out;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Card Custom */
.card-custom {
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

.badge-custom {
    background: rgba(255, 255, 255, 0.95);
    color: #667eea;
    padding: 12px 25px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1.1rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
}

/* Table Custom Styling */
.table-custom {
    border-collapse: separate;
    border-spacing: 0;
}

.table-custom thead tr {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.table-custom thead th {
    font-family: 'Poppins', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 20px 15px;
    border: none;
}

/* Color Icons */
.text-purple { color: #667eea; }
.text-blue { color: #4facfe; }
.text-green { color: #43e97b; }
.text-orange { color: #fa709a; }
.text-red { color: #f56565; }

/* Avatar Gradient */
.avatar-gradient {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
}

.avatar-gradient:hover {
    transform: rotate(360deg) scale(1.1);
}

.avatar-text {
    font-family: 'Poppins', sans-serif;
    font-size: 1.8rem;
    font-weight: 900;
    color: white;
}

/* Badge Days dengan Warna Berbeda */
.badge-day {
    padding: 12px 24px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1rem;
    font-family: 'Poppins', sans-serif;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    display: inline-block;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}

.badge-day:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
}

.badge-senin {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.badge-selasa {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.badge-rabu {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}

.badge-kamis {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
}

.badge-jumat {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: white;
}

.badge-sabtu {
    background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
    color: white;
}

.badge-minggu {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    color: #333;
    font-weight: 800;
}

/* Time Box Styling */
.time-box {
    display: inline-flex;
    align-items: center;
    padding: 12px 20px;
    border-radius: 15px;
    font-weight: 700;
    font-size: 1.05rem;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.time-start {
    background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
    color: #2d5016;
    border-left: 5px solid #43e97b;
}

.time-end {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    color: #8b4513;
    border-left: 5px solid #fa709a;
}

.time-box:hover {
    transform: translateX(10px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
}

.time-value {
    letter-spacing: 1px;
}

/* Table Row Hover */
.table-row-hover {
    transition: all 0.3s ease;
    border-bottom: 2px solid #f1f3f5;
}

.table-row-hover:hover {
    background: linear-gradient(to right, #f8f9fa 0%, #e9ecef 100%);
    transform: scale(1.01);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

/* Button Group Custom */
.btn-group-custom {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-edit {
    background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(251, 194, 235, 0.4);
}

.btn-edit:hover {
    background: linear-gradient(135deg, #a6c1ee 0%, #fbc2eb 100%);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(251, 194, 235, 0.6);
    color: white;
}

.btn-delete {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
}

.btn-delete:hover {
    background: linear-gradient(135deg, #ee5a6f 0%, #ff6b6b 100%);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
}

/* Empty State */
.empty-state-wrapper {
    padding: 60px 20px;
    animation: fadeInUp 0.8s ease-out;
}

.empty-icon {
    color: #d1d5db;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .gradient-text {
        font-size: 2rem;
        letter-spacing: -1px;
    }
    
    .lead {
        font-size: 1rem;
    }
    
    .avatar-gradient {
        width: 50px;
        height: 50px;
    }
    
    .avatar-text {
        font-size: 1.4rem;
    }
    
    .badge-day {
        padding: 10px 18px;
        font-size: 0.85rem;
    }
    
    .time-box {
        padding: 10px 16px;
        font-size: 0.95rem;
    }
    
    .btn-group-custom {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-edit,
    .btn-delete {
        width: 100%;
        margin-bottom: 8px;
    }
    
    .badge-custom {
        font-size: 0.9rem;
        padding: 10px 20px;
    }
}
</style>

<script>
// Initialize Bootstrap Tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

@endsection