<section id="menu" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-600 font-medium tracking-widest uppercase text-sm">Hidangan Pilihan</span>
            <h2 class="text-4xl font-serif font-bold text-gray-900 mt-2 mb-4">Menu Spesial Kami</h2>
            <div class="w-24 h-1 bg-amber-600 mx-auto"></div>
        </div>

        @if($menus->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($menus as $menu)
                    <div class="group cursor-pointer">
                        <div class="overflow-hidden relative mb-4">
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-serif font-bold text-gray-900 group-hover:text-amber-600 transition-colors">{{ $menu->name }}</h3>
                                <p class="text-gray-500 text-sm mt-1">{{ $menu->description }}</p>
                            </div>
                            <span class="text-amber-600 font-bold whitespace-nowrap ml-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500">Menu segera hadir, nantikan!</p>
            </div>
        @endif
    </div>
</section>
