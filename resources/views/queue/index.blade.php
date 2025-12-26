<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Antrian</title>
    <!-- CSRF token untuk AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f6f8ff 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .queue-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .welcome-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .welcome-section p {
            font-size: 1.1rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            overflow: hidden;
            position: relative;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .service-card.selected {
            border: 2px solid var(--primary-color);
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
        }

        .service-card .card-body {
            padding: 1.5rem;
            text-align: center;
        }

        .service-card .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .service-card .card-text {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .service-card .service-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .queue-result {
            display: none;
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .queue-number {
            font-size: 5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 1.5rem 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .queue-info {
            background: #f8f9ff;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }

        .queue-info p {
            margin: 0.5rem 0;
            font-size: 1.1rem;
            color: #495057;
        }

        .queue-info span {
            font-weight: 600;
            color: var(--primary-color);
        }

        .btn-print {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }

        .btn-print:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-new {
            background: #e9ecef;
            color: var(--dark-color);
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }

        .btn-new:hover {
            background: #dee2e6;
            transform: translateY(-2px);
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .welcome-section h1 {
                font-size: 2rem;
            }

            .queue-number {
                font-size: 4rem;
            }

            .queue-info {
                padding: 1rem;
            }

            .queue-info p {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="queue-container">
        <div class="welcome-section">
            <h1>Sistem Antrian Digital</h1>
            <p class="lead">{{ $display_message }}</p>
        </div>

        <div class="service-grid" id="service-selection">
            @foreach ($services as $service)
                <div class="service-card" data-service-id="{{ $service->id }}">
                    <div class="card-body">
                        <div class="service-icon">
                            <i class="bi bi-list-check"></i>
                        </div>
                        <h5 class="card-title">{{ $service->nama }}</h5>
                        <p class="card-text">{{ $service->deskripsi ?? 'Layanan ' . $service->nama }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="queue-result" id="queue-result">
            <h3 class="mb-4">Nomor Antrian Anda</h3>
            <div class="queue-number" id="queue-number"></div>

            <div class="queue-info">
                <p><i class="bi bi-building me-2"></i>Layanan: <span id="service-name"></span></p>
                <p><i class="bi bi-calendar-date me-2"></i>Tanggal: <span id="queue-date"></span></p>
                <p><i class="bi bi-clock me-2"></i>Waktu: <span id="queue-time"></span></p>
                <p><i class="bi bi-hourglass-split me-2"></i>Perkiraan Waktu Tunggu: <span id="estimated-wait"></span>
                    menit</p>
                <p><i class="bi bi-people me-2"></i>Antrian Aktif: <span id="active-queues"></span> orang</p>
            </div>

            <div class="d-flex justify-content-center flex-wrap">
                <button class="btn btn-print" id="print-button">
                    <i class="bi bi-printer me-2"></i>Cetak Nomor Antrian
                </button>
                <button class="btn btn-new" id="new-queue-button">
                    <i class="bi bi-plus-circle me-2"></i>Ambil Antrian Baru
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Setup CSRF token untuk AJAX
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            let currentQueueId = null;

            $('.service-card').on('click', function () {
                $('.service-card').removeClass('selected');
                $(this).addClass('selected');
                let serviceId = $(this).data('service-id');

                $.post("{{ route('queue.get') }}", { service_id: serviceId })
                    .done(function (res) {
                        if (res.success) {
                            currentQueueId = res.queue.id;
                            $('#queue-number').text(res.queue.number);
                            $('#service-name').text(res.queue.service_name);
                            $('#queue-date').text(new Date().toLocaleDateString('id-ID'));
                            $('#queue-time').text(new Date().toLocaleTimeString('id-ID'));
                            $('#estimated-wait').text(res.queue.estimated_wait);
                            $('#active-queues').text(res.queue.active_queues);

                            $('#service-selection').fadeOut(300, function () {
                                $('#queue-result').fadeIn(300);
                            });
                        } else {
                            alert(res.message);
                        }
                    })
                    .fail(function () {
                        alert('Terjadi kesalahan, silakan coba lagi.');
                    });
            });

            $('#new-queue-button').click(function () {
                $('#queue-result').fadeOut(300, function () {
                    $('#service-selection').fadeIn(300);
                    $('.service-card').removeClass('selected');
                    currentQueueId = null;
                });
            });

            $('#print-button').click(function () {
                if (!currentQueueId) return;
                window.open("/antrian/print/" + currentQueueId, "_blank", "width=400,height=600");
            });
        });
    </script>
</body>

</html>
