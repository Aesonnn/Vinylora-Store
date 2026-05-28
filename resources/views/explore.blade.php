@extends('layouts.app')

@section('title', 'Explore Vinyls')

@section('head')
    <style>
        .neo-bg { background: #e0e5ec; }
        .neo-card {
            background: #e0e5ec;
            border-radius: 18px;
            box-shadow: 6px 6px 12px #b8bec7, -6px -6px 12px #ffffff;
        }
        .neo-card-sm {
            background: #e0e5ec;
            border-radius: 14px;
            box-shadow: 4px 4px 8px #b8bec7, -4px -4px 8px #ffffff;
            transition: all 0.25s ease;
        }
        .neo-card-sm:hover {
            box-shadow: 6px 6px 14px #b8bec7, -6px -6px 14px #ffffff;
            transform: translateY(-2px);
        }
        .neo-inset {
            background: #e0e5ec;
            border: none;
            border-radius: 10px;
            box-shadow: inset 3px 3px 6px #b8bec7, inset -3px -3px 6px #ffffff;
            padding: 10px 14px;
            font-size: 0.875rem;
            color: #374151;
            outline: none;
            width: 100%;
            transition: box-shadow 0.2s ease;
            appearance: none;
        }
        .neo-inset:focus {
            box-shadow: inset 5px 5px 10px #b8bec7, inset -5px -5px 10px #ffffff;
        }
        .neo-btn-blue {
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            color: white;
            border: none;
            border-radius: 10px;
            box-shadow: 3px 3px 8px #b8bec7, -3px -3px 8px #ffffff;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .neo-btn-blue:hover {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            box-shadow: 2px 2px 4px #b8bec7, -2px -2px 4px #ffffff;
            transform: translateY(-1px);
        }
        .neo-btn-blue:active {
            box-shadow: inset 2px 2px 4px rgba(0,0,0,0.2), inset -2px -2px 4px rgba(255,255,255,0.1);
        }
        .neo-page-btn {
            background: #e0e5ec;
            border: none;
            border-radius: 8px;
            box-shadow: 3px 3px 6px #b8bec7, -3px -3px 6px #ffffff;
            transition: all 0.2s ease;
        }
        .neo-page-btn:hover {
            box-shadow: 2px 2px 4px #b8bec7, -2px -2px 4px #ffffff;
        }
        .neo-page-active {
            background: #3b82f6;
            color: white;
            box-shadow: inset 2px 2px 4px rgba(0,0,0,0.15), inset -2px -2px 4px rgba(255,255,255,0.1);
        }
        /* Range slider neomorphic */
        input[type='range'] { -webkit-appearance: none; width: 100%; background: transparent; }
        input[type='range']::-webkit-slider-runnable-track {
            width: 100%; height: 6px;
            background: #e0e5ec;
            border-radius: 3px;
            box-shadow: inset 2px 2px 4px #b8bec7, inset -2px -2px 4px #ffffff;
        }
        input[type='range']::-webkit-slider-thumb {
            -webkit-appearance: none; height: 18px; width: 18px; border-radius: 50%;
            background: #e0e5ec;
            box-shadow: 3px 3px 6px #b8bec7, -3px -3px 6px #ffffff;
            margin-top: -6px; cursor: pointer;
        }
        input[type='range']::-moz-range-track {
            height: 6px;
            background: #e0e5ec;
            border-radius: 3px;
            box-shadow: inset 2px 2px 4px #b8bec7, inset -2px -2px 4px #ffffff;
            border: none;
        }
        input[type='range']::-moz-range-thumb {
            height: 18px; width: 18px; border-radius: 50%;
            background: #e0e5ec;
            box-shadow: 3px 3px 6px #b8bec7, -3px -3px 6px #ffffff;
            border: none; cursor: pointer;
        }
    </style>
@endsection

@section('content')
<div class="neo-bg">
    <div class="flex min-h-screen">
        {{-- Sidebar Filters --}}
        <aside class="w-85 p-6 flex flex-col gap-5">
            <div class="neo-card p-6">
                <h2 class="text-lg font-bold text-gray-700 mb-5">Filter By</h2>

                <form id="filter-form" method="get" action="{{ route('explore') }}" class="flex flex-col gap-5">
                    {{-- Genre --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="genre" class="text-sm font-semibold text-gray-600">Genre:</label>
                        <div class="relative">
                            <select name="genre" id="genre" onchange="document.getElementById('filter-form').submit()"
                                    class="neo-inset pr-8">
                                <option value="">All</option>
                                @foreach($genres as $genre)
                                    <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>{{ $genre }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Artist --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="artist" class="text-sm font-semibold text-gray-600">Artist:</label>
                        <div class="relative">
                            <select name="artist" id="artist" onchange="document.getElementById('filter-form').submit()"
                                    class="neo-inset pr-8">
                                <option value="">All</option>
                                @foreach($artists as $artist)
                                    <option value="{{ $artist }}" {{ request('artist') == $artist ? 'selected' : '' }}>{{ $artist }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Year Range Slider --}}
                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-semibold text-gray-600">Year Range:</label>
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span id="year-start-label">1950</span>
                            <span id="year-end-label">2026</span>
                        </div>
                        <input type="range" min="1950" max="2026" value="1950" class="cursor-pointer"
                               id="year-range-slider"
                               oninput="document.getElementById('year-start-label').textContent = this.value">
                    </div>

                    {{-- Price Range Slider --}}
                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-semibold text-gray-600">Price Range:</label>
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>$<span id="price-start-label">0</span></span>
                            <span>$<span id="price-end-label">1000</span></span>
                        </div>
                        <input type="range" min="0" max="1000" value="1000" class="cursor-pointer"
                               id="price-range-slider"
                               oninput="document.getElementById('price-end-label').textContent = this.value">
                    </div>

                    {{-- Sort --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="sort" class="text-sm font-semibold text-gray-600">Sort by:</label>
                        <div class="relative">
                            <select name="sort" id="sort" onchange="document.getElementById('filter-form').submit()"
                                    class="neo-inset pr-8">
                                <option value="">Default</option>
                                <option value="title"  {{ request('sort') == 'title'  ? 'selected' : '' }}>Title</option>
                                <option value="artist" {{ request('sort') == 'artist' ? 'selected' : '' }}>Artist</option>
                                <option value="year"   {{ request('sort') == 'year'   ? 'selected' : '' }}>Year</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2">
                        <a href="{{ route('explore') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">Clear Filters</a>
                    </div>
                </form>
            </div>
        </aside>

        {{-- Album Grid --}}
        <main class="flex-grow p-6">
            @if($vinyls->count())
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
                    @foreach($vinyls as $vinyl)
                        <div class="neo-card-sm p-4 flex flex-col">
                            <a href="{{ route('vinyl.release', $vinyl->vinyl_id) }}">
                                @if($vinyl->cover)
                                    <img src="{{ $vinyl->cover }}" alt="{{ $vinyl->title }} cover"
                                         class="w-full aspect-square object-cover rounded-lg mb-3" style="box-shadow: inset 2px 2px 4px rgba(0,0,0,0.1);">
                                @else
                                    <div class="w-full aspect-square flex items-center justify-center rounded-lg mb-3 text-gray-500 text-center font-medium p-4"
                                         style="background:#d5dbe3; box-shadow: inset 3px 3px 6px #b8bec7, inset -3px -3px 6px #ffffff;">
                                        {{ $vinyl->title }}
                                    </div>
                                @endif
                            </a>
                            <div class="flex-grow">
                                <h3 class="font-bold text-gray-800 text-sm">{{ $vinyl->artist }}</h3>
                                <p class="text-gray-500 text-xs mb-3 line-clamp-1">{{ $vinyl->title }}</p>
                            </div>
                            <a href="{{ route('vinyl.release', $vinyl->vinyl_id) }}"
                               class="neo-btn-blue w-full py-2 text-sm font-semibold text-center block">
                                View Release
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8 flex justify-center">
                    @if ($vinyls->hasPages())
                        <nav class="flex items-center gap-2">
                            @if ($vinyls->onFirstPage())
                                <span class="neo-page-btn w-9 h-9 flex items-center justify-center text-gray-300 text-sm opacity-50">&lsaquo;</span>
                            @else
                                <a href="{{ $vinyls->previousPageUrl() }}"
                                   class="neo-page-btn w-9 h-9 flex items-center justify-center text-gray-600 text-sm">&lsaquo;</a>
                            @endif

                            @foreach ($vinyls->getUrlRange(1, $vinyls->lastPage()) as $page => $url)
                                @if ($page == $vinyls->currentPage())
                                    <span class="neo-page-btn neo-page-active w-9 h-9 flex items-center justify-center font-semibold text-sm">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}"
                                       class="neo-page-btn w-9 h-9 flex items-center justify-center text-gray-700 text-sm">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($vinyls->hasMorePages())
                                <a href="{{ $vinyls->nextPageUrl() }}"
                                   class="neo-page-btn w-9 h-9 flex items-center justify-center text-gray-600 text-sm">&rsaquo;</a>
                            @else
                                <span class="neo-page-btn w-9 h-9 flex items-center justify-center text-gray-300 text-sm opacity-50">&rsaquo;</span>
                            @endif
                        </nav>
                    @endif
                </div>
            @else
                <p class="text-gray-600">No vinyls found.</p>
            @endif
        </main>
    </div>
</div>
@endsection
