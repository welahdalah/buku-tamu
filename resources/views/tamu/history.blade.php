@extends('layout')

@section('title', 'History Tamu')

@section('content')
<div class="modern-container">
    <!-- Action Bar -->
    <div class="action-bar">
        <div class="action-content">
            <div class="action-left">
                <h2 class="section-title">History Kunjungan Tamu</h2>
                <p class="section-subtitle">Semua data kunjungan yang tercatat dalam sistem</p>
            </div>
            <div class="action-right">
                <a href="{{ route('tamu.index') }}" class="btn-primary">
                    <i class="fas fa-calendar-day"></i>
                    <span>Kembali ke Hari Ini</span>
                </a>
            </div>
            <div class="action-right">
                <a href="{{ route('export.tamu.pdf') }}" class="btn-primary">
                    <i class="fas fa-calendar-day"></i>
                    <span>Ekspor Pdf</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Cards Grid -->
    @if($data->count() > 0)
    <div class="cards-grid">
        @foreach($data as $item)
        <div class="guest-card">
            <div class="card-header">
                <div class="guest-avatar">
                    @if($item->foto)
                        @if(strpos($item->foto, 'data:image') === 0)
                            <img src="{{ $item->foto }}" alt="Foto {{ $item->nama }}" class="avatar-img">
                        @else
                            @php
                                $storagePath = 'storage/' . $item->foto;
                                $fullPath = public_path($storagePath);
                            @endphp
                            @if(file_exists($fullPath))
                                <img src="{{ asset($storagePath) }}" alt="Foto {{ $item->nama }}" class="avatar-img">
                            @else
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                        @endif
                    @else
                        <div class="avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>
                <div class="guest-info">
                    <h3 class="guest-name">{{ $item->nama ?? 'Nama tidak tersedia' }}</h3>
                    <div class="guest-meta">
                        <span class="meta-item">
                            <i class="fas fa-building"></i>
                            {{ $item->instansi ?? 'Tidak tersedia' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-bullseye"></i>
                        Tujuan:
                    </div>
                    <div class="detail-value">{{ $item->tujuan ?? 'Tidak tersedia' }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-phone"></i>
                        Kontak:
                    </div>
                    <div class="detail-value">{{ $item->no_hp ?? 'Tidak tersedia' }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-user-tie"></i>
                        Yang Dituju:
                    </div>
                    <div class="detail-value">{{ $item->ket ?? 'Tidak tersedia' }}</div>
                </div>
            </div>
            
            <div class="card-footer">
                <div class="action-group">
                    <a href="{{ route('tamu.show', $item->id) }}" class="btn-action btn-view" title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('tamu.edit', $item->id) }}" class="btn-action btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('tamu.destroy', $item->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-delete" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        {{ $data->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-users"></i>
        </div>
        <h3 class="empty-title">Belum ada data tamu</h3>
        <p class="empty-subtitle">Tidak ditemukan data kunjungan tamu</p>
    </div>
    @endif
</div>

<style>
/* Perbaikan CSS untuk card */
.guest-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
    border: 1px solid #e2e8f0;
}

.guest-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 15px rgba(0,0,0,0.1);
}

.card-header {
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.guest-avatar {
    position: relative;
    flex-shrink: 0;
}

.avatar-img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.avatar-placeholder {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    border: 3px solid white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.guest-info {
    flex: 1;
}

.guest-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 4px;
}

.guest-meta {
    font-size: 0.85rem;
    color: #64748b;
}

.card-body {
    padding: 16px;
}

.detail-row {
    display: flex;
    margin-bottom: 12px;
    align-items: center;
}

.detail-row:last-child {
    margin-bottom: 0;
}

.detail-label {
    font-size: 0.8rem;
    color: #64748b;
    width: 100px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}

.detail-value {
    font-size: 0.9rem;
    color: #334155;
    font-weight: 500;
    flex: 1;
}

.card-footer {
    padding: 12px 16px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.action-group {
    display: flex;
    gap: 8px;
}

.btn-action {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    cursor: pointer;
    border: none;
    background: white;
}

.btn-view {
    color: #3b82f6;
    border: 1px solid #3b82f6;
}

.btn-view:hover {
    background: #3b82f6;
    color: white;
}

.btn-edit {
    color: #f59e0b;
    border: 1px solid #f59e0b;
}

.btn-edit:hover {
    background: #f59e0b;
    color: white;
}

.btn-delete {
    color: #ef4444;
    border: 1px solid #ef4444;
}

.btn-delete:hover {
    background: #ef4444;
    color: white;
}

/* Layout lainnya tetap sama */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}
</style>
@endsection