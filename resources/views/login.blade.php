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
    <div class="auth-card w-full max-w-md rounded-2xl p-8 sm:p-10">

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome back</h1>
            <p class="text-gray-500 text-sm mt-1">Sign in to continue to Vinylora</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-gray-600 mb-1.5">Username</label>
                <input type="text" id="username" name="username" required
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                       placeholder="Enter your username">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-600 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm"
                       placeholder="Enter your password">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center text-sm text-gray-500 cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 bg-gray-50 border-gray-300 rounded focus:ring-brand-blue text-brand-blue mr-2">
                    Remember me
                </label>
                <span class="text-sm text-brand-blue hover:underline cursor-pointer">Forgot password?</span>
            </div>

            @if ($errors->has('login'))
                <div class="px-4 py-3 rounded-xl bg-red-50 text-red-600 text-sm border border-red-200">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <button type="submit"
                    class="auth-btn w-full py-3.5 rounded-2xl text-gray-900 font-bold text-base flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path clip-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" fill-rule="evenodd"></path>
                </svg>
                Sign In
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            Don't have an account?
            <a href="{{ route('signup') }}" class="text-brand-blue font-medium hover:underline">Sign Up</a>
        </p>
    </div>
</div>
@endsection
