@extends('admin.layouts.app')

@section('title', 'Detail Reservasi #' . $reservation->id)

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('admin.reservations') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-amber-600 transition-colors mb-6">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar
        </a>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Reservasi #{{ $reservation->id }}</h2>
                @if($reservation->status === 'pending')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Menunggu</span>
                @elseif($reservation->status === 'confirmed')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Dikonfirmasi</span>
                @elseif($reservation->status === 'cancelled')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Dibatalkan</span>
                @endif
            </div>

            {{-- Detail --}}
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Lengkap</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $reservation->name }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nomor Telepon</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $reservation->phone }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</label>
                        <p class="text-gray-900 font-medium mt-1">{{ \Carbon\Carbon::parse($reservation->date)->format('l, d F Y') }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Waktu</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $reservation->time }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jumlah Tamu</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $reservation->party_size }} orang</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Dibuat Pada</label>
                        <p class="text-gray-900 font-medium mt-1">{{ $reservation->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            {{-- Update Status --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-700 mb-3">Ubah Status</h3>
                <form action="{{ route('admin.reservations.update', $reservation) }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="confirmed" {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                        Simpan
                    </button>
                </form>
            </div>

            {{-- Delete --}}
            <div class="px-6 py-4 border-t border-gray-100">
                <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus reservasi ini? Tindakan ini tidak bisa dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus Reservasi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
