<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1d4ed8;
            --accent-color: #3b82f6;
            --success-color: #10b981;
            --warning-color: #f43f5e;
            --light-color: #f8fafc;
            --dark-color: #0f172a;
            --gradient-start: #1e293b;
            --gradient-end: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --card-border: rgba(148, 163, 184, 0.1);
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
            color: var(--text-primary);
            min-height: 100vh;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        .display-container {
            height: 100vh;
            display: grid;
            grid-template-rows: auto 1fr auto;
            gap: 1rem;
            padding: 1rem;
            min-height: calc(100vh - 200px) !important;
            padding-bottom: 2rem !important;
            position: relative !important;
            z-index: 1 !important;
        }

        .header {
            background: linear-gradient(to right, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.9));
            padding: 1rem 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            border: 1px solid var(--card-border);
            backdrop-filter: blur(10px);
        }

        .company-logo {
            flex-shrink: 0;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border: 1px solid var(--card-border);
        }

        .header-content {
            flex-grow: 1;
            text-align: center;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            background: linear-gradient(to right, #fff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header .lead {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin: 0.5rem 0 0;
        }

        .main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1rem;
            height: 100%;
        }

        .queues-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            overflow-y: auto;
            padding-right: 0.5rem;
        }

        .queue-item {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border: 1px solid var(--card-border);
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 200px;
        }

        .queue-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
            border-color: var(--accent-color);
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.8));
        }

        .counter-name {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--success-color);
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .queue-number {
            font-size: 4.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #fff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0.5rem 0;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            line-height: 1;
        }

        .service-name {
            font-size: 1.3rem;
            color: var(--text-secondary);
            opacity: 0.9;
            margin-top: 0.5rem;
        }

        .called-queues {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1px solid var(--card-border);
        }

        .called-queues h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--success-color);
            margin-bottom: 1rem;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--card-border);
        }

        .called-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            overflow-y: auto;
            flex: 1;
            padding-right: 0.5rem;
        }

        .called-item {
            background: rgba(30, 41, 59, 0.5);
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .called-item:hover {
            background: rgba(30, 41, 59, 0.7);
            transform: translateX(5px);
            border-color: var(--accent-color);
        }

        .called-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .called-counter {
            font-size: 1.2rem;
            color: var(--success-color);
            text-align: right;
        }

        @keyframes blink {
            0% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.7;
                transform: scale(1.02);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .new-call {
            animation: blink 1s infinite;
            border-color: var(--success-color);
            background: rgba(16, 185, 129, 0.1);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.5);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .main-content {
                grid-template-columns: 1fr;
            }

            .called-queues {
                max-height: 300px;
            }

            .called-list {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .called-item {
                flex-direction: column;
                text-align: center;
                min-width: 200px;
            }

            .called-counter {
                text-align: center;
                margin-top: 0.5rem;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 1rem;
                gap: 1rem;
            }

            .company-logo {
                width: 80px;
                height: 80px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .header .lead {
                font-size: 1rem;
            }

            .queue-number {
                font-size: 3.5rem;
            }

            .counter-name {
                font-size: 1.5rem;
            }

            .service-name {
                font-size: 1.1rem;
            }
        }

        .footer {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            gap: 1rem;
            border: 1px solid var(--card-border);
            backdrop-filter: blur(10px);
            min-height: 120px;
            position: relative;
            z-index: 1000;
            margin-bottom: 100px !important;
            margin-top: 2rem !important;
        }

        .datetime {
            text-align: center;
            color: #ffffff;
            font-size: 1.3rem;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            padding: 0.5rem;
            background: rgba(15, 23, 42, 0.5);
            border-radius: 8px;
            border: 1px solid var(--accent-color);
        }

        .ticker-container {
            width: 100% !important;
            overflow: hidden !important;
            background: rgba(15, 23, 42, 0.95) !important;
            padding: 1rem 0 !important;
            border-radius: 8px !important;
            border: 2px solid #10b981 !important;
            min-height: 60px !important;
            position: relative !important;
            z-index: 1001 !important;
            margin-top: 1rem !important;
            display: flex !important;
            align-items: center !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
            transform: translateZ(0) !important;
            /* Force GPU acceleration */
        }

        .ticker {
            display: inline-block !important;
            white-space: nowrap !important;
            padding-left: 100% !important;
            animation: ticker 30s linear infinite !important;
            color: #ffffff !important;
            font-size: 1.2rem !important;
            font-weight: 500 !important;
            background: transparent !important;
            position: relative !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5) !important;
            will-change: transform !important;
            transform: translateZ(0) !important;
        }

        .ticker span {
            display: inline-block !important;
            white-space: nowrap !important;
            background: rgba(59, 130, 246, 0.5) !important;
            padding: 8px 20px !important;
            border-radius: 4px !important;
            margin-right: 50px !important;
            border: 1px solid rgba(59, 130, 246, 0.5) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
        }

        @keyframes ticker {
            0% {
                transform: translateX(0) translateZ(0);
            }

            100% {
                transform: translateX(-100%) translateZ(0);
            }
        }

        @media (max-width: 768px) {
            .datetime {
                font-size: 1rem;
            }

            .ticker {
                font-size: 0.9rem;
            }
        }

        /* Debug panel style */
        .debug-panel {
            position: fixed !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            background: rgba(0, 0, 0, 0.9) !important;
            color: white !important;
            padding: 15px !important;
            z-index: 9999 !important;
            font-family: monospace !important;
            font-size: 12px !important;
            border-top: 2px solid #3b82f6 !important;
        }
    </style>
</head>

<body>
    <div class="display-container">
        <header class="header">
            @if(!empty($company_logo))
                <div class="company-logo">
                    <img src="{{ $company_logo }}" alt="Company Logo" class="logo-img">
                </div>
            @endif
            <div class="header-content">
                <h1>{{ $display_message }}</h1>
                <p class="lead">Silahkan perhatikan nomor antrian yang dipanggil</p>
            </div>
        </header>

        <div class="main-content">
            <div class="queues-container" id="queues-container">
                @foreach($current_queues as $item)
                    <div class="queue-item" data-counter-id="{{ $item['counter']['id'] }}">
                        <div class="counter-name">
                            <i class="bi bi-display me-2"></i>{{ $item['counter']['name'] }}
                        </div>
                        <div class="queue-number">{{ $item['queue']['number'] }}</div>
                        <div class="service-name">
                            <i class="bi bi-building me-2"></i>{{ $item['queue']['service_name'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="called-queues">
                <h3><i class="bi bi-bell me-2"></i>ANTRIAN YANG DIPANGGIL</h3>
                <div class="called-list" id="called-list"></div>
            </div>
        </div>
    </div>

    <footer class="footer" style="margin-bottom: 200px;">
        @if(isset($ticker_message) && !empty($ticker_message))
            <div class="ticker-container">
                <div class="ticker">
                    @foreach(explode('|', $ticker_message) as $message)
                        @php $trimmed = trim($message); @endphp
                        @if(!empty($trimmed))
                            <span>{{ $trimmed }}</span>
                        @endif
                    @endforeach
                    {{-- Duplicate for continuous scroll --}}
                    @foreach(explode('|', $ticker_message) as $message)
                        @php $trimmed = trim($message); @endphp
                        @if(!empty($trimmed))
                            <span>{{ $trimmed }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center text-red-500">Ticker Message Empty</div>
        @endif

        <div class="datetime" id="datetime"></div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Update datetime
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            document.getElementById('datetime').textContent = now.toLocaleDateString('id-ID', options);
        }

        // Initial datetime update and refresh every second
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Speech synthesis setup
        const synth = window.speechSynthesis;
        let speaking = false;
        const spokenQueues = new Set();

        function speak(text) {
            if (speaking) return;
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 0.8;
            utterance.volume = 1;
            utterance.pitch = 1;
            speaking = true;
            synth.speak(utterance);
            utterance.onend = function () {
                speaking = false;
            };
        }

        function announceQueue(queue) {
            const text = `Nomor antrian ${queue.number}, silahkan menuju ke ${queue.counter_name}`;
            if (!spokenQueues.has(queue.id)) {
                speak(text);
                spokenQueues.add(queue.id);
                // Remove from spoken set after 30 seconds
                setTimeout(() => spokenQueues.delete(queue.id), 30000);
            }
        }

        // Function to update called queues
        function updateCalledQueues() {
            console.log('Fetching called queues...');
            $.ajax({
                url: '/api/called-queues',
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    console.log('Called queues response:', response);
                    if (response.success) {
                        const calledList = $('#called-list');
                        calledList.empty();

                        if (response.queues.length === 0) {
                            calledList.html('<div class="text-center text-muted">Belum ada antrian yang dipanggil</div>');
                            return;
                        }

                        response.queues.forEach(queue => {
                            console.log('Processing queue:', queue);
                            const queueElement = $(`
                                <div class="called-item new-call" data-queue-id="${queue.id}">
                                    <div class="called-number">${queue.number}</div>
                                    <div class="called-counter">
                                        <i class="bi bi-display me-1"></i>${queue.counter_name}
                                    </div>
                                </div>
                            `);

                            calledList.prepend(queueElement);
                            announceQueue(queue);

                            // Remove new-call class after animation
                            setTimeout(() => {
                                queueElement.removeClass('new-call');
                            }, 1000);
                        });
                    } else {
                        console.error('Error in response:', response);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching called queues:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                }
            });
        }

        // Update active queues
        function updateActiveQueues() {
            console.log('Fetching active queues...');
            $.ajax({
                url: '/api/active-queues',
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    console.log('Active queues response:', response);
                    if (response.success) {
                        const container = $('#queues-container');
                        container.empty();

                        if (response.queues.length === 0) {
                            container.html('<div class="text-center text-muted">Tidak ada antrian aktif</div>');
                            return;
                        }

                        response.queues.forEach(item => {
                            console.log('Processing active queue:', item);
                            const queueElement = $(`
                                <div class="queue-item" data-counter-id="${item.counter.id}">
                                    <div class="counter-name">
                                        <i class="bi bi-display me-2"></i>${item.counter.name}
                                    </div>
                                    <div class="queue-number">${item.queue.number}</div>
                                    <div class="service-name">
                                        <i class="bi bi-building me-2"></i>${item.queue.service_name}
                                    </div>
                                </div>
                            `);

                            container.append(queueElement);
                        });
                    } else {
                        console.error('Error in response:', response);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching active queues:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                }
            });
        }

        // Initial update
        updateActiveQueues();
        updateCalledQueues();

        // Update every 5 seconds
        setInterval(updateActiveQueues, 5000);
        setInterval(updateCalledQueues, 5000);
    </script>
</body>

</html>
