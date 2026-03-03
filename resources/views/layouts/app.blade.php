<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Thrift</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Kita paksa semua warna jadi putih-abu-hitam aja */
        body {
            color: #333;
            background-color: #fff;
        }

        .sidebar {
            border-right: 1px solid #ccc;
            min-vh-100;
            padding: 20px;
        }

        .nav-link {
            color: #333;
            padding: 5px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .nav-link:hover {
            color: #000;
            background-color: #f9f9f9;
        }

        hr {
            border-top: 1px solid #ccc;
        }

        .btn-logout {
            background: none;
            border: 1px solid #ccc;
            color: #333;
            width: 100%;
            text-align: left;
            padding: 5px;
        }

        .btn-logout:hover {
            background-color: #eee;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar">
                <h5 class="fw-bold">THRIFTFLOW</h5>
                <hr>
                <div class="nav flex-column">
                    @auth
                        <a href="{{ route('katalog.index') }}" class="nav-link">Katalog</a>
                        <a href="{{ route('booking.index') }}" class="nav-link">Data Booking</a>
                        <a href="{{ route('booking.laporan') }}" class="nav-link">Laporan</a>
                        <div class="mt-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-logout">Logout</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                    @endauth
                </div>
            </div>

            <div class="col-md-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>

</body>

</html>
