@extends('admin.index')


@php
    function textToRating($text) {
        switch(strtolower(trim($text))) {
            case 'sangat puas': return 5;
            case 'puas': return 4;
            case 'cukup puas': return 3;
            case 'kurang puas': return 2;
            case 'tidak puas': return 1;
            default: return 0; // jika tidak ada yang cocok
        }
    }
@endphp
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<div class="modern-dashboard">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div class="header-content">
            <div class="header-left">
                <div class="page-title">
                    <h1>Data Kepuasan</h1>
                    <p>Monitor dan analisis tingkat kepuasan pengunjung</p>
                </div>
            </div>
            {{-- <div class="header-right">
                <div class="dropdown">
                    <button class="btn-modern btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-download"></i>
                        Export
                    </button>
                </div>
            </div> --}}
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-primary">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $tamus->total() }}</h3>
                <p>Total Tamu</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-success">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-content">
                <h3>3.5</h3>
                <p>Rata-rata Penilaian</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $tamus->total() }}</h3>
                <p>Hari ini</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-info">
                <i class="fas fa-thumbs-up"></i>
            </div>
            <div class="stat-content">
                <h3>94%</h3>
                <p>Tingkat Kepuasan</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-card">
        <div class="card-header">
            <div class="header-controls">
                <div class="search-container">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari Tamu..." id="searchInput">
                </div>
                <div class="filter-tabs">
                    <div class="date-range-filter">
                        <input type="date" id="startDate" class="date-input">
                        <span>s/d</span>
                        <input type="date" id="endDate" class="date-input">
                        <button class="btn-modern btn-primary btn-sm" id="applyDateFilter">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="table-container">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th class="col-number">#</th>
                        <th class="col-visitor">Nama Tamu</th>
                        <th class="col-rating">Pelayanan</th>
                        <th class="col-rating">Fasilitas</th>
                        <th class="col-rating">Kebersihan</th>
                        <th class="col-rating">Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tamus as $index => $tamu)
                    <tr class="table-row">
                        <td class="col-number">
                            <span class="row-number">{{ $index + 1 }}</span>
                        </td>
                        <td class="col-visitor">
                            <div class="visitor-info">
                                <div class="visitor-avatar">
                                    <span>{{ substr($tamu->nama, 0, 2) }}</span>
                                </div>
                                <div class="visitor-details">
                                    <h4>{{ $tamu->nama }}</h4>
                                    <p>{{ $tamu->tgl_berkunjung->format('d M Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="col-rating">
                        <div class="rating-display">
                            <div class="stars">
                                @php 
                                    $numericRating = textToRating($tamu->rating_pelayanan);
                                    $fullStars = floor($numericRating);
                                @endphp
                                
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $fullStars ? 'active' : 'inactive' }}"></i>
                                @endfor
                            </div>
                            <span class="rating-text">{{ $tamu->rating_pelayanan }}</span>
                        </div>
                    </td>
                       <td class="col-rating">
                        <div class="rating-display">
                            <div class="stars">
                                @php 
                                    $numericRating = textToRating($tamu->rating_fasilitas);
                                    $fullStars = floor($numericRating);
                                @endphp
                                
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $fullStars ? 'active' : 'inactive' }}"></i>
                                @endfor
                            </div>
                            <span class="rating-text">{{ $tamu->rating_fasilitas }}</span>
                        </div>
                    </td>
                       <td class="col-rating">
                        <div class="rating-display">
                            <div class="stars">
                                @php 
                                    $numericRating = textToRating($tamu->rating_kebersihan);
                                    $fullStars = floor($numericRating);
                                @endphp
                                
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $fullStars ? 'active' : 'inactive' }}"></i>
                                @endfor
                            </div>
                            <span class="rating-text">{{ $tamu->rating_kebersihan }}</span>
                        </div>
                    </td>
                        <td class="col-rating">
                            <div class="rating-display">
                                <div class="stars">
                                    {{ number_format($tamu->rating_average, 1) }}
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="table-footer">
            {{-- <div class="pagination-info">
                <span>Memperlihatkan {{ $tamus->firstItem() }} Sampai {{ $tamus->lastItem() }} dari {{ $tamus->total() }} hasil</span>
            </div> --}}
            <div class="pagination-controls">
                {{ $tamus->links('') }}
            </div>
        </div>
    </div>
</div>

<style>

/* Add this to your CSS */
.pagination-controls{
    display: flex;
    gap: 0.5rem;
    list-style: none;
    padding: 0;
    margin-left: 400px;
}

.page-item .page-link {
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    border: 1px solid #e2e8f0;
    color: #4a5568;
    text-decoration: none;
}

.page-item.active .page-link {
    background-color: #4299e1;
    border-color: #4299e1;
    color: white;
}

.page-item.disabled .page-link {
    color: #a0aec0;
    pointer-events: none;
}

.modern-dashboard {
    padding: 2rem;
    background: #f8fafc;
    min-height: 100vh;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.dashboard-header {
    margin-bottom: 2rem;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.page-title h1 {
    font-size: 2rem;
    font-weight: 700;
    color: #1a202c;
    margin: 0;
}

.page-title p {
    color: #718096;
    margin: 0.5rem 0 0 0;
    font-size: 1.1rem;
}

.header-right {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.btn-modern {
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-modern.btn-primary {
    background: linear-gradient(135deg, #2A7B9B 0%, #57C785 100%);
    color: white;
}

.btn-modern.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.stat-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.stat-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stat-icon.stat-success { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.stat-icon.stat-warning { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
.stat-icon.stat-info { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }

.stat-content h3 {
    font-size: 2rem;
    font-weight: 700;
    color: #1a202c;
    margin: 0;
}

.stat-content p {
    color: #718096;
    margin: 0.5rem 0 0 0;
}

.main-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.card-header {
    padding: 2rem;
    border-bottom: 1px solid #e2e8f0;
}

.header-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.search-container {
    position: relative;
    flex: 1;
    max-width: 400px;
}

.search-container i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #a0aec0;
}

.search-container input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    background: #f7fafc;
}

.search-container input:focus {
    outline: none;
    border-color: #667eea;
    background: white;
}

.filter-tabs {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.date-range-filter {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.date-input {
    padding: 0.5rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.9rem;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
}

.table-container {
    overflow-x: auto;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead th {
    background: #f7fafc;
    padding: 1.5rem;
    text-align: left;
    font-weight: 600;
    color: #4a5568;
    font-size: 0.9rem;
    border-bottom: 2px solid #e2e8f0;
}

.modern-table tbody td {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
}

.col-number {
    width: 80px;
    text-align: center;
}

.row-number {
    width: 32px;
    height: 32px;
    background: #e2e8f0;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #4a5568;
}

.col-visitor {
    min-width: 250px;
}

.visitor-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.visitor-avatar {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, #2A7B9B 0%, #57C785 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
}

.visitor-details h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.visitor-details p {
    margin: 0.25rem 0 0 0;
    color: #718096;
    font-size: 0.9rem;
}

.col-rating {
    width: 140px;
    text-align: center;
}

.rating-display {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.stars {
    display: flex;
    gap: 2px;
}

.stars i {
    color: #e2e8f0;
    font-size: 1rem;
}

.stars i.active {
    color: #ffd700;
}

.rating-value {
    font-size: 0.9rem;
    font-weight: 600;
    color: #4a5568;
}

.table-footer {
    padding: 1.5rem 2rem;
    background: #f7fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pagination-info {
    color: #718096;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .modern-dashboard {
        padding: 1rem;
    }
    
    .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .header-controls {
        flex-direction: column;
        gap: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .table-footer {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.table-row');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            const visitorName = row.querySelector('.visitor-details h4').textContent.toLowerCase();
            row.style.display = visitorName.includes(searchTerm) ? '' : 'none';
        });
    });
    
    const applyDateFilter = document.getElementById('applyDateFilter');
    
    applyDateFilter.addEventListener('click', function() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            
            tableRows.forEach(row => {
                const dateStr = row.querySelector('.visitor-details p').textContent;
                const parts = dateStr.split(' ');
                const months = {
                    'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'May': 4, 'Jun': 5,
                    'Jul': 6, 'Aug': 7, 'Sep': 8, 'Oct': 9, 'Nov': 10, 'Dec': 11
                };
                const rowDate = new Date(parts[2], months[parts[1]], parts[0]);
                
                row.style.display = rowDate >= start && rowDate <= end ? '' : 'none';
            });
        } else {
            alert('Silakan pilih tanggal awal dan tanggal akhir');
        }
    });
});
</script>
@endsection