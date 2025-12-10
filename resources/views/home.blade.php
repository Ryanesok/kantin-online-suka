<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Online Universitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-md p-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-orange-600">🍔 Kantin Online</a>
            <div>
                @auth
                    @php
                        $user = Auth::user();
                        // Redirect based on role
                        if (in_array($user->role, ['admin', 'canteen', 'courier'])) {
                            $dashboardUrl = url('/admin');
                            $dashboardLabel = 'Admin Panel';
                        } else {
                            $dashboardUrl = url('/dashboard');
                            $dashboardLabel = 'Dashboard Saya';
                        }
                    @endphp
                    <a href="{{ $dashboardUrl }}" class="text-gray-700 font-medium hover:text-orange-600 mr-4">{{ $dashboardLabel }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 font-medium hover:text-orange-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 font-medium hover:text-orange-600 mr-4">Login</a>
                    <a href="{{ route('register') }}" class="bg-orange-500 text-white px-4 py-2 rounded-full hover:bg-orange-600">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
    @if(session('success'))
        <div class="bg-green-500 text-white text-center py-3 font-bold animate-pulse sticky top-16 z-40 shadow-lg">
            ✅ {{ session('success') }}
            <a href="{{ route('cart.index') }}" class="underline ml-2 hover:text-green-200">Lihat Keranjang</a>
        </div>
    @endif

    <div class="bg-orange-500 text-white py-12 text-center">
        <h1 class="text-4xl font-bold mb-2">Lapar? Pesan Sekarang!</h1>
        <p class="text-lg">Makanan kantin favoritmu, langsung diantar ke kelas.</p>
    </div>

    <div class="container mx-auto p-6">
        @foreach($canteens as $canteen)
            <div class="mb-10">
                <div class="flex items-center mb-4 border-b pb-2 border-gray-300">
                    <h2 class="text-2xl font-bold text-gray-800 mr-3">{{ $canteen->name }}</h2>
                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Buka</span>
                    <span class="ml-auto text-gray-500 text-sm">📍 {{ $canteen->location }}</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($canteen->menus as $menu)
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                            <div class="h-40 bg-gray-200 w-full overflow-hidden">
                                @if($menu->image_path)
                                    <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-400">
                                        No Image
                                    </div>
                                @endif
                            </div>
                            
                            <div class="p-4">
                                <h3 class="font-bold text-lg mb-1">{{ $menu->name }}</h3>
                                <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ $menu->description }}</p>
                                <div class="flex justify-between items-center mt-3">
                                    <span class="text-orange-600 font-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    
                                    <a href="{{ route('cart.add', $menu->id) }}" 
                                    class="bg-orange-500 text-white text-sm px-4 py-2 rounded-lg hover:bg-orange-600 transition shadow-md">
                                        + Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-4 text-center text-gray-400 py-4">
                            Belum ada menu tersedia di kantin ini.
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach

        @if($canteens->isEmpty())
            <div class="text-center py-20">
                <h3 class="text-xl text-gray-500">Belum ada kantin yang buka saat ini.</h3>
            </div>
        @endif
    </div>

</body>
</html>