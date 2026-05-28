@extends('layouts.app')

@section('title', 'Checkout')

@section('head')
    <style>
        .cart-page { background-color: #f1f5f9; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 20px;
        }
        .place-order-btn {
            background-color: #4ade80;
            box-shadow: 0 0 20px rgba(74, 222, 128, 0.3);
            transition: all 0.3s ease;
        }
        .place-order-btn:hover {
            background-color: #22c55e;
            box-shadow: 0 0 25px rgba(74, 222, 128, 0.45);
            transform: translateY(-1px);
        }
    </style>
@endsection

@section('content')
<div class="cart-page min-h-screen">
    <div class="max-w-7xl mx-auto px-6 py-12">

        {{-- Flash messages --}}
        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 text-red-600 text-sm border border-red-200">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-green-50 text-green-600 text-sm border border-green-200">{{ session('success') }}</div>
        @endif
        @if(session('warning'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-yellow-50 text-yellow-600 text-sm border border-yellow-200">{{ session('warning') }}</div>
        @endif

        @if(!isset($cart) || !$cart || $cart->items->isEmpty())
            {{-- Empty cart --}}
            <div class="flex flex-col items-center justify-center py-24">
                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                          stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                </svg>
                <p class="text-gray-500 text-lg mb-2">Your cart is empty</p>
                <a href="{{ route('marketplace') }}"
                   class="mt-4 px-6 py-2.5 text-sm font-semibold text-white bg-brand-blue hover:bg-blue-600 rounded-xl shadow-md transition-colors">
                    Browse Marketplace
                </a>
            </div>
        @else
            @foreach($itemsBySeller as $sellerIndex => $sellerItems)
                @php
                    $itemCount = count($sellerItems['items']);
                    $subtotal = $sellerItems['subtotal'];
                    $shipping = $sellerItems['shipping'];
                    $orderTotal = $subtotal + $shipping;
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">

                    {{-- Left column: items + shipping --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Cart items card --}}
                        <section class="glass-card p-6">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Order from {{ $sellerItems['seller']->username }}</h2>

                            <div class="space-y-8">
                                @foreach($sellerItems['items'] as $item)
                                    <div class="flex items-start justify-between">
                                        <div class="flex gap-4">
                                            <div class="w-24 h-24 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                                                <a href="{{ route('vinyl.release', $item->listing->vinyl->vinyl_id) }}">
                                                    <img src="{{ $item->listing->vinyl->cover }}"
                                                         alt="{{ $item->listing->vinyl->title }}"
                                                         class="w-full h-full object-cover">
                                                </a>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-medium text-gray-900">
                                                    <a href="{{ route('vinyl.release', $item->listing->vinyl->vinyl_id) }}" class="hover:text-brand-blue transition-colors">
                                                        {{ $item->listing->vinyl->artist }} - {{ $item->listing->vinyl->title }}
                                                    </a>
                                                </h3>
                                                <p class="text-gray-400 text-sm mt-1">Media: <span class="text-gray-600">{{ $item->listing->vinyl_condition }}</span></p>
                                                <p class="text-gray-400 text-sm">Sleeve: <span class="text-gray-600">{{ $item->listing->cover_condition }}</span></p>
                                                <p class="text-lg font-bold text-gray-900 mt-2">€{{ number_format($item->price, 2) }}</p>
                                            </div>
                                        </div>
                                        <form action="{{ route('cart.remove', $item->cart_item_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex items-center text-gray-400 hover:text-red-500 text-sm transition-colors mt-1">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                          stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                                </svg>
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        {{-- Shipping card --}}
                        <section class="glass-card p-6">
                            <h2 class="text-2xl font-bold text-gray-800 mb-4">Shipping</h2>

                            <div class="relative">
                                <select class="shipping-selector w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue appearance-none text-sm"
                                        data-seller-index="{{ $sellerIndex }}"
                                        data-subtotal="{{ $subtotal }}">
                                    <option value="standard" data-price="{{ $shipping }}">Standard - DPD Classic (€{{ number_format($shipping, 2) }})</option>
                                    <option value="expedited" data-price="{{ $shipping * 1.5 }}">Expedited - DHL Parcel Express (€{{ number_format($shipping * 1.5, 2) }})</option>
                                    <option value="express" data-price="{{ $shipping * 2 }}">Express - UPS Express Saver (€{{ number_format($shipping * 2, 2) }})</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-gray-400 text-xs mt-2 px-1">Delivery in 3-7 business days</p>

                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-600 mb-2">Shipping Address</label>
                                <textarea class="shipping-address-textarea w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-brand-blue focus:border-brand-blue text-sm resize-none"
                                          rows="3" name="shipping_address-{{ $sellerIndex }}" required>{{ Auth::user()->address }}</textarea>
                            </div>
                        </section>
                    </div>

                    {{-- Right column: summary --}}
                    <aside class="lg:col-span-4">
                        <div class="glass-card p-6 sticky top-28">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Order Summary</h2>

                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between text-gray-500">
                                    <span>Items ({{ $itemCount }}):</span>
                                    <span class="text-gray-900 font-medium">€{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-500 shipping-cost" data-seller-index="{{ $sellerIndex }}">
                                    <span>Shipping:</span>
                                    <span class="text-gray-900 font-medium">€<span class="shipping-value">{{ number_format($shipping, 2) }}</span></span>
                                </div>
                                <hr class="border-gray-200 my-4">
                                <div class="flex justify-between items-baseline seller-total" data-seller-index="{{ $sellerIndex }}">
                                    <span class="text-xl font-bold text-gray-900">Order Total:</span>
                                    <span class="text-2xl font-bold text-gray-900">€<span class="seller-total-value">{{ number_format($orderTotal, 2) }}</span></span>
                                </div>
                            </div>

                            {{-- Payment methods --}}
                            <div class="mb-6">
                                <h3 class="text-xs font-medium text-gray-400 mb-3 uppercase tracking-wider">Payment methods</h3>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                                        <input type="radio" name="payment-{{ $sellerIndex }}" value="paypal" checked class="sr-only">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 18c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"></path>
                                        </svg>
                                        PayPal
                                    </label>
                                    <label class="flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                                        <input type="radio" name="payment-{{ $sellerIndex }}" value="credit_card" class="sr-only">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                                                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                        </svg>
                                        Credit Card
                                    </label>
                                </div>
                            </div>

                            {{-- Terms --}}
                            <div class="flex items-start mb-8">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="terms-{{ $sellerIndex }}"
                                           class="terms-checkbox w-4 h-4 bg-gray-50 border-gray-300 rounded focus:ring-brand-blue text-brand-blue">
                                </div>
                                <div class="ml-3 text-xs">
                                    <label for="terms-{{ $sellerIndex }}" class="text-gray-500 leading-relaxed cursor-pointer">
                                        Terms &amp; Privacy<br>
                                        <span class="text-gray-400">I agree to Vinylora's <a href="#" class="underline hover:text-gray-700">Terms of Service</a> and <a href="#" class="underline hover:text-gray-700">Privacy Policy</a>.</span>
                                    </label>
                                </div>
                            </div>

                            {{-- Place order --}}
                            <button type="submit" class="place-order-btn w-full py-4 rounded-2xl text-gray-900 font-bold text-lg flex items-center justify-center gap-2"
                                    data-seller-index="{{ $sellerIndex }}">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path clip-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" fill-rule="evenodd"></path>
                                </svg>
                                Place Order
                            </button>

                        </div>
                    </aside>
                </div>
            @endforeach
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.shipping-selector').forEach(selector => {
        selector.addEventListener('change', function() {
            const idx = this.dataset.sellerIndex;
            const opt = this.options[this.selectedIndex];
            const price = parseFloat(opt.dataset.price);
            const subtotal = parseFloat(this.dataset.subtotal);

            document.querySelector(`.shipping-cost[data-seller-index="${idx}"] .shipping-value`).textContent = price.toFixed(2);
            document.querySelector(`.seller-total[data-seller-index="${idx}"] .seller-total-value`).textContent = (subtotal + price).toFixed(2);

            const form = document.querySelector(`.place-order-btn[data-seller-index="${idx}"]`).closest('form');
            form.querySelector('.shipping-method-input').value = this.value;
            form.querySelector('.shipping-cost-input').value = price;
        });
    });

    document.querySelectorAll('input[type="radio"][name^="payment-"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const idx = this.name.split('-')[1];
            const form = document.querySelector(`.place-order-btn[data-seller-index="${idx}"]`).closest('form');
            form.querySelector('.payment-method-input').value = this.value;
        });
    });

    document.querySelectorAll('.checkout-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('.place-order-btn');
            const idx = btn.dataset.sellerIndex;
            const textarea = document.querySelector(`textarea[name="shipping_address-${idx}"]`);
            const terms = document.getElementById(`terms-${idx}`);

            if (!textarea || !textarea.value.trim()) {
                alert('Please enter a shipping address');
                return;
            }
            if (!terms || !terms.checked) {
                alert('Please agree to the Terms of Service and Privacy Policy');
                return;
            }

            this.querySelector('.shipping-address-input').value = textarea.value;
            btn.disabled = true;
            btn.textContent = 'Processing...';
            this.submit();
        });
    });
});
</script>
@endsection
