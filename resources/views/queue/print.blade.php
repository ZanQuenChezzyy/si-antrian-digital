<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Antrian</title>
    <style>
        @page {
            size: 80mm 297mm;
            margin: 0;
        }

        body {
            width: 80mm;
            margin: 0;
            padding: 5mm;
            font-family: 'Courier New', monospace;
            font-size: 12pt;
            line-height: 1.2;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .queue-number {
            font-size: 24pt;
            margin: 10mm 0;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5mm 0;
        }

        .footer {
            margin-top: 10mm;
            font-size: 10pt;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="text-center">
        <div class="text-bold">{{ $settings['company_name'] }}</div>
        <div>{{ $settings['company_address'] }}</div>
        <div class="divider"></div>

        <div class="queue-number">{{ $queue->nomor_antrian }}</div>

        <div class="text-bold">{{ $queue->layanan->nama }}</div>
        <div>Tanggal: {{ $queue->created_at->format('d/m/Y') }}</div>
        <div>Waktu: {{ $queue->created_at->format('H:i:s') }}</div>

        <div class="divider"></div>

        <div>Estimasi Waktu Tunggu:</div>
        <div class="text-bold">{{ $queue->estimasi_waktu ?? 0 }} menit</div>

        <div class="footer">
            <div>Terima kasih atas kunjungan Anda</div>
            <div>Mohon tunggu hingga nomor Anda dipanggil</div>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <script>
        window.onload = function () {
            window.print();
            window.onafterprint = function () {
                window.close();
            };
        };
    </script>
</body>

</html>
