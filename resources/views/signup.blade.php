@extends('layouts.app')

@section('title', 'Vinylora')

@section('head')
    <style>
        .auth-page { background-color: #f1f5f9; }
        .auth-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 0, 0, 0.06);
        }
        .auth-btn {
            background-color: #4ade80;
            box-shadow: 0 0 20px rgba(74, 222, 128, 0.3);
            transition: all 0.3s ease;
        }
        .auth-btn:hover {
            background-color: #22c55e;
            box-shadow: 0 0 25px rgba(74, 222, 128, 0.45);
            transform: translateY(-1px);
        }
    </style>
@endsection

@section('content')
<div class="auth-page min-h-screen flex items-center justify-center p-6">
    <div class="auth-card w-full max-w-lg rounded-2xl p-8 sm:p-10">

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Create your account</h1>
            <p class="text-gray-500 text-sm mt-1">Sign up to start your Vinylora journey</p>
        </div>

        <form action="{{ route('signup') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Name row --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="fname" class="block text-sm font-medium text-gray-600 mb-1.5">First Name</label>
                    <input type="text" id="fname" name="fname" required value="{{ old('fname') }}"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                           placeholder="First name">
                </div>
                <div>
                    <label for="lname" class="block text-sm font-medium text-gray-600 mb-1.5">Last Name</label>
                    <input type="text" id="lname" name="lname" required value="{{ old('lname') }}"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                           placeholder="Last name">
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-600 mb-1.5">Email</label>
                <input type="email" id="email" name="email" required value="{{ old('email') }}"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                       placeholder="you@example.com">
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-gray-600 mb-1.5">Username</label>
                <input type="text" id="username" name="username" required value="{{ old('username') }}"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                       placeholder="Choose a username">
            </div>

            {{-- Password row --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-600 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                           placeholder="Min. 8 characters">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-600 mb-1.5">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                           placeholder="Repeat password">
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-600 mb-1.5">Shipping Address</label>
                <input type="text" id="address" name="address" required value="{{ old('address') }}"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                       placeholder="Street, city">
            </div>

            <div>
                <label for="country" class="block text-sm font-medium text-gray-600 mb-1.5">Country</label>
                <div class="relative">
                    <select id="country" name="country_id" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue appearance-none text-sm">
                        <option value="" disabled selected>Select your country</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->country_id }}" {{ old('country_id') == $country->country_id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="px-4 py-3 rounded-xl bg-red-50 text-red-600 text-sm border border-red-200 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button type="submit"
                    class="auth-btn w-full py-3.5 rounded-2xl text-gray-900 font-bold text-base flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path clip-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" fill-rule="evenodd"></path>
                </svg>
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            Already have an account?
            <a href="{{ route('login') }}" class="text-brand-blue font-medium hover:underline">Log In</a>
        </p>
    </div>
</div>
@endsection
