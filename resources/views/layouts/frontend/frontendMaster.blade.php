<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moview.NextsWeb.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('asset/frontend/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" type="image/png" href="{{ asset('asset/dashboard/image/nextsweb.png') }}">
</head>

<body class="bg-gray-900 text-white font-sans">

    <header class="bg-gray-800 shadow-md border-b border-black fixed top-0 left-0 w-full z-50">
        <div class="container mx-auto flex justify-between items-center px-4 py-1">
            <!-- Logo -->
            <div>
                <a href="{{ route('home') }}">
                    <h1 class="text-2xl font-bold text-yellow-400 d-none d-lg-block">
                        Movie.NextsWeb.com
                    </h1>
                </a>
                <a href="{{ route('home') }}">
                    <img src="{{ asset('asset/dashboard/image/nextsweb.png') }}" alt="Logo"
                        class="d-block d-lg-none" style="width: 50px; height: 50px;">
                </a>
            </div>
            <!-- Menu -->
            <nav>
                <ul class="flex space-x-6 ">
                    <li><a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Home</a></li>
                    @foreach ($category as $view)
                        <li>
                            <a href="{{ route('category.search', $view->slug) }}"
                                class="hover:text-yellow-400 transition">{{ $view->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <section class="py-8 bg-gray-800 d-none d-lg-block">
                <div class="container mx-auto px-4">
                    <form action="{{ route('movies.search') }}" method="GET" class="flex max-w-lg mx-auto">
                        <input type="text" name="q" placeholder="Search movies..."
                            class="w-full px-4 py-2 rounded-l bg-gray-700 border border-gray-600 focus:outline-none">

                        <button type="submit"
                            class="bg-yellow-400 text-gray-900 px-4 py-2 rounded-r hover:bg-yellow-300">
                            Search
                        </button>
                    </form>
                </div>
            </section>
        </div>
        <section class="py-2 bg-gray-800 d-block d-lg-none">
            <div class="container mx-auto">
                <form action="{{ route('movies.search') }}" method="GET" class="flex max-w-lg mx-auto">
                    <input type="text" name="q" placeholder="Search movies..."
                        class="w-full px-4 py-2 rounded-l bg-gray-700 border border-gray-600 focus:outline-none">

                    <button type="submit" class="bg-yellow-400 text-gray-900 px-4 py-2 rounded-r hover:bg-yellow-300">
                        Search
                    </button>
                </form>
            </div>
        </section>
    </header>
    <div class="pt-20"></div>
    <div class="pt-10"></div>

    <!-- Latest Movies -->
    @yield('content')



    <footer class="bg-gray-800 py-6 mt-12 text-light">
        <div class="container" style="max-width: 80%;">
            <div class="row text-center text-md-start justify-content-center">
                <!-- About Section -->
                <div class="col-md-3 mb-4 text-center">
                    <h5 class="text-warning fw-bold">Movie.NextsWeb</h5>
                    <div class="d-flex align-items-center gap-2 small text-white">
                        <span>
                            Discover the latest movies, trending releases, and your favorite genres all in one place.
                            Stay updated and stream responsibly.
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn p-0 text-white" style="border: none; background: none;">
                               .
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-3 mb-4 text-center">
                    <h5 class="text-warning fw-bold">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Home</a></li>
                        <li>

                            @foreach ($category as $view)
                                <a href="{{ route('category.search', $view->slug) }}"
                                    class="text-light text-decoration-none">{{ $view->name }}</a>
                            @endforeach
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-md-3 mb-4 text-center">
                    <h5 class="text-warning fw-bold">Contact Us</h5>
                    <ul class="list-unstyled small">
                        <li>Email: <a href="mailto:support@nextsweb.com"
                                class="text-light text-decoration-none">nextsweb@nextsweb.com</a></li>
                        <li>Phone: <a href="tel:+1234567890" class="text-light text-decoration-none">+1 234 567 890</a>
                        </li>
                        <li>Address: Dhaka</li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-md-3 mb-4 text-center">
                    <h5 class="text-warning fw-bold">Follow Us</h5>

                    {{-- <div class="d-flex justify-content-center justify-content-md-start gap-3">
                        <a href="#" class="text-light fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-youtube"></i></a>
                    </div> --}}
                </div>
            </div>

            <hr class="border-secondary">

            <div class="text-center small text-secondary">
                &copy; 2025 Movie Hub. All rights reserved.
            </div>
        </div>
    </footer>

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
</script>

</html>
