<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rekomendasi - {{ $letter->nomor_surat }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt; /* Slightly smaller font */
            line-height: 1.2; /* Even tighter line spacing */
            margin: 0;
            padding: 0;
            color: #000;
        }
        
        .letter-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 15mm 15mm; /* Reduced padding */
            box-sizing: border-box;
        }
        
        .letter-header {
            text-align: center;
            margin-bottom: 8mm; /* Reduced margin */
        }
        
        .letter-title {
            font-size: 13pt; /* Smaller title */
            font-weight: bold;
            margin-bottom: 0.5mm; /* Minimal margin */
            text-decoration: underline;
            line-height: 1.0; /* Tight line spacing for title */
        }
        
        .letter-number {
            font-size: 11pt; /* Smaller font */
            margin-bottom: 8mm; /* Reduced margin */
            line-height: 1.0; /* Tight line spacing */
        }
        
        .letter-content {
            margin-bottom: 10mm; /* Reduced margin */
            text-align: justify;
        }
        
        .letter-content p {
            margin: 0 0 4pt 0; /* Reduced paragraph spacing */
        }
        
        .letter-content-indent {
            text-indent: 30pt;
            margin: 0 0 4pt 0; /* Reduced paragraph spacing */
        }
        
        .letter-data {
            margin: 8pt 0; /* Reduced margin */
        }
        
        .letter-data table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .letter-data td {
            padding: 0.5pt 0; /* Reduced cell padding */
            font-size: 10pt; /* Smaller font for table */
        }
        
        .letter-date {
            text-align: right;
            margin: 12mm 0 15mm 0; /* Reduced margins */
        }
        
        .letter-signature {
            text-align: right;
        }
        
        .signature-name {
            font-weight: bold;
            margin: 15mm 0 1mm 0; /* Reduced margin */
            font-size: 11pt; /* Smaller font */
        }
        
        .signature-title {
            margin: 0;
            font-size: 10pt; /* Smaller font */
        }
        
        .page-break {
            page-break-before: always;
        }
        
        @page {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="letter-container">
        <!-- Header Surat -->
        <div class="letter-header">
            <div class="letter-title">SURAT REKOMENDASI</div>
            <div class="letter-number">Nomor: {{ $letter->nomor_surat }}</div>
        </div>
        
        <!-- Konten Surat -->
        <div class="letter-content">
            <p>Kepada Yth.</p>
            <p>Pengelola {{ $letter->nama_faskes }}</p>
            <p>Di Tempat</p>
            
            <p class="letter-content-indent">Assalamu'alaikum Wr. Wb.</p>
            
            <p class="letter-content-indent">Dengan hormat, sehubungan dengan adanya kebutuhan pemeriksaan kesehatan, dengan ini kami selaku pengurus Pondok Pesantren Al-Munawwarah merekomendasikan santri kami untuk dilakukan pemeriksaan kesehatan di lembaga yang Bapak/Ibu pimpin.</p>
            
            <p class="letter-content-indent">Adapun data santri tersebut adalah sebagai berikut:</p>
            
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
                        <td>Keluhan/Kebutuhan</td>
                        <td>:</td>
                        <td>{{ $letter->izin->keluhan ?? 'Perlu pemeriksaan kesehatan' }}</td>
                    </tr>
                    <tr>
                        <td>Fasilitas Kesehatan</td>
                        <td>:</td>
                        <td>{{ $letter->nama_faskes }}</td>
                    </tr>
                </table>
            </div>
            
            <p class="letter-content-indent">Demikian surat rekomendasi ini kami buat untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
            
            <p class="letter-content-indent">Wassalamu'alaikum Wr. Wb.</p>
        </div>
        
        <!-- Tanggal dan Tanda Tangan -->
        <div class="letter-date">
            Jombang, {{ $letter->tanggal_surat ? \Carbon\Carbon::parse($letter->tanggal_surat)->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y') }}
        </div>
        
        <div class="letter-signature">
            <div>Hormat kami,</div>
            <div class="signature-name">{{ $letter->izin->pengurus->name ?? 'Pengurus Pondok' }}</div>
            <div class="signature-title">Pengurus Pondok Pesantren AS-SALAFFIYAH AS-SAFFIYAH</div>
        </div>
    </div>
</body>
</html>