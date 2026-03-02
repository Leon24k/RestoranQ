<nav class="fixed w-full z-50 transition-all duration-300 bg-white/90 backdrop-blur-md shadow-sm" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-serif font-bold text-gray-900 tracking-wider">RestoranQ<span class="text-amber-600">.</span></a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}#home" class="text-gray-600 hover:text-amber-600 transition-colors">Beranda</a>
                <a href="{{ route('home') }}#menu" class="text-gray-600 hover:text-amber-600 transition-colors">Menu</a>
                <a href="{{ route('home') }}#about" class="text-gray-600 hover:text-amber-600 transition-colors">Tentang Kami</a>
                <a href="{{ route('home') }}#reservation" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-sm transition-colors text-sm font-medium tracking-wide">Reservasi</a>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Dasbor</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm flex items-center text-gray-600 hover:text-gray-900">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            Masuk
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
