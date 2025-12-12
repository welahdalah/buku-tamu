@extends('admin.index')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Data</h1>
        <p class="text-gray-500">Perbarui data orang yang dapat ditemui</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('bertemu.update', $bertemu->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Lengkap</label>
            <input type="text" name="nama" class="form-input" value="{{ $bertemu->nama }}" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Jabatan (Opsional)</label>
            <input type="text" name="jabatan" class="form-input" value="{{ $bertemu->jabatan }}">
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('bertemu.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection