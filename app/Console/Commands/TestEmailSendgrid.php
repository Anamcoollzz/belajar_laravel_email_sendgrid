<?php

namespace App\Console\Commands;

use App\Services\EmailService;
use Illuminate\Console\Command;

class TestEmailSendgrid extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-email-sendgrid';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Email Sendgrid';

    private function generateNumericOTP($n)
    {
        // Fungsi ini menghasilkan OTP numerik dengan panjang $n
        // Gunakan random_int() untuk keamanan yang lebih baik
        $generator = "1357902468";
        $result = "";

        for ($i = 0; $i < $n; $i++) {
            $result .= substr($generator, random_int(0, strlen($generator) - 1), 1);
        }

        return $result;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $code = $this->generateNumericOTP(6);
        $html = view('email', ['code' => $code])->render();
        (new EmailService)->sendWithSendgrid("alevandro1602@gmail.com", "Kode OTP", $html, "Alevandro");
        $this->info('Email sent successfully!');
    }
}
