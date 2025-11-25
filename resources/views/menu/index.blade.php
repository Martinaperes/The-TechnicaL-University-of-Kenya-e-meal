@extends('layout')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-primary text-white rounded-2xl shadow-lg mb-12 overflow-hidden">
        <img src="{{ asset('images/menu-hero.jpg') }}" 
             alt="Delicious Meals" 
             class="absolute inset-0 w-full h-full object-cover opacity-40">

        <div class="relative z-10 p-12 text-center">
            <h1 class="text-5xl font-extrabold mb-4">Our Delicious and Palatable Menu</h1>
            <p class="text-lg max-w-2xl mx-auto">
                Fresh, affordable, and tasty meals prepared for the Technical University of Kenya community.  
                Choose from breakfast, lunch, snacks, and refreshing drinks.
            </p>
            <a href="#categories" 
               class="mt-6 inline-block bg-white text-primary font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100 transition">
                Explore Menu
            </a>
        </div>
    </div>

    <!-- Categories & Menu Items -->
    <div id="categories" class="container mx-auto p-6">
        @foreach ($categories as $category)
            <h2 class="text-2xl font-semibold text-gray-800 mt-10 mb-4">{{ $category->name }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($category->menuItems as $item)
                    <div class="bg-white rounded-2xl shadow overflow-hidden">
                        <img src="{{ asset('storage/' . $item->image) }}" 
                             alt="{{ $item->name }}" 
                             class="w-full h-48 object-cover">

                        <div class="p-4">
                            <h3 class="font-semibold text-lg">{{ $item->name }}</h3>
                            <p class="text-sm text-gray-600 mb-2">{{ $item->description }}</p>

                            <div class="flex items-center justify-between">
                                <span class="font-bold text-green-600">
                                    KSh {{ number_format($item->price, 0) }}
                                </span>

                                <!-- Add to Cart -->
                                <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-primary text-white px-3 py-1 rounded-lg hover:bg-primary-light">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
@endsection
