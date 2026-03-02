@extends('admin.layouts.app')

@section('title', 'Detail Pesanan #' . str_pad($order->id, 4, '0', STR_PAD_LEFT))

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('admin.orders') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-amber-600 transition-colors mb-6">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar Pesanan
        </a>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Pesanan #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h2>
                @if($order->status === 'pending')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Menunggu</span>
                @elseif($order->status === 'preparing')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Diproses</span>
                @elseif($order->status === 'served')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Disajikan</span>
                @elseif($order->status === 'paid')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Dibayar</span>
                @endif
            </div>

            {{-- Info --}}
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pelanggan</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Meja</label>
                        <p class="text-gray-900 font-medium mt-1">Meja {{ $order->table->table_number ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Waktu Pesan</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total</label>
                        <p class="text-amber-600 font-bold mt-1 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- Items --}}
                <h3 class="font-bold text-gray-900 mb-3">Item Pesanan</h3>
                <div class="bg-gray-50 rounded-lg overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left border-b border-gray-200">
                                <th class="px-4 py-3 font-semibold text-gray-600">Menu</th>
                                <th class="px-4 py-3 font-semibold text-gray-600 text-center">Qty</th>
                                <th class="px-4 py-3 font-semibold text-gray-600 text-right">Harga</th>
                                <th class="px-4 py-3 font-semibold text-gray-600 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->menu->name ?? 'Menu dihapus' }}</td>
                                    <td class="px-4 py-3 text-gray-600 text-center">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-gray-600 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900 text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-gray-300">
                                <td colspan="3" class="px-4 py-3 font-bold text-gray-900 text-right">Total</td>
                                <td class="px-4 py-3 font-bold text-amber-600 text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Update Status --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-700 mb-3">Ubah Status Pesanan</h3>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Diproses</option>
                        <option value="served" {{ $order->status === 'served' ? 'selected' : '' }}>Disajikan</option>
                        <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Dibayar</option>
                    </select>
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
