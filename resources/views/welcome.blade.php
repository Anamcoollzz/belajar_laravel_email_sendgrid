<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir Kirim Email</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="card shadow-lg p-4">
          <div class="card-header bg-primary text-white text-center rounded-top">
            <h4 class="mb-0">Kirim Email</h4>
          </div>
          <div class="card-body">

            @if (session('error'))
              <div class="alert alert-danger">
                {{ session('error') }}
              </div>
            @endif

            @if (session('success'))
              <div class="alert alert-success">
                {{ session('success') }}
              </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="post">
              @csrf
              <div class="mb-3">
                <label for="email" class="form-label">Email Tujuan</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required>
              </div>

              <div class="mb-3">
                <label for="subject" class="form-label">Subjek</label>
                <input type="text" class="form-control" id="subject" name="subject" placeholder="Masukkan subjek email" required>
              </div>

              <div class="mb-3">
                <label for="content" class="form-label">Isi Konten</label>
                <textarea class="form-control" id="content" name="content" rows="6" placeholder="Tulis pesan Anda di sini..." required></textarea>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Kirim</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
