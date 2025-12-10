<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🛒 Keranjang Belanja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('cart') && count(session('cart')) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-3">Menu</th>
                                    <th class="px-6 py-3">Kantin</th>
                                    <th class="px-6 py-3 text-center">Jumlah</th>
                                    <th class="px-6 py-3 text-right">Harga Satuan</th>
                                    <th class="px-6 py-3 text-right">Subtotal</th>
                                    <th class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach(session('cart') as $id => $details)
                                    <tr class="bg-white hover:bg-gray-50 transition">
                                        
                                        <td class="px-6 py-4 flex items-center whitespace-nowrap">
                                            @if(isset($details['image']) && $details['image'])
                                                <img src="{{ asset('storage/' . $details['image']) }}" class="w-12 h-12 rounded object-cover mr-3 shadow-sm">
                                            @else
                                                <div class="w-12 h-12 bg-gray-200 rounded mr-3 flex items-center justify-center text-xs text-gray-400">No IMG</div>
                                            @endif
                                            <span class="font-bold text-gray-900 text-base">{{ $details['name'] }}</span>
                                        </td>

                                        <td class="px-6 py-4 text-gray-700">
                                            {{ $details['canteen_name'] ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('cart.update') }}" method="POST" class="flex items-center justify-center">
                                                @csrf
                                                @method('patch')
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                
                                                <div class="flex items-center border border-gray-300 rounded-md overflow-hidden">
                                                    <button type="button" onclick="changeQty(this, -1)" 
                                                            class="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold transition">
                                                        -
                                                    </button>
                                                    
                                                    <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" readonly
                                                           class="w-12 text-center border-none p-0 text-sm font-semibold text-gray-700 focus:ring-0">
                                                    
                                                    <button type="button" onclick="changeQty(this, 1)" 
                                                            class="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold transition">
                                                        +
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            Rp {{ number_format($details['price'], 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4 text-right font-bold text-gray-900 whitespace-nowrap">
                                            Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('cart.remove') }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs uppercase tracking-wider hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            
                            <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                                <tr class="font-bold text-gray-900 text-lg">
                                    <td colspan="4" class="px-6 py-4 text-right uppercase tracking-wide text-gray-600 text-sm">Total Bayar:</td>
                                    <td class="px-6 py-4 text-right text-orange-600 text-xl">
                                        Rp {{ number_format($total ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="flex flex-col sm:flex-row justify-between items-center mt-8 gap-4">
                            <a href="{{ route('home') }}" class="text-gray-600 hover:text-orange-600 hover:underline flex items-center font-medium transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Lanjut Belanja
                            </a>
                            
                            <a href="{{ route('checkout.create') }}" class="bg-orange-500 text-white px-8 py-3 rounded-lg font-bold shadow-lg hover:bg-orange-600 hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center">
                                Checkout & Bayar
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>

                @else
                    <div class="text-center py-16">
                        <div class="text-6xl mb-4">🛒</div>
                        <h3 class="text-xl font-bold text-gray-700 mb-2">Keranjang Belanja Kosong</h3>
                        <p class="text-gray-500 mb-6">Sepertinya Anda belum memesan makanan apa pun.</p>
                        <a href="{{ route('home') }}" class="inline-flex items-center bg-orange-500 text-white px-6 py-3 rounded-full hover:bg-orange-600 transition shadow">
                            Mulai Pesan Makanan
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        function changeQty(btn, change) {
            // Cari input terdekat dari tombol yang diklik
            let input = btn.parentElement.querySelector('input[name="quantity"]');
            let currentValue = parseInt(input.value);
            let newValue = currentValue + change;

            // Jangan biarkan kurang dari 1
            if (newValue < 1) return;

            // Update nilai input
            input.value = newValue;

            // Otomatis kirim form (submit) agar tersimpan ke session
            // Kita cari form pembungkusnya
            btn.closest('form').submit();
        }
    </script>
</x-app-layout>