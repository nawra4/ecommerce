<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - Lumea</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    {{-- Navbar --}}
    <nav class="flex justify-between items-center px-8 py-4 bg-white shadow-md sticky top-0 z-50">
        <div class="text-2xl font-extrabold text-red-700">Lumea</div>
        <ul class="flex gap-8 font-medium">
            <li><a href="{{ route('landing') }}" class="hover:text-red-700 transition">Home</a></li>
            <li><a href="{{ route('products') }}" class="text-red-700 font-bold border-b-2 border-red-700">Products</a></li>
            <li><a href="#" class="hover:text-red-700 transition">About</a></li>
            <li><a href="#" class="hover:text-red-700 transition">Contact</a></li>
        </ul>
        <a href="#products" class="bg-red-700 hover:bg-red-800 transition text-white px-5 py-2 rounded-full shadow-md">
            Shop Now
        </a>
    </nav>

    {{-- Hero Section --}}
<section class="relative h-[400px] bg-cover bg-center"
    style="background-image: url('https://images.unsplash.com/photo-1523275335684-37898b6baf30');">
    <div class="absolute inset-0 bg-red-900 bg-opacity-60 flex flex-col justify-center items-center text-white">
        <h1 class="text-5xl font-extrabold mb-4">Our Products</h1>
        <p class="text-lg">Discover premium items crafted with passion & style</p>
    </div>
</section>

    {{-- Breadcrumb --}}
    <div class="max-w-6xl mx-auto px-6 py-6 text-sm text-gray-600">
        <a href="{{ route('landing') }}" class="hover:underline">Home</a> /
        <span class="text-red-700 font-semibold">Products</span>
    </div>

    {{-- Search Bar --}}
    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-5 flex items-center justify-between mb-12">
        <form method="GET" action="{{ route('products') }}" class="flex w-full gap-3">
            <input type="text" name="search" placeholder="🔍 Search products..."
                value="{{ request('search') }}"
                class="flex-1 px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 shadow-sm">
            <button type="submit" class="bg-red-700 hover:bg-red-800 transition text-white px-6 py-2 rounded-xl shadow">
                Search
            </button>
        </form>
    </div>

    {{-- Products Grid --}}
<div class="max-w-7xl mx-auto px-6 my-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
        @foreach($products as $product)
            <div class="bg-white rounded-2xl shadow-md overflow-hidden group hover:shadow-xl transition">
                <div class="relative overflow-hidden">
                    <img src="{{ $product['images'][0] ?? 'https://via.placeholder.com/300' }}"
                         alt="{{ $product['title'] }}"
                         class="w-full h-60 object-cover group-hover:scale-110 transition duration-300">
                    <span class="absolute top-3 left-3 bg-red-600 text-white text-xs px-3 py-1 rounded-full">
                        ${{ $product['price'] }}
                    </span>
                </div>
                <div class="p-5 flex flex-col h-full">
                    <h2 class="font-semibold text-lg mb-2 truncate">{{ $product['title'] }}</h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $product['description'] ?? '' }}</p>
                    <a href="#"
                       class="mt-auto inline-block text-center bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-lg shadow transition">
                        Add to Cart
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-red-700 text-white text-center py-8 mt-16">
        <p class="text-xl font-semibold">Lumea</p>
        <p class="text-sm mt-2 opacity-80">© {{ date('Y') }} Lumea. All rights reserved.</p>
    </footer>

</body>
</html>
