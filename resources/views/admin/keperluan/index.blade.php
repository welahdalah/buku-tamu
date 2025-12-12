@extends('admin.index')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Keperluan</h1>
        <p class="text-gray-500">Untuk Menambahkan Data keperluan baru</p>
    </div>
 
    <a href="{{ route('keperluan.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring-2 focus:ring-blue-200 transition-all">
        <i class="fas fa-plus mr-2"></i> Tambah Keperluan
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Keperluan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @foreach($keperluans as $index => $keperluan)
    <tr>
    <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
    <td class="px-6 py-4 whitespace-nowrap">{{ $keperluan->nama }}</td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex space-x-2">
            <a href="{{ route('keperluan.edit', $keperluan->id) }}" 
               class="text-yellow-500 hover:text-yellow-700">
                <i class="fas fa-edit"></i> Edit
            </a>
            
            <form action="{{ route('keperluan.destroy', $keperluan->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="text-red-500 hover:text-red-700"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
            </div>
        </td>
    </tr>
@endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection