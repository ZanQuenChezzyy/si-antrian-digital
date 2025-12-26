<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrian Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .menu-grid {
            max-width: 800px;
            width: 100%;
        }

        .menu-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            color: inherit;
        }

        .menu-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 1rem;
        }

        .admin-icon {
            background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%);
            color: white;
        }

        .staff-icon {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .display-icon {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
        }

        .queue-icon {
            background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);
            color: white;
        }

        .footer {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
        }

        .animate-up {
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="menu-grid">
            <div class="row g-4">
                <!-- Panel Admin -->
                <div class="col-md-4 animate-up">
                    <a href="/admin" class="menu-card p-4 text-center">
                        <div class="menu-icon admin-icon mx-auto">
                            <i class="bi bi-gear-fill"></i>
                        </div>
                        <h3 class="mb-2">Panel Admin & Petugas</h3>
                        <p class="text-muted mb-0">Kelola layanan, loket, dan pengaturan sistem</p>
                    </a>
                </div>

                <!-- Display Antrian -->
                <div class="col-md-4 animate-up" style="animation-delay: 0.2s">
                    <a href="/lihat-antrian" class="menu-card p-4 text-center">
                        <div class="menu-icon display-icon mx-auto">
                            <i class="bi bi-display"></i>
                        </div>
                        <h3 class="mb-2">Display Antrian</h3>
                        <p class="text-muted mb-0">Tampilan antrian untuk pengunjung</p>
                    </a>
                </div>

                <!-- Ambil Antrian -->
                <div class="col-md-4 animate-up" style="animation-delay: 0.3s">
                    <a href="{{ route('queue.index') }}" class="menu-card p-4 text-center">
                        <div class="menu-icon queue-icon mx-auto">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <h3 class="mb-2">Ambil Antrian</h3>
                        <p class="text-muted mb-0">Ambil nomor antrian baru</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Sistem Antrian Digital. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
