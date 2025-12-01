@extends('layouts.frontend.frontendMaster')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>

    @php
        // Width of your image
        $imageWidth = 150;

        // Approx container width
        $screenWidth = 1200;

        // How many images needed to fill the screen + extra
        $needCount = ceil($screenWidth / $imageWidth) + 4;

        // If only 1 image exists → repeat it
        $repeatPosts = count($posts) == 1 ? array_fill(0, $needCount, $posts[0]) : $posts;
    @endphp

    <section class="py-8 bg-gray-800">
        <div class="container mx-auto px-4">

            <style>
                .carousel-cell {
                    width: 150px;
                    margin: 0 10px !important;
                    padding: 0 !important;
                }

                .carousel-cell img {
                    width: 150px;
                    height: 200px;
                    object-fit: cover;
                    display: block;
                    border-radius: 0.5rem;
                }
            </style>

            <div class="carousel">

                @foreach ($repeatPosts as $view)
                    <a href="{{ route('single', $view->slug) }}">
                        <div class="carousel-cell">
                            <img src="{{ asset('asset/dashboard/image/post/' . $view->image) }}" alt="{{ $view->title }}">
                        </div>
                    </a>
                @endforeach
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    var flkty = new Flickity('.carousel', {
                        autoPlay: false,
                        wrapAround: true,
                        freeScroll: true,
                        contain: false,
                        prevNextButtons: false,
                        pageDots: false,
                        draggable: true
                    });

                    // Continuous smooth scroll
                    var tickerSpeed = 1;

                    // Start offset → hides first repeated image
                    flkty.x = -150;

                    function update() {
                        flkty.x -= tickerSpeed;
                        flkty.positionSlider();
                        flkty.dispatchEvent('scroll');
                        requestAnimationFrame(update);
                    }

                    update();

                });
            </script>

        </div>
    </section>


    <!-- Hero Section -->
    <section class="relative bg-gray-700 py-12">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-center">
            <div class="md:w-1/2 mb-6 md:mb-0 text-center ">
                <h2 class="text-4xl font-bold mb-4">Watch the Latest Movies</h2>
                <p class="mb-6">Find your favorite movies and download instantly. Stay updated with trending films and top
                    picks!</p>
                <a href="#trending"
                    class="bg-yellow-400 text-gray-900 px-6 py-3 rounded font-semibold hover:bg-yellow-300 transition">Browse
                    Movies</a>
            </div>
        </div>
    </section>



    <!-- ================= Trending Movies ================= -->
    <section id="trending" class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-8">Trending Movies</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach ($posts as $view)
                    <div class="bg-gray-800 rounded shadow-lg overflow-hidden hover:scale-105 transform transition">
                        <div class="w-full aspect-[3/4]"> <!-- Aspect ratio 3:4 -->
                            <img src="{{ asset('asset/dashboard/image/post/' . $view->image) }}" alt="{{ $view->title }}"
                                class="w-full h-full object-cover rounded">
                        </div>
                        <div class="p-2 text-center">
                            <h3 class="font-semibold text-sm mb-1">{{ $view->title }}</h3>
                            <a href="{{ route('single', $view->slug) }}"
                                class="text-yellow-400 text-sm hover:underline">Download</a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <nav>
                    <ul class="pagination justify-content-center my-4">

                        {{-- Page Numbers --}}
                        @foreach ($posts->toArray()['links'] as $link)
                            @if ($link['url'] === null)
                                <li class="page-item disabled">
                                    <span class="page-link bg-gray-800 text-white border-0">{!! $link['label'] !!}</span>
                                </li>
                            @elseif ($link['active'])
                                <li class="page-item active">
                                    <span class="page-link bg-yellow-400 text-dark border-0">{!! $link['label'] !!}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link bg-gray-800 text-white border-0"
                                        href="{{ $link['url'] }}">{!! $link['label'] !!}</a>
                                </li>
                            @endif
                        @endforeach




                    </ul>
                </nav>
            @endif

            <style>
                .bg-gray-800 {
                    background-color: #1f2937 !important;
                }

                .bg-yellow-400 {
                    background-color: #facc15 !important;
                }

                .pagination .page-link:hover {
                    background: #facc15 !important;
                    color: #000 !important;
                }
                .pagination .page-link{
                    margin: 0 10px;
                }
            </style>

        </div>
    </section>



    <!-- Swiper JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            slidesPerView: 5, // desktop
            spaceBetween: 10, // fixed 10px gap
            breakpoints: {
                320: {
                    slidesPerView: 2,
                    spaceBetween: 10
                },
                640: {
                    slidesPerView: 3,
                    spaceBetween: 10
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 10
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 10
                }
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });
    </script>
@endsection
