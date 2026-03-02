<section id="reservation" class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 rounded-sm overflow-hidden shadow-2xl flex flex-col md:flex-row">
            <div class="md:w-1/2 bg-amber-600 p-12 text-white flex flex-col justify-center">
                <span class="font-medium tracking-widest uppercase text-sm text-amber-100 opacity-90">Pesan Meja</span>
                <h2 class="text-4xl font-serif font-bold mt-2 mb-6">Reservasi Sekarang</h2>
                <p class="mb-8 text-amber-50">Bergabunglah bersama kami untuk hidangan yang tak terlupakan. Kami merekomendasikan pemesanan terlebih dahulu, terutama untuk jadwal akhir pekan.</p>
                
                <div class="space-y-4">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>+62 (812) 1234-5678</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        <span>info@restoranq.id</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Jl. Kuliner Senopati No. 1, Jakarta</span>
                    </div>
                </div>
            </div>
            
            <div class="md:w-1/2 p-12">
                @if(session('success'))
                    <div class="bg-green-600/20 border border-green-500 text-green-400 px-4 py-3 rounded-sm mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-600/20 border border-red-500 text-red-400 px-4 py-3 rounded-sm mb-6">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reservation.store') }}" method="POST" class="space-y-6">

                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors" placeholder="Jason William">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-400 mb-2">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors" placeholder="0812 3456 7890">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="date" class="block text-sm font-medium text-gray-400 mb-2">Tanggal</label>
                            <input type="date" id="date" name="date" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors">
                        </div>
                        <div>
                            <label for="time" class="block text-sm font-medium text-gray-400 mb-2">Waktu</label>
                            <input type="time" id="time" name="time" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors">
                        </div>
                    </div>
                    
                    <div>
                        <label for="guests" class="block text-sm font-medium text-gray-400 mb-2">Jumlah Tamu</label>
                        <select id="guests" name="guests" class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors">
                            <option value="1">1 Orang</option>
                            <option value="2" selected>2 Orang</option>
                            <option value="3">3 Orang</option>
                            <option value="4">4 Orang</option>
                            <option value="5">5 Orang</option>
                            <option value="6">6+ Orang</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-3 px-4 rounded-sm transition-colors uppercase tracking-widest text-sm mt-4">
                        Konfirmasi Reservasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
