<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('buku-tamu:info', function () {
    $this->info('Sistem Buku Tamu Digital TU Teknik Perkapalan ITS');
})->purpose('Menampilkan informasi aplikasi');
