@extends('admin.index')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/css/glightbox.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/js/glightbox.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="mb-4 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-semibold">Data Tamu</h2>
        <p class="text-gray-600">Manajemen data kunjungan tamu</p>
    </div>
    
    <div class="flex items-center space-x-4">
        <form action="{{ route('tamu.checkoutAll') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm flex items-center" onclick="return confirm('Check out semua tamu hari ini?')">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Check Out Semua Tamu Hari Ini
            </button>
        </form>
        
        <form action="{{ route('export.tamu') }}" method="GET" class="flex items-center space-x-2">
            <div class="flex items-center space-x-2 bg-white p-2 rounded-md shadow-sm border">
                <input type="date" name="start_date" class="text-sm border rounded px-2 py-1" 
                       value="{{ request('start_date') }}">
                <span class="text-gray-500">s/d</span>
                <input type="date" name="end_date" class="text-sm border rounded px-2 py-1" 
                       value="{{ request('end_date') }}">
                <button type="submit" 
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export PDF
                </button>
            </div>
        </form>
    </div>
</div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
            <p class="font-bold">Sukses</p>
            <p>{{ session('success') }}</p>
        </div>
        @endif

        @if(session('info'))
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded" role="alert">
            <p class="font-bold">Info</p>
            <p>{{ session('info') }}</p>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
            <p class="font-bold">Error</p>
            <p>{{ session('error') }}</p>
        </div>
        @endif

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instansi</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keperluan</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bertemu</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Keluar</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($tamus as $tamu)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ asset('storage/'.$tamu->foto) }}" class="glightbox">
                            <img src="{{ asset('storage/'.$tamu->foto) }}" alt="Foto Tamu" class="w-10 h-10 rounded-md object-cover cursor-pointer hover:opacity-80 transition">
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">{{ $tamu->nama }}</div>
                        <div class="text-sm text-gray-500">{{ $tamu->no_hp }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $tamu->instansi }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $tamu->alamat }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ date('d/m/Y', strtotime($tamu->tgl_berkunjung)) }}</div>
                    </td>
                   
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $tamu->tujuan }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        @if($tamu->ket)
                            {{ $tamu->ket }}
                        @else
                            <span class="text-gray-400">Tidak ada keterangan</span>    
                        @endif
                    </td> 
                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($tamu->rating_text)
                            @php
                                $badgeClass = [  
                                    'Tidak Puas' => 'bg-red-500',
                                    'Cukup Puas' => 'bg-orange-500',
                                    'Puas' => 'bg-green-500',
                                    'Sangat Puas' => 'bg-cyan-500'
                                ][$tamu->rating_text];
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full text-white {{ $badgeClass }}">
                                {{ $tamu->rating_text}}
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-300 text-gray-700">Belum dinilai</span>
                        @endif
                    </td>
                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($tamu->check_out)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Sudah Check Out
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Masih di Lokasi
                            </span>
                        @endif
                    </td>
                    
                   <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($tamu->created_at)->setTimezone('Asia/Jakarta')->format('H:i') }}
                        </div>
                    </td>
                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($tamu->check_out)
                            <div class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($tamu->check_out)->setTimezone('Asia/Jakarta')->format('H:i') }}
                            </div>
                        @else
                            <div class="text-sm text-gray-400">Belum check out</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{route('tamu.show', $tamu->id)}}" class="text-primary-600 hover:text-primary-900" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if(!$tamu->check_out)
                            <form action="{{ route('tamu.checkout', $tamu->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-blue-600 hover:text-blue-900" title="Check Out" onclick="return confirm('Yakin check out tamu {{ $tamu->nama }}?')">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                            </form>
                            @endif
                            
                            <a href="{{ route('tamu.edit', $tamu->id) }}" class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Yakin menghapus data tamu {{ $tamu->nama }}?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $tamus->links() }}
    </div>
</div>

@push('scripts')
<script>
    const lightbox = GLightbox({
        selector: '.glightbox'
    });
</script>
@endpush
@endsection