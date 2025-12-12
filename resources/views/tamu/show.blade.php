@extends('layout')

@section('title', 'Detail Tamu')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Tamu</h5>
        <div>
            <a href="{{ route('tamu.edit', $tamu->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.tamudata') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
    @if($tamu->foto)
        @if(strpos($tamu->foto, 'data:image') === 0)
            <!-- Jika foto berupa base64 -->
            <img src="{{ $tamu->foto }}" class="img-thumbnail profile-img mb-3" alt="Foto {{ $tamu->nama }}">
        @else
            <!-- Jika foto berupa path file -->
            @php
                $storagePath = 'storage/' . $tamu->foto;
                $fullPath = public_path($storagePath);
            @endphp
            
            @if(file_exists($fullPath))
                <img src="{{ asset($storagePath) }}" class="img-thumbnail profile-img mb-3">
            @else
                <div class="alert alert-danger">
                    File tidak ditemukan: {{ $tamu->foto }}
                </div>
                <div class="bg-light p-5 rounded mb-3">
                    <i class="fas fa-user fa-5x text-secondary"></i>
                </div>
            @endif
        @endif
    @else
        <div class="bg-light p-5 rounded mb-3">
            <i class="fas fa-user fa-5x text-secondary"></i>
        </div>
    @endif
</div>
            <!-- End Bagian Foto -->
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Lengkap</th>
                        <td>{{ $tamu->nama }}</td>
                    </tr>
                    <tr>
                        <th>Instansi/Perusahaan</th>
                        <td>{{ $tamu->instansi }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $tamu->gender }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $tamu->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. HP/WhatsApp</th>
                        <td>{{ $tamu->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $tamu->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Keperluan</th>
                        <td>{{ $tamu->tujuan }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Berkunjung</th>
                        <td>{{ date('d F Y', strtotime($tamu->tgl_berkunjung)) }}</td>
                    </tr>
                    <tr>
                        <th>Bertemu</th>
                        <td>{{ $tamu->ket ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection