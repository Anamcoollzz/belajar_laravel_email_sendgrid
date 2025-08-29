<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EmailService;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        try {
            (new EmailService)->sendWithSendgrid(
                $request->input('email'),
                $request->input('subject'),
                $request->input('content')
            );

            // 3. Redirect dengan pesan sukses
            return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim! Terima kasih.');
        } catch (\Exception $e) {
            // 4. Tangani jika pengiriman email gagal
            return redirect()->back()->with('error', 'Maaf, terjadi kesalahan. Pesan Anda gagal dikirim.');
        }
    }
}
