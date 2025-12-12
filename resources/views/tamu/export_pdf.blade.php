<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan Tamu</title>
    <style>
        /* Gaya dasar */
        body { 
            font-family: 'Arial', sans-serif; 
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        
        /* Header */
        .header { 
            text-align: center; 
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        .header h1 { 
            margin: 0; 
            padding: 0;
            font-size: 16px;
            color: #333;
        }
        .info { 
            margin-top: 5px;
            font-size: 11px;
        }
        
        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .photo {
            max-width: 40px;
            max-height: 40px;
            display: block;
            margin: 0 auto;
        }
        
        /* Footer */
        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 10px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KUNJUNGAN TAMU</h1>
        <div class="info">
            @if($start_date && $end_date)
            <p>Periode: {{ \Carbon\Carbon::parse($start_date)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($end_date)->translatedFormat('d F Y') }}</p>
            @endif
            <p>Tanggal Cetak: {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="15%">Nama Tamu</th>
                <th width="15%">Instansi</th>
                <th width="15%">Tujuan</th>
                <th width="10%">No. HP</th>
                <th width="10%">Email</th>
                <th width="12%">Waktu Kunjungan</th>
                <th width="10%">Bertemu Dengan</th>
                <th width="5%">Rating</th>
                <th width="5%">Jam Masuk</th>
                <th width="10%">Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->instansi ?? '-' }}</td>
                <td>{{ $item->tujuan }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->created_at->format('d-m-Y ') }}</td>
                <td>{{ $item->ket ?? '-' }}</td>
                <td class="text-center">{{ $item->rating_text ?? '-' }}</td>
                <td class="text-center">{{ $item->created_at->timezone('Asia/Jakarta')->format('H:i') }}</td>
                <td class="text-center">
                    @if($item->foto && file_exists(storage_path('app/public/'.$item->foto)))
                    <img class="photo" src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(storage_path('app/public/'.$item->foto))) }}">
                    @else
                    -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh: {{ auth()->user()->name ?? 'System' }}
    </div>
</body>
</html>