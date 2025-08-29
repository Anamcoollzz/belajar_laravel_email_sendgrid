<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Kode Verifikasi Sekali Pakai (OTP)</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
      -webkit-text-size-adjust: 100%;
      -ms-text-size-adjust: 100%;
    }

    .email-container {
      max-width: 600px;
      margin: 20px auto;
      background-color: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .header {
      background-color: #4a90e2;
      color: #ffffff;
      padding: 20px;
      text-align: center;
    }

    .header h1 {
      margin: 0;
      font-size: 24px;
    }

    .content {
      padding: 40px;
      text-align: center;
    }

    .content p {
      font-size: 16px;
      line-height: 1.5;
      color: #333333;
      margin: 0 0 20px;
    }

    .otp-code {
      display: inline-block;
      background-color: #f0f0f0;
      color: #333333;
      font-size: 32px;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 8px;
      letter-spacing: 5px;
      margin-bottom: 30px;
    }

    .warning {
      color: #888888;
      font-size: 14px;
      margin-top: 20px;
    }

    .footer {
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: #999999;
      border-top: 1px solid #eeeeee;
    }

    a {
      color: #4a90e2;
      text-decoration: none;
    }

    @media screen and (max-width: 600px) {
      .email-container {
        width: 100% !important;
        border-radius: 0;
      }

      .content {
        padding: 20px;
      }
    }
  </style>
</head>

<body>

  <div class="email-container">
    <div class="header">
      <h1>Kode Verifikasi</h1>
    </div>
    <div class="content">
      <p>Halo,</p>
      <p>Anda telah meminta kode verifikasi untuk akun Anda di {{ config('app.name') }}.</p>
      <p>Berikut adalah kode OTP Anda:</p>
      <div class="otp-code">{{ $code }}</div>
      <p>Kode ini berlaku selama 5 menit. Mohon jangan bagikan kode ini kepada siapapun.</p>
      <p class="warning">Jika Anda tidak merasa meminta kode ini, mohon abaikan email ini.</p>
    </div>
    <div class="footer">
      <p>Email ini dikirim secara otomatis. Mohon jangan membalas email ini.</p>
      <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Semua Hak Dilindungi.</p>
    </div>
  </div>

</body>

</html>
