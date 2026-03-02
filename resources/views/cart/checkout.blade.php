@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<section class="pt-32 pb-24 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-serif font-bold text-gray-900 mb-2">Checkout</h1>
            <div class="w-16 h-1 bg-amber-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            {{-- Order Summary --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="font-bold text-gray-900">Ringkasan Pesanan</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($cart as $id => $item)
                            <div class="px-6 py-4 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-cover rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $item['name'] }}</p>
                                        <p class="text-xs text-gray-400">{{ $item['quantity'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <p class="font-bold text-gray-900">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-xl font-bold text-amber-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Checkout Form --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="font-bold text-gray-900">Informasi Pesanan</h2>
                    </div>
                    <form action="{{ route('order.store') }}" method="POST" class="p-6 space-y-5">
                        @csrf

                        <div>
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Anda <span class="text-red-500">*</span></label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                placeholder="Nama lengkap">
                            @error('customer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="table_id" class="block text-sm font-medium text-gray-700 mb-2">Nomor Meja <span class="text-red-500">*</span></label>
                            <select id="table_id" name="table_id" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                                <option value="">Pilih Meja</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                        Meja {{ $table->table_number }} ({{ $table->capacity }} orang)
                                    </option>
                                @endforeach
                            </select>
                            @error('table_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-3 rounded-lg transition-colors uppercase tracking-wider text-sm mt-4">
                            Buat Pesanan
                        </button>

                        <a href="{{ route('cart.index') }}" class="block text-center text-gray-500 hover:text-amber-600 text-sm transition-colors mt-2">
                            &larr; Kembali ke Keranjang
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
