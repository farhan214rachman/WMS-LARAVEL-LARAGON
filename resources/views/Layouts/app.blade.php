<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS - Warehouse Management System</title>
    <!-- Bootstrap 5  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 20px; }
    </style>
</head>
<body>

    <!-- Navbar Sederhana -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">📦 WMS System</a>
        </div>
    </nav>

    <!-- Di sini nanti konten halaman akan muncul berganti-ganti -->
    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Cari elemen notifikasi (class .alert)
            var alertElement = document.querySelector('.alert');
            
            // Jika notifikasi ketemu
            if (alertElement) {
                // Tunggu 5 detik (5000 milidetik)
                setTimeout(function() {
                    // Pakai fitur Bootstrap untuk menutup alert secara halus
                    var alertInstance = new bootstrap.Alert(alertElement);
                    alertInstance.close();
                }, 2000);
            }
        });
    </script>
</body>
</html>