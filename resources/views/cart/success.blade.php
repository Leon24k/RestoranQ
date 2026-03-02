@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<section class="pt-32 pb-24 bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden text-center">
            {{-- Success Icon --}}
            <div class="p-8 pb-4">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h1 class="text-2xl font-serif font-bold text-gray-900 mb-2">Pesanan Berhasil!</h1>
                <p class="text-gray-500">Terima kasih, pesanan Anda sedang disiapkan.</p>
            </div>

            {{-- Order Info --}}
            <div class="px-8 pb-6">
                <div class="bg-gray-50 rounded-lg p-5 text-left space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">No. Pesanan</span>
                        <span class="font-bold text-gray-900">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Nama</span>
                        <span class="font-medium text-gray-900">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Meja</span>
                        <span class="font-medium text-gray-900">Meja {{ $order->table->table_number }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Menunggu</span>
                    </div>
                </div>
            </div>

            {{-- Order Items --}}
            <div class="px-8 pb-4">
                <h3 class="font-bold text-gray-900 text-left mb-3">Detail Pesanan</h3>
                <div class="divide-y divide-gray-100 text-left">
                    @foreach($order->items as $item)
                        <div class="py-3 flex justify-between items-center text-sm">
                            <div>
                                <span class="font-medium text-gray-900">{{ $item->menu->name }}</span>
                                <span class="text-gray-400 ml-1">x{{ $item->quantity }}</span>
                            </div>
                            <span class="font-medium text-gray-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 mt-3 border-t border-gray-200 flex justify-between">
                    <span class="font-bold text-gray-900">Total</span>
                    <span class="font-bold text-amber-600 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="p-8 pt-4">
                <a href="{{ route('menu.index') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white font-medium px-8 py-3 rounded-lg transition-colors text-sm uppercase tracking-wider">
                    Pesan Lagi
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
