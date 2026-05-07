<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Izin Sekolah - {{ $letter->izin->santri->nama ?? 'Santri' }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.2;
            margin: 0;
            padding: 0;
            color: #000;
        }
        
        .letter-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 15mm 15mm;
            box-sizing: border-box;
        }
        
        .letter-header {
            text-align: center;
            margin-bottom: 8mm;
        }
        
        .letter-title {
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 0.5mm;
            text-decoration: underline;
            line-height: 1.0;
        }
        
        .letter-number {
            font-size: 11pt;
            margin-bottom: 8mm;
            line-height: 1.0;
        }
        
        .letter-content {
            margin-bottom: 10mm;
            text-align: justify;
        }
        
        .letter-content p {
            margin: 0 0 4pt 0;
        }
        
        .letter-content-indent {
            text-indent: 30pt;
            margin: 0 0 4pt 0;
        }
        
        .letter-data {
            margin: 8pt 0;
        }
        
        .letter-data table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .letter-data td {
            padding: 0.5pt 0;
            font-size: 10pt;
        }
        
        .letter-date {
            text-align: right;
            margin: 12mm 0 15mm 0;
        }
        
        .letter-signature {
            text-align: right;
        }
        
        .signature-name {
            font-weight: bold;
            margin: 15mm 0 1mm 0;
            font-size: 11pt;
        }
        
        .signature-title {
            margin: 0;
            font-size: 10pt;
        }
    </style>
</head>
<body>
    <div class="letter-container">
        <!-- Header Surat -->
        <div class="letter-header">
            <div class="letter-title">SURAT IZIN TIDAK MASUK SEKOLAH</div>
            <div class="letter-number">Nomor: {{ $letter->nomor_surat ?: 'IZIN-' . date('Y') . '/' . str_pad($letter->id, 3, '0', STR_PAD_LEFT) }}</div>
        </div>
        
        <!-- Konten Surat -->
        <div class="letter-content">
            <p>Yang bertanda tangan di bawah ini,</p>
            
            <div class="letter-data">
                <table>
                    <tr>
                        <td width="30%">Nama</td>
                        <td width="5%">:</td>
                        <td>{{ $letter->izin->pengurus->name ?? 'Pengurus Pondok' }}</td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>:</td>
                        <td>Pengurus Pondok Pesantren Al-Munawwarah</td>
                    </tr>
                </table>
            </div>
            
            <p class="letter-content-indent">Dengan ini menyatakan bahwa:</p>
            
            <div class="letter-data">
                <table>
                    <tr>
                        <td width="30%">Nama Santri</td>
                        <td width="5%">:</td>
                        <td>{{ $letter->izin->santri->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>NIS</td>
                        <td>:</td>
                        <td>{{ $letter->izin->santri->nis ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Kelas</td>
                        <td>:</td>
                        <td>{{ $letter->izin->santri->kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td>{{ $letter->izin->santri->alamat ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            
            <p class="letter-content-indent">Untuk sementara waktu tidak mengikuti kegiatan belajar mengajar di sekolah dikarenakan sedang sakit dan membutuhkan istirahat atau pengobatan.</p>
            
            <p class="letter-content-indent">Adapun tanggal izin tidak masuk sekolah:</p>
            
            <div class="letter-data">
                <table>
                    <tr>
                        <td width="30%">Tanggal Mulai</td>
                        <td width="5%">:</td>
                        <td>{{ $letter->izin->tanggal_izin ? \Carbon\Carbon::parse($letter->izin->tanggal_izin)->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y') }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Selesai</td>
                        <td>:</td>
                        <td>{{ $letter->izin->tanggal_selesai ? \Carbon\Carbon::parse($letter->izin->tanggal_selesai)->isoFormat('D MMMM Y') : \Carbon\Carbon::parse($letter->izin->tanggal_izin)->addDays(2)->isoFormat('D MMMM Y') }}</td>
                    </tr>
                </table>
            </div>
            
            <p class="letter-content-indent">Demikian surat izin ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>
        </div>
        
        <!-- Tanggal dan Tanda Tangan -->
        <div class="letter-date">
            Jombang, {{ $letter->tanggal_surat ? \Carbon\Carbon::parse($letter->tanggal_surat)->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y') }}
        </div>
        
        <div class="letter-signature">
            <div>Hormat kami,</div>
            <div class="signature-name">{{ $letter->izin->pengurus->name ?? 'Pengurus Pondok' }}</div>
            <div class="signature-title">Pondok Pesantren AS-Salaffiyah As-Syafiiyah</div>
        </div>
    </div>
</body>
</html>