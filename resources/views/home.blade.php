@extends('layouts.app')

@section('title', 'Home')

@section('head')
    <style>
        .hero-banner {
            background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
            border-radius: 18px;
            overflow: hidden;
        }
        .hero-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
@endsection

@section('content')
<div class="min-h-screen bg-white">

    {{-- Hero banner --}}
    <div class="max-w-7xl mx-auto px-6 pt-8">
        <div class="hero-banner w-full h-56 sm:h-72 md:h-80 flex items-center justify-center">
            @if(file_exists(public_path('images/home/hero-banner.png')))
                <img src="{{ asset('images/home/hero-banner.png') }}" alt="Vinyl record player">
            @else
                <div class="flex flex-col items-center gap-2 text-gray-400">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-sm font-medium">Main banner of the website</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Top Releases --}}
    <div class="max-w-7xl mx-auto px-6 pt-10 pb-16">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">TOP RELEASES</h1>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($topReleases as $vinyl)
                <a href="{{ route('vinyl.release', $vinyl->vinyl_id) }}" class="group block">
                    <div class="aspect-square rounded-xl overflow-hidden mb-3 shadow-md">
                        <img src="{{ $vinyl->cover }}" alt="{{ $vinyl->title }} cover"
                             referrerpolicy="no-referrer"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                    </div>
                    <p class="text-sm text-gray-500">{{ $vinyl->artist }}</p>
                    <p class="font-semibold text-gray-800">{{ $vinyl->title }}</p>
                </a>
            @endforeach
        </div>
    </div>

</div>
@endsection
