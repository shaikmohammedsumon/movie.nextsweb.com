@extends('layouts.frontend.frontendMaster')

@section('content')
    <section id="trending" class="py-12 bg-gray-900">
        <div class="container mx-auto px-4">
            <!-- Section Title -->
            <h2 class="text-3xl font-bold mb-8 text-white">Your Movie</h2>

            <div class="row g-4">
                <!-- Movie Image + Details -->
                <div class="col-lg-6 d-flex text-white gap-3 col-flex-row">
                    {{-- col-lg-6 d-flex flex-column flex-lg-row text-white gap-3 --}}
                    <div class="flex-shrink-0">
                        <img src="{{ asset('asset/dashboard/image/post') }}/{{ $singleposts->image }}"
                            alt="{{ $singleposts->title }}" class="img-fluid rounded shadow-lg border border-gray-700"
                            style="width: 220px; height: 300px; object-fit: cover;">
                    </div>
                    <div>
                        <h3 class="text-2xl font-semibold mb-3">{{ $singleposts->title }}</h3>
                        <p>Category : <a href="{{ route('category.search', $singleposts->category) }}">{{ $singleposts->category }}</a> </p>
                       
                        <p class="mt-2 text-gray-300 text-white" style="color: white;">{!! $singleposts->description !!}</p>
                    </div>
                </div>

                <!-- Category Buttons -->
                <div class="col-12 col-lg-6  ">
                    <h4 class="text-white mb-3 bg-gray-700 p-3 text-center">Select Category</h4>
                    <div class="d-flex flex-wrap gap-2 d-flex justify-content-center">
                        @foreach ($category as $view)
                            <a href="{{ route('category.search', $view->slug) }}"
                                class="btn btn-success btn-sm col-3 ">{{ $view->name }}</a>
                        @endforeach

                    </div>
                </div>
            </div>
            <!-- Download Buttons -->
            <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start mt-4">

                @if ($singleposts->downloadOne != 'null')
                    <a href="{{ $singleposts->downloadOne }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadOneTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadTwo != 'null')
                    <a href="{{ $singleposts->downloadTwo }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadTwoTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadThree != 'null')
                    <a href="{{ $singleposts->downloadThree }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadThreeTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadFour != 'null')
                    <a href="{{ $singleposts->downloadFour }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadFourTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadFive != 'null')
                    <a href="{{ $singleposts->downloadFive }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadFiveTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadSix != 'null')
                    <a href="{{ $singleposts->downloadSix }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadSixTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadSeven != 'null')
                    <a href="{{ $singleposts->downloadSeven }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadSevenTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadEight != 'null')
                    <a href="{{ $singleposts->downloadEight }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadEightTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadNine != 'null')
                    <a href="{{ $singleposts->downloadNine }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadNineTitle }}
                    </a>
                @endif

                @if ($singleposts->downloadTen != 'null')
                    <a href="{{ $singleposts->downloadTen }}" target="_blank" class="btn btn-outline-success btn-sm mb-1">
                        {{ $singleposts->downloadTenTitle }}
                    </a>
                @endif


            </div>
        </div>

    </section>
    <hr>



    <!-- ================= Latest Movies ================= -->
    <section id="trending" class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-8">Relative Movies</h2>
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

    </section>
@endsection
