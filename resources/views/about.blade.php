@extends('layout')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-primary-dark to-primary text-white py-20">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">About TUK E-Meal</h1>
        <p class="text-lg md:text-xl mb-6 max-w-2xl mx-auto">
            A smart and convenient meal system designed for students and staff of the 
            <span class="text-accent font-semibold">Technical University of Kenya</span>.
        </p>
    </div>
</section>

<!-- Story Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=900&q=80" 
             alt="Cafeteria" 
             class="rounded-2xl shadow-lg object-cover w-full h-96">

        <div>
            <h2 class="text-3xl font-bold text-primary mb-4">Our Story</h2>
            <p class="text-gray-700 mb-4">
                The TUK E-Meal system was developed to modernize how students and staff access 
                meals at the university. No more long queues or uncertainty about menu availability.  
            </p>
            <p class="text-gray-700">
                With just a few clicks, you can browse the menu, place your order, and enjoy fresh 
                and affordable meals prepared by our dedicated cafeteria team.
            </p>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-primary mb-12">Why Choose TUK E-Meal?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="feature-card bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
                <i class="fas fa-bolt text-4xl text-accent mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Fast & Easy</h3>
                <p class="text-gray-600">Order your meals online anytime, anywhere without long queues.</p>
            </div>
            <div class="feature-card bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
                <i class="fas fa-leaf text-4xl text-accent mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Nutritious Meals</h3>
                <p class="text-gray-600">Healthy and balanced meals prepared to keep you energized.</p>
            </div>
            <div class="feature-card bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
                <i class="fas fa-wallet text-4xl text-accent mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Affordable</h3>
                <p class="text-gray-600">Pocket-friendly prices tailored for students and staff.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team/Cafeteria Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <div>
            <h2 class="text-3xl font-bold text-primary mb-4">Our Cafeteria Team</h2>
            <p class="text-gray-700 mb-4">
                Behind every delicious meal is a team of skilled chefs, servers, and staff who ensure 
                the highest quality of service. We are committed to creating a comfortable dining 
                experience for every student and staff member.
            </p>
            <p class="text-gray-700">
                Together, we strive to make TUK E-Meal more than just food — it’s about community, 
                convenience, and care.
            </p>
        </div>
        <img src="https://images.unsplash.com/photo-1565608087341-404b25492fee?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGNoZWZzfGVufDB8fDB8fHww" 
             alt="Team" 
             class="rounded-2xl shadow-lg object-cover w-full h-96">
    </div>
</section>


<!-- Complaint / Contact Form -->
        <div class="bg-gray-50 p-8 rounded-2xl shadow-lg">
            <h2 class="text-2xl font-bold text-primary mb-4">Have a Complaint or Feedback?</h2>
            <p class="text-gray-600 mb-6">We value your feedback. Please fill out the form below and we’ll get back to you as soon as possible.</p>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/complaints"  method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-gray-700 font-semibold">Your Name</label>
                    <input type="text" name="name" id="name" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary focus:outline-none" 
                           required>
                </div>

                <div>
                    <label for="email" class="block text-gray-700 font-semibold">Your Email</label>
                    <input type="email" name="email" id="email" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary focus:outline-none" 
                           required>
                </div>

                <div>
                    <label for="description" class="block text-gray-700 font-semibold">Your Message</label>
                    <textarea name="description" id="description" rows="5" 
                              class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary focus:outline-none"
                              required></textarea>
                </div>

                <button type="submit" 
                        class="bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-light transition">
                    Submit Complaint
                </button>
            </form>
        </div>
    </div>
@endsection
