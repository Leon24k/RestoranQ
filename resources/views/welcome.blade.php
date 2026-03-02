<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RestoranQ - Modern Dining Experience</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #fcfcfc;
            }
            h1, h2, h3, h4, h5, h6, .font-serif {
                font-family: 'Playfair Display', serif;
            }
        </style>
    </head>
    <body class="antialiased text-gray-800">
        
        <!-- Navbar -->
        <nav class="fixed w-full z-50 transition-all duration-300 bg-white/90 backdrop-blur-md shadow-sm" id="navbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="#" class="text-2xl font-serif font-bold text-gray-900 tracking-wider">RestoranQ<span class="text-amber-600">.</span></a>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#home" class="text-gray-600 hover:text-amber-600 transition-colors">Home</a>
                        <a href="#menu" class="text-gray-600 hover:text-amber-600 transition-colors">Menu</a>
                        <a href="#about" class="text-gray-600 hover:text-amber-600 transition-colors">About</a>
                        <a href="#reservation" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-sm transition-colors text-sm font-medium tracking-wide">Book a Table</a>
                        
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm flex items-center text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                    Login
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="relative h-screen flex items-center justify-center">
            <div class="absolute inset-0 w-full h-full">
                <!-- High quality unsplash image for hero background -->
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Restaurant interior" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-black/50"></div>
            </div>
            
            <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-16">
                <span class="block text-amber-500 font-medium tracking-widest uppercase text-sm mb-4">A Taste of Perfection</span>
                <h1 class="text-5xl md:text-7xl font-serif font-bold text-white leading-tight mb-6">Discover the Art of <br/>Fine Dining</h1>
                <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl mx-auto font-light">Experience culinary excellence with our carefully curated menu, featuring locally sourced ingredients and globally inspired flavors.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#reservation" class="bg-amber-600 hover:bg-amber-700 text-white px-8 py-4 rounded-sm transition-colors text-base font-medium tracking-wide">Make a Reservation</a>
                    <a href="#menu" class="bg-transparent border border-white hover:bg-white hover:text-gray-900 text-white px-8 py-4 rounded-sm transition-colors text-base font-medium tracking-wide">Explore Menu</a>
                </div>
            </div>
        </section>

        <!-- Featured Menu Section -->
        <section id="menu" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-amber-600 font-medium tracking-widest uppercase text-sm">Culinary Delights</span>
                    <h2 class="text-4xl font-serif font-bold text-gray-900 mt-2 mb-4">Our Featured Dishes</h2>
                    <div class="w-24 h-1 bg-amber-600 mx-auto"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Dish 1 -->
                    <div class="group cursor-pointer">
                        <div class="overflow-hidden relative mb-4">
                            <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Grilled Ribeye Steak" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-serif font-bold text-gray-900 group-hover:text-amber-600 transition-colors">Grilled Ribeye Steak</h3>
                                <p class="text-gray-500 text-sm mt-1">Truffle mash, seasonal vegetables, red wine jus</p>
                            </div>
                            <span class="text-amber-600 font-bold">$45</span>
                        </div>
                    </div>

                    <!-- Dish 2 -->
                    <div class="group cursor-pointer">
                        <div class="overflow-hidden relative mb-4">
                            <img src="https://images.unsplash.com/photo-1563379926898-05f45c51040c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Seafood Linguine" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-serif font-bold text-gray-900 group-hover:text-amber-600 transition-colors">Seafood Linguine</h3>
                                <p class="text-gray-500 text-sm mt-1">Fresh mussels, prawns, calamari, white wine sauce</p>
                            </div>
                            <span class="text-amber-600 font-bold">$32</span>
                        </div>
                    </div>

                    <!-- Dish 3 -->
                    <div class="group cursor-pointer">
                        <div class="overflow-hidden relative mb-4">
                            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Pan-Seared Salmon" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-serif font-bold text-gray-900 group-hover:text-amber-600 transition-colors">Pan-Seared Salmon</h3>
                                <p class="text-gray-500 text-sm mt-1">Quinoa salad, asparagus, lemon dill butter</p>
                            </div>
                            <span class="text-amber-600 font-bold">$28</span>
                        </div>
                    </div>

                    <!-- Dish 4 -->
                    <div class="group cursor-pointer">
                        <div class="overflow-hidden relative mb-4">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Artisan Pizza" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-serif font-bold text-gray-900 group-hover:text-amber-600 transition-colors">Margherita Margherita</h3>
                                <p class="text-gray-500 text-sm mt-1">San Marzano tomatoes, buffalo mozzarella, fresh basil</p>
                            </div>
                            <span class="text-amber-600 font-bold">$22</span>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-12">
                    <a href="#" class="inline-block border-b-2 border-amber-600 text-gray-900 hover:text-amber-600 font-medium pb-1 transition-colors uppercase tracking-widest text-sm">View Full Menu</a>
                </div>
            </div>
        </section>

        <!-- About / Vibe Section -->
        <section id="about" class="py-24 bg-gray-50 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <div class="lg:w-1/2">
                        <div class="relative">
                            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Restaurant Ambiance" class="rounded shadow-2xl relative z-10 w-full object-cover min-h-[500px]" />
                            <div class="absolute -bottom-8 -left-8 w-64 h-64 bg-amber-100 rounded z-0 hidden md:block"></div>
                            <div class="absolute -top-8 -right-8 w-64 h-64 border-2 border-amber-600 rounded z-0 hidden md:block"></div>
                        </div>
                    </div>
                    <div class="lg:w-1/2">
                        <span class="text-amber-600 font-medium tracking-widest uppercase text-sm">Our Story</span>
                        <h2 class="text-4xl font-serif font-bold text-gray-900 mt-2 mb-6">A Passion for Exquisite Food & Atmosphere</h2>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Founded in 2026, RestoranQ has been serving the community with exceptional dining experiences. Our chefs blend traditional techniques with modern culinary innovations to create dishes that are both comforting and adventurous.
                        </p>
                        <p class="text-gray-600 mb-8 leading-relaxed">
                            Every ingredient we use is carefully selected from local farms and trusted purveyors, ensuring that each plate we serve is of the highest quality and bursting with flavor.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-8 mb-8">
                            <div>
                                <h4 class="text-4xl font-serif font-bold text-amber-600 mb-2">15+</h4>
                                <p class="text-sm text-gray-500 uppercase tracking-wider">Years of Experience</p>
                            </div>
                            <div>
                                <h4 class="text-4xl font-serif font-bold text-amber-600 mb-2">50+</h4>
                                <p class="text-sm text-gray-500 uppercase tracking-wider">Signature Dishes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reservation Section -->
        <section id="reservation" class="py-24 bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gray-900 rounded-sm overflow-hidden shadow-2xl flex flex-col md:flex-row">
                    <div class="md:w-1/2 bg-amber-600 p-12 text-white flex flex-col justify-center">
                        <span class="font-medium tracking-widest uppercase text-sm text-amber-100 opacity-90">Book a Table</span>
                        <h2 class="text-4xl font-serif font-bold mt-2 mb-6">Reserve Your Experience</h2>
                        <p class="mb-8 text-amber-50">Join us for an unforgettable meal. We recommend booking in advance, especially for weekend dining.</p>
                        
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <span>+1 (555) 123-4567</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                                <span>info@restoranq.com</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>123 Culinary Avenue, NY 10001</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="md:w-1/2 p-12">
                        <form action="#" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                                    <input type="text" id="name" name="name" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors" placeholder="Jason William">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors" placeholder="+1 234 567 890">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="date" class="block text-sm font-medium text-gray-400 mb-2">Date</label>
                                    <input type="date" id="date" name="date" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors">
                                </div>
                                <div>
                                    <label for="time" class="block text-sm font-medium text-gray-400 mb-2">Time</label>
                                    <input type="time" id="time" name="time" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors">
                                </div>
                            </div>
                            
                            <div>
                                <label for="guests" class="block text-sm font-medium text-gray-400 mb-2">Number of Guests</label>
                                <select id="guests" name="guests" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors">
                                    <option value="1">1 Person</option>
                                    <option value="2" selected>2 People</option>
                                    <option value="3">3 People</option>
                                    <option value="4">4 People</option>
                                    <option value="5">5 People</option>
                                    <option value="6">6+ People</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-3 px-4 rounded-sm transition-colors uppercase tracking-widest text-sm mt-4">
                                Confirm Reservation
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-950 text-white pt-20 pb-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                    <div class="col-span-1 md:col-span-2">
                        <a href="#" class="text-3xl font-serif font-bold text-white tracking-wider block mb-6">RestoranQ<span class="text-amber-600">.</span></a>
                        <p class="text-gray-400 max-w-md leading-relaxed">
                            Experience the finest culinary creations in an atmosphere of elegant sophistication. Perfect for any occasion.
                        </p>
                        <div class="flex space-x-4 mt-8">
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-amber-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-amber-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-amber-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-serif font-bold mb-6">Quick Links</h4>
                        <ul class="space-y-3">
                            <li><a href="#home" class="text-gray-400 hover:text-amber-500 transition-colors">Home</a></li>
                            <li><a href="#about" class="text-gray-400 hover:text-amber-500 transition-colors">About Us</a></li>
                            <li><a href="#menu" class="text-gray-400 hover:text-amber-500 transition-colors">Menu</a></li>
                            <li><a href="#reservation" class="text-gray-400 hover:text-amber-500 transition-colors">Reservations</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-amber-500 transition-colors">Contact</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-serif font-bold mb-6">Opening Hours</h4>
                        <ul class="space-y-3">
                            <li class="flex justify-between text-gray-400">
                                <span>Mon - Thu</span>
                                <span>11:00 AM - 10:00 PM</span>
                            </li>
                            <li class="flex justify-between text-gray-400">
                                <span>Fri - Sat</span>
                                <span>11:00 AM - 11:30 PM</span>
                            </li>
                            <li class="flex justify-between text-gray-400">
                                <span>Sunday</span>
                                <span>10:00 AM - 9:00 PM</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 pt-8 mt-8 text-center text-gray-500 text-sm">
                    <p>&copy; {{ date('Y') }} RestoranQ. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <!-- Scroll listener for navbar transparency -->
        <script>
            window.addEventListener('scroll', function() {
                var navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('bg-white/95', 'shadow-sm');
                    navbar.classList.remove('bg-transparent');
                } else {
                    navbar.classList.remove('bg-white/95', 'shadow-sm');
                    navbar.classList.add('bg-transparent');
                }
            });
        </script>
    </body>
</html>
