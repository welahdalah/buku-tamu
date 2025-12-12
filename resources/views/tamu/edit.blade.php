@extends('layout')

@section('title', 'Edit Data Tamu')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Data Tamu</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tamu.update', $tamu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $tamu->nama }}" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="foto">Foto</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                        <div id="foto-preview" class="mt-2">
                            @if($tamu->foto)
                                <img src="{{ asset('storage/' . $tamu->foto) }}" class="img-thumbnail img-preview">
                            @endif
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="instansi">Instansi/Perusahaan</label>
                        <input type="text" class="form-control" id="instansi" name="instansi" value="{{ $tamu->instansi }}" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ $tamu->alamat }}</textarea>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="no_hp">No. HP/WhatsApp</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ $tamu->no_hp }}">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="tujuan">Tujuan Berkunjung</label>
                        <input type="text" class="form-control" id="tujuan" name="tujuan" value="{{ $tamu->tujuan }}" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="tgl_berkunjung">Tanggal Berkunjung</label>
                        <input type="date" class="form-control" id="tgl_berkunjung" name="tgl_berkunjung" value="{{ $tamu->tgl_berkunjung->format('Y-m-d') }}" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="ket">Keterangan</label>
                        <textarea class="form-control" id="ket" name="ket" rows="3">{{ $tamu->ket }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('tamu.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@section('scripts')
<script>
    // Preview foto sebelum upload
    document.getElementById('foto').addEventListener('change', function(e) {
        const preview = document.getElementById('foto-preview');
        preview.innerHTML = '';
        
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail img-preview';
                preview.appendChild(img);
            }
            
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
@endsection
@endsection