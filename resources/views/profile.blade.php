@extends('layouts.app')

@section('title', 'Vinylora')

@section('head')
    <style>
        .profile-page { background: #1a2a3a; min-height: calc(100vh - 200px); }
    </style>
@endsection

@section('content')
<div class="profile-page flex flex-col items-center justify-center p-6 sm:p-12">
    <div class="bg-white rounded-2xl w-full max-w-4xl p-8 sm:p-12" style="box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);">

        {{-- Header: avatar, name, action buttons --}}
        <div class="flex flex-col sm:flex-row items-center justify-between space-y-6 sm:space-y-0">
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left">
                <div class="relative w-28 h-28 mb-4 sm:mb-0 sm:mr-6">
                    <img src="{{ asset(Auth::user()->avatar ? 'storage/' . Auth::user()->avatar : 'images/avatars/default-avatar.png') }}"
                         alt="User Avatar"
                         class="w-full h-full rounded-full object-cover border-4 border-gray-200 shadow-md">
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">{{ Auth::user()->username }}</h1>
                    <p class="text-gray-500 font-medium mt-1">
                        Member since {{ Auth::user()->created_at->format('F Y') }}
                    </p>
                </div>
            </div>

            <div class="flex space-x-4">
                <a href=""
                   class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-xl font-medium text-sm shadow-md hover:shadow-lg transition-all">
                    Order History
                </a>
            </div>
        </div>

        <hr class="my-8 border-gray-200">

        {{-- Personal information --}}
        <div class="w-full">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Personal Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full">
                <div class="border border-gray-200 rounded-xl p-4">
                    <p class="text-gray-400 text-xs font-semibold mb-1 uppercase tracking-wide">First Name</p>
                    <p class="text-gray-700 text-base font-medium">{{ Auth::user()->fname }}</p>
                </div>
                <div class="border border-gray-200 rounded-xl p-4">
                    <p class="text-gray-400 text-xs font-semibold mb-1 uppercase tracking-wide">Last Name</p>
                    <p class="text-gray-700 text-base font-medium">{{ Auth::user()->lname }}</p>
                </div>
                <div class="border border-gray-200 rounded-xl p-4">
                    <p class="text-gray-400 text-xs font-semibold mb-1 uppercase tracking-wide">Address</p>
                    <p class="text-gray-700 text-base font-medium">{{ Auth::user()->address }}</p>
                </div>
                <div class="border border-gray-200 rounded-xl p-4">
                    <p class="text-gray-400 text-xs font-semibold mb-1 uppercase tracking-wide">Email</p>
                    <p class="text-gray-700 text-base font-medium">{{ Auth::user()->email }}</p>
                </div>
                <div class="border border-gray-200 rounded-xl p-4">
                    <p class="text-gray-400 text-xs font-semibold mb-1 uppercase tracking-wide">Country</p>
                    <p class="text-gray-700 text-base font-medium">{{ optional(Auth::user()->country)->name }}</p>
                </div>
                <div></div>
            </div>
        </div>
    </div>
</div>
@endsection
