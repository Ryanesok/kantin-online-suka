<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 text-orange-600">🔥 Pesanan Berjalan</h3>

                    @if($activeOrders->count() > 0)
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach($activeOrders as $order)
                                <div class="border rounded-lg p-4 bg-orange-50 border-orange-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="font-bold text-lg">{{ $order->canteen->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                        </div>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                            {{ $order->status == 'delivery' ? 'bg-blue-100 text-blue-800' : 
                                               ($order->status == 'cooking' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-200 text-gray-600') }}">
                                            @if($order->status == 'pending') Menunggu @endif
                                            @if($order->status == 'cooking') Sedang Dimasak @endif
                                            @if($order->status == 'delivery') Diantar Kurir @endif
                                        </span>
                                    </div>
                                    
                                    <div class="text-sm text-gray-700 mt-2">
                                        <p>Total: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
                                        <p>Lokasi Antar: {{ $order->delivery_location }}</p>
                                        @if($order->courier)
                                            <p class="mt-1 text-blue-600">🛵 Kurir: {{ $order->courier->name }}</p>
                                        @elseif($order->status != 'pending')
                                            <p class="mt-1 text-gray-500">🛵 Mencari kurir...</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500">
                            <p>Tidak ada pesanan aktif saat ini.</p>
                            <a href="{{ route('home') }}" class="text-orange-600 hover:underline mt-2 inline-block">
                                + Pesan Makanan Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">📜 Riwayat Pesanan Terakhir</h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3">Kantin</th>
                                    <th class="px-6 py-3">Total</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($historyOrders as $order)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4">{{ $order->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $order->canteen->name }}</td>
                                        <td class="px-6 py-4">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Selesai</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center">Belum ada riwayat pesanan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>