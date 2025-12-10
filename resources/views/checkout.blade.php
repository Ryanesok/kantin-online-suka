<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            💸 Checkout & Pembayaran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <div class="md:col-span-2 space-y-6">
                        <div class="bg-white p-6 shadow-sm rounded-lg">
                            <h3 class="text-lg font-bold mb-4 flex items-center">
                                📍 Informasi Pengiriman
                            </h3>
                            
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Penerima</label>
                                <input type="text" value="{{ Auth::user()->name }}" disabled 
                                       class="w-full bg-gray-100 border border-gray-300 rounded px-3 py-2">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Lokasi Antar (Gedung/Kelas)</label>
                                <input type="text" name="delivery_location" required placeholder="Contoh: Gedung A, Ruang 204"
                                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <p class="text-xs text-gray-500 mt-1">*Pastikan lokasi jelas agar kurir mudah menemukan Anda.</p>
                            </div>
                        </div>

                        <div class="bg-white p-6 shadow-sm rounded-lg">
                            <h3 class="text-lg font-bold mb-4">💳 Metode Pembayaran</h3>
                            <div class="flex items-center p-4 border border-orange-500 bg-orange-50 rounded-lg cursor-pointer">
                                <input type="radio" name="payment_method" checked class="text-orange-600 focus:ring-orange-500">
                                <span class="ml-2 font-bold text-gray-700">Tunai (Cash on Delivery)</span>
                            </div>
                            <p class="text-sm text-gray-500 mt-2 ml-1">Bayar langsung ke kurir saat makanan sampai.</p>
                        </div>
                    </div>

                    <div class="md:col-span-1">
                        <div class="bg-white p-6 shadow-sm rounded-lg sticky top-20">
                            <h3 class="text-lg font-bold mb-4 border-b pb-2">Ringkasan Pesanan</h3>
                            
                            <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                                @foreach($cart as $details)
                                    <div class="flex justify-between text-sm">
                                        <div>
                                            <span class="font-bold">{{ $details['quantity'] }}x</span> {{ $details['name'] }}
                                            <div class="text-xs text-gray-500">{{ $details['canteen_name'] }}</div>
                                        </div>
                                        <div class="text-gray-700">
                                            Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-4">
                                <div class="flex justify-between items-center font-bold text-xl text-orange-600">
                                    <span>Total</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="border-t pt-4">
                                <div class="flex justify-between items-center font-bold text-xl text-orange-600">
                                    <span>Total</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="mt-6 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    🔒 Konfirmasi Password Akun
                                </label>
                                <input type="password" name="password" required 
                                       placeholder="Masukkan password Anda..."
                                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 mb-1">
                                
                                @error('password')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-400">Verifikasi keamanan sebelum checkout.</p>
                            </div>

                            <button type="submit" class="w-full mt-6 bg-gray-800 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-900 focus:ring-4 focus:ring-gray-300 transition transform hover:-translate-y-1 text-lg">
                                ✅ Konfirmasi & Pesan
                            </button>
                            
                            <a href="{{ route('cart.index') }}" class="block text-center text-sm text-gray-500 mt-4 hover:underline">
                                Kembali ke Keranjang
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>