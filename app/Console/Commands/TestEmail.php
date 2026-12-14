<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'email:test {tujuan}';

    protected $description = 'Menguji pengiriman email Laravel';

    public function handle(): int
    {
        $tujuan = $this->argument('tujuan');

        try {
            Mail::raw(
                'Ini adalah email percobaan dari Website Buku Tamu Digital ITS.',
                function ($message) use ($tujuan) {
                    $message->to($tujuan)
                        ->subject('Tes Email - Buku Tamu Digital ITS');
                }
            );

            $this->info('Email berhasil dikirim ke ' . $tujuan);

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Email gagal dikirim: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}