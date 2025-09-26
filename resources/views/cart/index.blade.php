@extends('layout')

@section('content')
<div class="container mx-auto p-8">
    <h1 class="text-3xl font-bold text-primary mb-6">Your Cart</h1>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cartItems) || count($cartItems) === 0)
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <p class="text-gray-600">Your cart is empty. Browse the <a href="{{ url('/menu') }}" class="text-primary font-semibold">menu</a> to add meals.</p>
        </div>
    @else
        <div class="space-y-6">
            @php $total = 0; @endphp

            @foreach($cartItems as $id => $cartItem)
                @php
                    $subtotal = $cartItem['price'] * $cartItem['quantity'];
                    $total += $subtotal;
                @endphp

                <div class="flex items-center bg-white p-4 rounded-xl shadow-md">
                    <img src="{{ asset('storage/' . $cartItem['image']) }}" class="w-24 h-24 object-cover rounded-lg mr-4" alt="{{ $cartItem['name'] }}">
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold">{{ $cartItem['name'] }}</h2>
                        <p class="text-gray-600">KES {{ number_format($cartItem['price'], 2) }}</p>
                        <p class="text-sm text-gray-500">Qty: {{ $cartItem['quantity'] }}</p>
                        <p class="text-sm text-gray-500">Subtotal: KES {{ number_format($subtotal, 2) }}</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            <button class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
                <div>
                    <p class="text-gray-600">Total</p>
                    <p class="text-2xl font-bold">KES {{ number_format($total, 2) }}</p>
                </div>

                <div class="flex gap-4">
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">Clear Cart</button>
                    </form>

                    <a href="{{ route('checkout') }}" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary-light">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
