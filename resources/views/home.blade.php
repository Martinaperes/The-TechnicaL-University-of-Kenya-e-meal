@extends('layout')
@section('content')
<!-- Hero Section -->
    <section class="hero-pattern text-white py-20 md:py-28 rounded-b-3xl mt-10">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">Campus Dining Made <span class="text-accent">Easy</span></h1>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto mb-10">Order delicious meals from campus cafeterias with just a few taps. No queues, no waiting!</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ url('/menu') }}" class="bg-accent text-primary-dark font-semibold py-3 px-8 rounded-full hover:bg-yellow-400 transition shadow-lg hover:shadow-xl inline-flex items-center justify-center">
                    <i class="fas fa-utensils mr-2"></i> Order Now
                </a>
                <a href="{{ url('/about') }}" class="bg-transparent border-2 border-white text-white font-semibold py-3 px-8 rounded-full hover:bg-white hover:text-primary transition shadow-lg hover:shadow-xl inline-flex items-center justify-center">
                    <i class="fas fa-info-circle mr-2"></i> Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-16">Why Choose <span class="text-accent">E-Meal</span>?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border-t-4 border-primary">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-3xl text-primary mb-6 mx-auto">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary text-center mb-4">Save Time</h3>
                    <p class="text-gray-600 text-center">Skip the long queues and order ahead. Your meal will be ready when you arrive.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border-t-4 border-primary">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-3xl text-primary mb-6 mx-auto">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary text-center mb-4">Wide Variety</h3>
                    <p class="text-gray-600 text-center">Choose from multiple cafeterias and hundreds of delicious meals prepared daily.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border-t-4 border-primary">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-3xl text-primary mb-6 mx-auto">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary text-center mb-4">Easy to Use</h3>
                    <p class="text-gray-600 text-center">Our intuitive app makes ordering simple and convenient for everyone.</p>
                </div>
            </div>
        </div>
    </section>

   <!-- Popular Meals Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-4">Popular Meals</h2>
        <p class="text-xl text-center text-gray-600 mb-12">Student favorites this week</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach ($popularMeals as $meal)
    <div class="meal-card bg-white rounded-3xl overflow-hidden shadow-xl w-full md:w-80 lg:w-96 mx-auto mb-6">
        <div class="h-64 overflow-hidden">
            <img src="{{ asset('storage/' . $meal->image) }}" 
                 alt="{{ $meal->name }}" 
                 class="w-full h-full object-cover">
        </div>
        <div class="p-8">
            <h3 class="text-2xl font-bold text-primary mb-3">{{ $meal->name }}</h3>
            <p class="text-gray-700 text-lg">{{ $meal->description }}</p>
        </div>
    </div>
@endforeach



        </div>
    </div>
</section>


            
            <div class="text-center mt-12">
                <a href="{{ url('/menu') }}" class="inline-flex items-center text-primary font-semibold hover:text-primary-light transition">
                    View Full Menu <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-16">How It Works</h2>
            
            <div class="flex flex-col md:flex-row justify-between items-center space-y-12 md:space-y-0">
                <!-- Step 1 -->
                <div class="text-center max-w-xs">
                    <div class="w-24 h-24 bg-primary-light rounded-full flex items-center justify-center text-3xl text-white mb-6 mx-auto">
                        <span class="text-4xl font-bold">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Select Your Meal</h3>
                    <p class="text-gray-600">Browse through our menu and select your favorite meals from various cafeterias.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="text-center max-w-xs">
                    <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center text-3xl text-white mb-6 mx-auto">
                        <span class="text-4xl font-bold">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Place Your Order</h3>
                    <p class="text-gray-600">Customize your order, choose pickup time, and complete your payment securely.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="text-center max-w-xs">
                    <div class="w-24 h-24 bg-primary-dark rounded-full flex items-center justify-center text-3xl text-white mb-6 mx-auto">
                        <span class="text-4xl font-bold">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Pick Up & Enjoy</h3>
                    <p class="text-gray-600">Receive a notification when your order is ready. Skip the line and enjoy your meal!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gradient-to-r from-primary-dark to-primary text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-16">What Students Say</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white/10 backdrop-blur-sm p-8 rounded-2xl">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-primary text-2xl font-bold mr-4">
                            <img src="{{ asset('images/owen.jpg') }}" class="w-20 h-20 object-cover rounded-full mx-auto">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Owen Marquart</h3>
                            <p class="text-accent">Computer Technology</p>
                        </div>
                    </div>
                    <p class="italic">"E-Meal has saved me so much time between classes. I can now order during lectures and pick up my food without waiting in long lines!"</p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="bg-white/10 backdrop-blur-sm p-8 rounded-2xl">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-primary text-2xl font-bold mr-4">
                           <img src="{{ asset('images/jimbo.jpg') }}" class="w-20 h-20 object-cover rounded-full mx-auto">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Jimbo Beryl</h3>
                            <p class="text-accent">International relations</p>
                        </div>
                    </div>
                    <p class="italic">"The variety of options is amazing! I love that I can order from different cafeterias all in one app. The payment system is also very convenient."</p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                        <i class="fas fa-star text-accent"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Download Section -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-6">Get the App</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-10">Download our mobile app for a better ordering experience and exclusive offers</p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a href="#" class="bg-primary text-white py-3 px-6 rounded-lg flex items-center justify-center hover:bg-primary-light transition">
                    <i class="fab fa-google-play text-3xl mr-3"></i>
                    <div class="text-left">
                        <div class="text-xs">GET IT ON</div>
                        <div class="text-lg font-bold">Google Play</div>
                    </div>
                </a>
                
                <a href="#" class="bg-primary text-white py-3 px-6 rounded-lg flex items-center justify-center hover:bg-primary-light transition">
                    <i class="fab fa-apple text-3xl mr-3"></i>
                    <div class="text-left">
                        <div class="text-xs">DOWNLOAD ON THE</div>
                        <div class="text-lg font-bold">App Store</div>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection