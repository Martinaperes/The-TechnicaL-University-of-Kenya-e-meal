{{-- resources/views/payment/cancel.blade.php --}}
@extends('layout')

@section('content')
<div class="container mx-auto px-6 py-12 text-center">
    <div class="max-w-md mx-auto">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold mb-2">Payment Failed</h2>
            <p class="text-lg">Your payment was not completed. Please try again.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('checkout.index') }}" class="bg-accent text-white px-6 py-3 rounded-lg font-semibold hover:bg-accent-light transition duration-200">
                Try Again
            </a>
            <a href="{{ route('menu.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-600 transition duration-200">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection