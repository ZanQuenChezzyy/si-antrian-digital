<?php

namespace App\Enums;

enum StatusAntrian: string
{
    case MENUNGGU = 'Menunggu';
    case DIPANGGIL = 'Dipanggil';
    case DILAYANI = 'Dilayani';
    case SELESAI = 'Selesai';
    case DILEWATI = 'Dilewati';
}
