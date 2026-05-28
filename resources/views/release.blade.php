@extends('layouts.app')

@section('title', $vinyl->artist . ' - ' . $vinyl->title . ' | Vinylora')

@section('head')
    <style>
        .release-page { background-color: #f1f5f9; }
    </style>
@endsection

@section('content')
<div class="release-page min-h-screen">
    <div class="max-w-6xl mx-auto px-6 py-10">

        {{-- Main info card --}}
        <div class="bg-white rounded-2xl shadow-md p-8 sm:p-10">
            <div class="flex flex-col md:flex-row gap-8">

                {{-- Cover art --}}
                <div class="flex-shrink-0 w-full md:w-80">
                    <img src="{{ $vinyl->cover }}" alt="{{ $vinyl->title }} cover"
                         class="w-full aspect-square object-cover rounded-xl shadow-lg">
                </div>

                {{-- Info --}}
                <div class="flex-grow">
                    <p class="text-sm text-gray-500 mb-1">
                        <a href="{{ route('artist.show', ['artist' => $vinyl->artist]) }}"
                           class="hover:text-brand-blue transition-colors">{{ $vinyl->artist }}</a>
                    </p>
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $vinyl->title }}</h1>

                    <div class="grid grid-cols-2 gap-x-8 gap-y-4 text-sm">
                        <div>
                            <span class="text-gray-400 block">Label</span>
                            <span class="text-gray-700 font-medium">{{ $vinyl->label ?: '—' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Released</span>
                            <span class="text-gray-700 font-medium">{{ $vinyl->year ?: '—' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Genre</span>
                            <span class="text-gray-700 font-medium">{{ $vinyl->genre ?: '—' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Style</span>
                            <span class="text-gray-700 font-medium">{{ $vinyl->style ?: '—' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Format</span>
                            <span class="text-gray-700 font-medium">
                                @if($vinyl->format)
                                    {!! nl2br(e($vinyl->format)) !!}
                                @else
                                    —
                                @endif
                            </span>
                        </div>
                        @if($vinyl->feat)
                        <div>
                            <span class="text-gray-400 block">Featuring</span>
                            <span class="text-gray-700 font-medium">{{ $vinyl->feat }}</span>
                        </div>
                        @endif
                        @if($vinyl->barcode)
                        <div>
                            <span class="text-gray-400 block">Barcode</span>
                            <span class="text-gray-700 font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $vinyl->barcode }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Action buttons --}}
                    @php
                        $demoPrice = round(9.99 + (($vinyl->vinyl_id * 7 + 13) % 3001) / 100, 2);
                    @endphp

                    <div class="mt-8 flex flex-wrap gap-3">
                        <form action="{{ route('cart.add.vinyl') }}" method="POST">
                            @csrf
                            <input type="hidden" name="vinyl_id" value="{{ $vinyl->vinyl_id }}">
                            <button type="submit"
                                    class="bg-brand-blue hover:bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-md">
                                Add to Cart — €{{ number_format($demoPrice, 2) }}
                            </button>
                        </form>

                        <a href="{{ route('listing.create', ['vinyl_id' => $vinyl->vinyl_id]) }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-medium transition-colors">
                            Sell Your Copy
                        </a>
                    </div>

                    {{-- Streaming link --}}
                    @if($vinyl->spotify_link)
                        <div class="mt-6 flex items-center gap-4">
                            <a href="{{ $vinyl->spotify_link }}" target="_blank"
                               class="flex items-center gap-2 text-sm text-gray-500 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/>
                                </svg>
                                Spotify
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tracklist --}}
        @if($vinyl->tracks->count())
        <div class="bg-white rounded-2xl shadow-md mt-8 overflow-hidden">
            <div class="px-8 pt-8 pb-4">
                <h2 class="text-xl font-bold text-gray-800">Tracklist</h2>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left text-gray-400 font-medium px-8 py-3 w-16">#</th>
                        <th class="text-left text-gray-400 font-medium px-4 py-3">Title</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vinyl->tracks as $track)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="px-8 py-3 text-gray-400 font-mono">{{ $track->position }}</td>
                            <td class="px-4 py-3 text-gray-700 font-medium">{{ $track->title }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>
</div>
@endsection
