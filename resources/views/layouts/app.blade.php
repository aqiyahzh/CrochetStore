<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crochet Store</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #fff9f5;
            font-family: "Poppins", sans-serif;
        }

        .navbar {
            background-color: #ffb3c6;
        }

        .navbar-brand,
        .nav-link {
            font-weight: 600;
            color: #ffffff !important;
        }

        .nav-link.active {
            text-decoration: underline;
        }

        footer {
            margin-top: 50px;
            padding: 20px;
            background-color: #ffb3c6;
            text-align: center;
            color: #fff;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">CrochetStore</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="/products">
                            Products
                        </a>
                    </li>

                    <!-- ⭐ INI BAGIAN BARU: MENU CATEGORIES -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}" href="/categories">
                            Categories
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="py-4">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer>
        <p>CrochetStore © {{ date('Y') }} - Handmade with Love 🧶</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
