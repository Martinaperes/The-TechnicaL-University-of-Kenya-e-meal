<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TUK e-Meal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-5xl flex overflow-hidden">

        <!-- Left Side: Form -->
        <div class="w-full md:w-1/2 p-10">
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <img src="https://media.tukenya.ac.ke/general/logo.png" alt="TUK Logo" class="h-20 w-auto">
            </div>

            <h2 class="text-3xl font-bold text-primary-dark text-center mb-3">Create Account</h2>
            <p class="text-center text-gray-600 mb-6">Sign up to access your TUK e-Meal account</p>

            <!-- Display errors -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-gray-700 font-semibold mb-1">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="John Doe" 
                           class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-accent focus:outline-none transition" required>
                </div>

                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <input type="email" name="email" id="email" placeholder="you@example.com" 
                           class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-accent focus:outline-none transition" required>
                </div>

                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-1">Password</label>
                    <input type="password" name="password" id="password" placeholder="********" 
                           class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-accent focus:outline-none transition" required>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="********" 
                           class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-accent focus:outline-none transition" required>
                </div>

                <button type="submit" 
                        class="w-full bg-accent text-primary-dark font-bold py-3 rounded-xl hover:bg-accent-light transition">
                    Register
                </button>
            </form>

            <p class="text-center text-gray-600 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="text-accent font-semibold hover:underline">Login here</a>
            </p>
        </div>

        <!-- Right Side: Image -->
        <div class="hidden md:block w-1/2">
            <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=900&q=80" 
                 alt="TUK e-Meal" class="h-full w-full object-cover">
        </div>

    </div>

</body>
</html>
