@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<section class="pt-32 pb-24 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-serif font-bold text-gray-900 mb-2">Keranjang Anda</h1>
            <div class="w-16 h-1 bg-amber-600 mx-auto"></div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(empty($cart))
            <div class="bg-white rounded-xl p-12 text-center shadow-sm border border-gray-100">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                <p class="text-gray-500 mb-4">Keranjang Anda masih kosong.</p>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center text-amber-600 hover:text-amber-700 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Lihat Menu
                </a>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                {{-- Cart Items --}}
                <div class="divide-y divide-gray-100">
                    @foreach($cart as $id => $item)
                        <div class="p-6 flex items-center gap-5">
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900">{{ $item['name'] }}</h3>
                                <p class="text-amber-600 font-medium text-sm mt-0.5">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors text-lg font-bold">−</button>
                                    <span class="w-8 text-center font-bold text-gray-900">{{ $item['quantity'] }}</span>
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors text-lg font-bold">+</button>
                                </form>
                            </div>
                            <p class="font-bold text-gray-900 w-32 text-right">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition-colors p-1" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- Total & Actions --}}
                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-amber-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('menu.index') }}" class="text-gray-500 hover:text-amber-600 text-sm font-medium transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            Tambah menu lain
                        </a>
                        <a href="{{ route('checkout') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-medium px-8 py-3 rounded-lg transition-colors uppercase tracking-wider text-sm">
                            Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
