<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Layanan;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class QueueController extends Controller
{
    public function index()
    {
        // Kalau ada data yang ingin dikirim ke view, misalnya nama layanan atau settings
        $display_message = Pengaturan::where('kunci', 'display_message')
            ->value('nilai') ?? 'Selamat datang di sistem antrian digital';

        return view('queue.dashboard', compact('display_message'));
    }
    // Halaman utama pemilihan layanan
    public function queue()
    {
        $services = Layanan::where('aktif', true)->get();

        $display_message = Pengaturan::where('kunci', 'display_message')
            ->value('nilai') ?? 'Selamat datang di sistem antrian digital';

        return view('queue.index', compact('services', 'display_message'));
    }

    // Ambil nomor antrian via AJAX
    public function getQueue(Request $request)
    {
        $serviceId = $request->input('service_id');
        $service = Layanan::find($serviceId);

        if (!$service) {
            return response()->json(['success' => false, 'message' => 'Layanan tidak ditemukan']);
        }

        // Ambil loket aktif pertama untuk layanan ini
        $loket = $service->loket()->where('aktif', true)->first();

        if (!$loket) {
            return response()->json(['success' => false, 'message' => 'Loket untuk layanan ini belum tersedia']);
        }

        // Ambil user yang bertugas di loket ini
        $petugas = $loket->petugas()->first(); // bisa disesuaikan logika: siapa yang sedang bertugas

        // Nomor antrian terakhir hari ini
        $today = Carbon::today();
        $lastQueue = Antrian::where('layanan_id', $serviceId)
            ->whereDate('created_at', $today)
            ->latest('id')
            ->first();

        $nextNumber = $lastQueue ? intval(substr($lastQueue->nomor_antrian, strlen($service->awalan))) + 1 : 1;
        $queueNumber = $service->awalan . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Buat antrian baru dengan loket_id dan dilayani_oleh
        $queue = Antrian::create([
            'nomor_antrian' => $queueNumber,
            'layanan_id' => $service->id,
            'loket_id' => $loket->id,
            'dilayani_oleh' => $petugas?->id, // null jika tidak ada petugas
            'status' => \App\Enums\StatusAntrian::MENUNGGU->value,
        ]);

        // Hitung perkiraan waktu tunggu
        $activeQueues = Antrian::where('layanan_id', $service->id)
            ->where('status', \App\Enums\StatusAntrian::MENUNGGU->value)
            ->count();

        $estimatedWait = $activeQueues * $service->estimasi_waktu;

        return response()->json([
            'success' => true,
            'queue' => [
                'id' => $queue->id,
                'number' => $queueNumber,
                'service_name' => $service->nama,
                'loket_name' => $loket->nama,
                'petugas_name' => $petugas?->name, // bisa dikirim ke frontend
                'estimated_wait' => $estimatedWait,
                'active_queues' => $activeQueues,
            ]
        ]);
    }

    public function printQueue($id)
    {
        $queue = Antrian::with('layanan')->findOrFail($id);

        $settings = [
            'company_name' => Pengaturan::where('kunci', 'company_name')->value('nilai') ?? 'SISTEM ANTRIAN',
            'company_address' => Pengaturan::where('kunci', 'company_address')->value('nilai') ?? '',
        ];

        return view('queue.print', compact('queue', 'settings'));
    }

    public function displayIndex()
    {
        // Ambil logo perusahaan dari pengaturan jika ada
        $company_logo = Pengaturan::where('kunci', 'logo_perusahaan')->value('nilai');
        $company_logo = $company_logo ? asset('storage/' . $company_logo) : null;

        // Pesan display dari pengaturan, default jika kosong
        $display_message = Pengaturan::where('kunci', 'display_message')->value('nilai') ?? 'Selamat Datang di Sistem Antrian Digital';

        // Ambil antrian aktif, beserta relasi counter (loket) & layanan
        $current_queues = Antrian::with(['loket', 'layanan'])
            ->whereIn('status', [
                \App\Enums\StatusAntrian::MENUNGGU,
                \App\Enums\StatusAntrian::DIPANGGIL,
                \App\Enums\StatusAntrian::DILAYANI
            ])
            ->orderBy('created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'counter' => [
                        'id' => $item->loket?->id ?? 0,
                        'name' => $item->loket?->nama ?? 'Tidak ada loket',
                    ],
                    'queue' => [
                        'number' => $item->nomor_antrian,
                        'service_name' => $item->layanan?->nama ?? 'Tidak ada layanan',
                        'status' => $item->status, // bisa dikirim ke frontend
                    ]
                ];
            })->toArray();

        // Ambil ticker message dari pengaturan, bisa pakai separator "|"
        $ticker_message = Pengaturan::where('kunci', 'ticker_message')->value('nilai')
            ?? 'Selamat datang|Harap tunggu giliran Anda|Tetap patuhi protokol kesehatan';

        return view('display.index', compact('company_logo', 'display_message', 'current_queues', 'ticker_message'));
    }

    public function getCalledQueues()
    {
        $calledQueues = Antrian::with('loket')
            ->where('status', \App\Enums\StatusAntrian::DIPANGGIL->value)
            ->orderBy('updated_at', 'desc') // urut terbaru dipanggil di atas
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'number' => $item->nomor_antrian,
                    'counter_name' => $item->loket?->nama ?? 'Tidak ada loket',
                ];
            });

        return response()->json([
            'success' => true,
            'queues' => $calledQueues,
        ]);
    }
}
