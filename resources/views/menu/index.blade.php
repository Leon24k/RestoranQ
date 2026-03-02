@extends('layouts.app')

@section('title', 'Menu Kami')

@section('content')
<section class="pt-32 pb-24 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="text-center mb-12">
            <span class="text-amber-600 font-medium tracking-widest uppercase text-sm">Daftar Menu</span>
            <h1 class="text-4xl font-serif font-bold text-gray-900 mt-2 mb-4">Menu Kami</h1>
            <div class="w-24 h-1 bg-amber-600 mx-auto"></div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm max-w-xl mx-auto text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- Category Filter --}}
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('menu.index') }}" class="px-5 py-2 rounded-full text-sm font-medium transition-all {{ !request('category') || request('category') === 'all' ? 'bg-amber-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-amber-50 hover:text-amber-600 border border-gray-200' }}">
                Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('menu.index', ['category' => $category->id]) }}" class="px-5 py-2 rounded-full text-sm font-medium transition-all {{ request('category') == $category->id ? 'bg-amber-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-amber-50 hover:text-amber-600 border border-gray-200' }}">
                    {{ $category->name }} ({{ $category->menus_count }})
                </a>
            @endforeach
        </div>

        {{-- Cart Badge --}}
        @php $cartCount = count(session('cart', [])); @endphp
        @if($cartCount > 0)
            <div class="fixed bottom-6 right-6 z-50">
                <a href="{{ route('cart.index') }}" class="flex items-center gap-3 bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-full shadow-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                    <span class="font-medium">Keranjang</span>
                    <span class="bg-white text-amber-600 font-bold text-xs w-6 h-6 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                </a>
            </div>
        @endif

        {{-- Menu Grid --}}
        @if($menus->isEmpty())
            <div class="text-center py-16">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <p class="text-gray-500">Belum ada menu dalam kategori ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($menus as $menu)
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow border border-gray-100 group">
                        <div class="overflow-hidden h-56">
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-medium text-amber-600 uppercase tracking-wider">{{ $menu->category->name ?? '' }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $menu->name }}</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $menu->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xl font-bold text-amber-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                <form action="{{ route('cart.add', $menu) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-gray-900 hover:bg-amber-600 text-white p-2.5 rounded-lg transition-colors" title="Tambah ke Keranjang">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
