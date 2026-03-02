<nav class="fixed w-full z-50 transition-all duration-300 bg-white/90 backdrop-blur-md shadow-sm" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-serif font-bold text-gray-900 tracking-wider">RestoranQ<span class="text-amber-600">.</span></a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-amber-600 transition-colors">Beranda</a>
                <a href="{{ route('menu.index') }}" class="text-gray-600 hover:text-amber-600 transition-colors">Menu</a>
                <a href="{{ route('home') }}#about" class="text-gray-600 hover:text-amber-600 transition-colors">Tentang Kami</a>
                <a href="{{ route('home') }}#reservation" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-sm transition-colors text-sm font-medium tracking-wide">Reservasi</a>

                {{-- Cart --}}
                @php $cartCount = count(session('cart', [])); @endphp
                <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-amber-600 transition-colors" title="Keranjang">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-2 bg-amber-600 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</nav>
