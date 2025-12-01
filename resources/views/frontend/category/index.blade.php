@extends('layouts.frontend.frontendMaster')
@section('content')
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

                .pagination .page-link {
                    margin: 0 10px;
                }
            </style>

        </div>
    </section>

@endsection
