@extends('admin.index')

@section('dashboard-content')
<div class="space-y-6">

    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-semibold text-gray-800">Selamat Datang di Sistem Buku Tamu</h2>
            <p class="text-indigo-600">BRMP-Unggas dan Aneka Ternak</p>
        </div>
        <div class="bg-indigo-50 px-4 py-2 rounded-lg shadow-xs border border-indigo-100">
            <p class="text-sm font-medium text-indigo-600" id="current-date-time">
                {{ now()->format('l, d F Y') }} | <span id="live-clock">{{ now()->format('H:i:s') }}</span>
            </p>
        </div>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

        <div class="bg-gradient-to-br from-blue-50 to-white rounded-xl shadow-xs border border-blue-100 overflow-hidden transition-all hover:shadow-md hover:border-blue-200">
            <div class="p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Total Tamu</p>
                        <h3 class="mt-2 text-3xl font-bold text-gray-800" id="total-tamu-counter">
                            
                        </h3>
                    </div>
                    <div class="p-3 rounded-lg bg-blue-100 text-blue-600 shadow-inner">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-blue-100">
                    <a href="{{ route('admin.tamudata') }}" class="text-xs font-medium text-blue-600 hover:text-blue-800 flex items-center w-full justify-between group">
                        <span>Lihat Semua Tamu</span>
                        <i class="fas fa-chevron-right text-xs transition-transform group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-white rounded-xl shadow-xs border border-green-100 overflow-hidden transition-all hover:shadow-md hover:border-green-200">
            <div class="p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-medium text-green-600 uppercase tracking-wider">Tamu Hari Ini</p>
                        <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $tamuHariIni }}</h3>
                    </div>
                    <div class="p-3 rounded-lg bg-green-100 text-green-600 shadow-inner">
                        <i class="fas fa-calendar-day text-lg"></i>
                    </div>
                </div> 
                <div class="mt-4 pt-4 border-t border-green-100">
                    <a href="{{ route('admin.tamudata') }}" class="text-xs font-medium text-green-600 hover:text-green-800 flex items-center group">
                        Lihat Tamu Hari Ini <i class="fas fa-chevron-right ml-1 text-xs transition-transform group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>


        <div class="bg-gradient-to-br from-purple-50 to-white rounded-xl shadow-xs border border-purple-100 overflow-hidden transition-all hover:shadow-md hover:border-purple-200">
            <div class="p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-medium text-purple-600 uppercase tracking-wider">Pegawai</p>
                        <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalPegawai }}</h3>
                    </div>
                    <div class="p-3 rounded-lg bg-purple-100 text-purple-600 shadow-inner">
                        <i class="fas fa-user-tie text-lg"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-purple-100">
                    <a href="{{route('bertemu.index')}}" class="text-xs font-medium text-purple-600 hover:text-purple-800 flex items-center group">
                        Kelola Pegawai <i class="fas fa-chevron-right ml-1 text-xs transition-transform group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-amber-50 to-white rounded-xl shadow-xs border border-amber-100 overflow-hidden transition-all hover:shadow-md hover:border-amber-200">
            <div class="p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-medium text-amber-600 uppercase tracking-wider">Unit Kerja</p>
                        <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalUnit }}</h3>
                    </div>
                    <div class="p-3 rounded-lg bg-amber-100 text-amber-600 shadow-inner">
                        <i class="fas fa-building text-lg"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-amber-100">
                    <a href="{{route('unit.index')}}" class="text-xs font-medium text-amber-600 hover:text-amber-800 flex items-center group">
                        Lihat Unit Kerja <i class="fas fa-chevron-right ml-1 text-xs transition-transform group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="bg-white rounded-xl shadow-xs border border-gray-100 p-5 hover:shadow-md transition-all group">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-semibold text-gray-800 flex items-center">
                    <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                    Kepuasan Pelayanan
                </h3>
                <span class="text-xs px-2 py-1 bg-blue-50 text-blue-600 rounded-full">{{ array_sum($kepuasan['pelayanan']) }} Responden</span>
            </div>
            <div class="flex flex-col lg:flex-row items-center">
                <div class="w-full lg:w-1/2 h-64" id="pelayanan-chart"></div>
                <div class="w-full lg:w-1/2 mt-4 lg:mt-0 lg:pl-4 space-y-3">
                    @foreach($kepuasan['pelayanan'] as $key => $value)
                    <div class="flex items-center group">
                        <span class="w-3 h-3 rounded-full mr-2 
                            @if($key == 'Sangat Puas') bg-blue-500
                            @elseif($key == 'Puas') bg-green-500
                            @elseif($key == 'Cukup Puas') bg-amber-500
                            @else bg-red-500
                            @endif">
                        </span>
                        <span class="text-sm text-gray-600 flex-1">{{ $key }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>


        <div class="bg-white rounded-xl shadow-xs border border-gray-100 p-5 hover:shadow-md transition-all group">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-semibold text-gray-800 flex items-center">
                    <span class="w-3 h-3 bg-amber-500 rounded-full mr-2"></span>
                    Kepuasan Fasilitas
                </h3>
                <span class="text-xs px-2 py-1 bg-amber-50 text-amber-600 rounded-full">{{ array_sum($kepuasan['fasilitas']) }} Responden</span>
            </div>
            <div class="flex flex-col lg:flex-row items-center">
                <div class="w-full lg:w-1/2 h-64" id="fasilitas-chart"></div>
                <div class="w-full lg:w-1/2 mt-4 lg:mt-0 lg:pl-4 space-y-3">
                    @foreach($kepuasan['fasilitas'] as $key => $value)
                    <div class="flex items-center group">
                        <span class="w-3 h-3 rounded-full mr-2 
                            @if($key == 'Sangat Puas') bg-blue-500
                            @elseif($key == 'Puas') bg-green-500
                            @elseif($key == 'Cukup Puas') bg-amber-500
                            @else bg-red-500
                            @endif">
                        </span>
                        <span class="text-sm text-gray-600 flex-1">{{ $key }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>


        <div class="bg-white rounded-xl shadow-xs border border-gray-100 p-5 hover:shadow-md transition-all group">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-semibold text-gray-800 flex items-center">
                    <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                    Kepuasan Kebersihan
                </h3>
                <span class="text-xs px-2 py-1 bg-green-50 text-green-600 rounded-full">{{ array_sum($kepuasan['kebersihan']) }} Responden</span>
            </div>
            <div class="flex flex-col lg:flex-row items-center">
                <div class="w-full lg:w-1/2 h-64" id="kebersihan-chart"></div>
                <div class="w-full lg:w-1/2 mt-4 lg:mt-0 lg:pl-4 space-y-3">
                    @foreach($kepuasan['kebersihan'] as $key => $value)
                    <div class="flex items-center group">
                        <span class="w-3 h-3 rounded-full mr-2 
                            @if($key == 'Sangat Puas') bg-blue-500
                            @elseif($key == 'Puas') bg-green-500
                             @elseif($key == 'Cukup Puas') bg-amber-500
                            @else bg-red-500
                            @endif">
                        </span>
                        <span class="text-sm text-gray-600 flex-1">{{ $key }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Card -->
    {{-- <div class="bg-gradient-to-r from-indigo-500 to-blue-600 rounded-xl shadow-md p-6 text-white">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h3 class="text-lg font-semibold">Butuh bantuan cepat?</h3>
                <p class="text-sm opacity-90">Akses menu penting dengan satu klik</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 w-full md:w-auto">
                <a href="{{ route('admin.tamudata') }}" class="bg-white bg-opacity-10 hover:bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-lg text-center transition-all flex items-center justify-center space-x-2">
                    <i class="fas fa-user-plus text-sm"></i>
                    <span class="text-sm font-medium">Tamu Baru</span>
                </a>
                <a href="{{ route('admin.datakepuasan') }}" class="bg-white bg-opacity-10 hover:bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-lg text-center transition-all flex items-center justify-center space-x-2">
                    <i class="fas fa-chart-pie text-sm"></i>
                    <span class="text-sm font-medium">Laporan</span>
                </a>
                <a href="#" class="bg-white bg-opacity-10 hover:bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-lg text-center transition-all flex items-center justify-center space-x-2">
                    <i class="fas fa-users-cog text-sm"></i>
                    <span class="text-sm font-medium">Pegawai</span>
                </a>
                {{-- <a href="{{ route('admin.pengaturan') }}" class="bg-white bg-opacity-10 hover:bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-lg text-center transition-all flex items-center justify-center space-x-2">
                    <i class="fas fa-cog text-sm"></i>
                    <span class="text-sm font-medium">Pengaturan</span>
                </a> --}}
            {{-- </div>
        </div>
    </div> --}}
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Live Clock
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit', 
            minute:'2-digit', 
            second:'2-digit',
            hour12: false
        });
        document.getElementById('live-clock').textContent = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();


    function animateCounter(elementId, targetValue, duration = 1000) {
        const element = document.getElementById(elementId);
        const start = 0;
        const increment = targetValue / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= targetValue) {
                clearInterval(timer);
                current = targetValue;
            }
            element.textContent = Math.floor(current).toLocaleString();
        }, 16);
    }


    document.addEventListener('DOMContentLoaded', function() {

        animateCounter('total-tamu-counter', {{ $totalTamu }});
        

        renderSatisfactionChart(
            'pelayanan-chart', 
            @json($kepuasan['pelayanan']), 
            ['#3B82F6', '#10B981', '#F59E0B', '#EF4444'],
            'Pelayanan'
        );
        
        renderSatisfactionChart(
            'fasilitas-chart', 
            @json($kepuasan['fasilitas']), 
            ['#3B82F6', '#10B981', '#F59E0B', '#EF4444'],
            'Fasilitas'
        );
        
        renderSatisfactionChart(
            'kebersihan-chart', 
            @json($kepuasan['kebersihan']), 
            ['#3B82F6', '#10B981', '#F59E0B', '#EF4444'],
            'Kebersihan'
        );
    });
    
    function renderSatisfactionChart(elementId, data, colors, title) {
        const total = Object.values(data).reduce((a, b) => a + b, 0);
        const labels = Object.keys(data);
        const series = Object.values(data);
        
        const options = {
            series: series,
            chart: {
                type: 'donut',
                height: '100%',
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const selectedIndex = config.dataPointIndex;

                    }
                }
            },
            labels: labels,
            colors: colors,
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }],
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function() {
                                    return total;
                                }
                            }
                        }
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(value) {
                        return value + ' responden (' + Math.round((value / total) * 100) + '%)';
                    }
                }
            },
            dataLabels: {
                formatter: function(val, opts) {
                    return opts.w.config.series[opts.seriesIndex] ;
                }
            },
            legend: {
                show: false
            }
        };
        
        const chart = new ApexCharts(document.querySelector(`#${elementId}`), options);
        chart.render();
    }
</script>
@endpush

<style>
    .shadow-xs {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.1);
    }
    .shadow-inner {
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
    }
    .backdrop-blur-sm {
        backdrop-filter: blur(4px);
    }
</style>
@endsection