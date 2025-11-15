<x-guest-layout>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #e9f6ea;
        color: #2b5f2e;
    }
    .product-card {
        background: #ffffff;
        border: 2px solid #c8e6c9;
        border-radius: 12px;
        transition: .2s;
    }
    .product-card:hover {
        border-color: #8bc34a;
        transform: translateY(-4px);
    }
    .btn-green {
        background: #66bb6a;
    }
    .btn-green:hover {
        background: #5aa75d;
    }
</style>

<div class="container mx-auto px-5 py-12">
    <h1 class="text-4xl font-bold text-center mb-10 text-green-700">
        🌱 Fresh Vegan Shop
    </h1>

    <!-- PRODUCT GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($products as $product)
        <div class="product-card shadow-md">
            <!-- PRODUCT IMAGE -->
            <div class="w-full h-48 bg-green-50 flex items-center justify-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="h-full w-full object-cover">
                @else
                    <span class="text-gray-500 text-sm">No Image</span>
                @endif
            </div>

            <div class="p-4">
                <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                <p class="text-sm opacity-70">{{ $product->category->name ?? 'Uncategorized' }}</p>
                <p class="font-bold text-green-700 text-xl">${{ number_format($product->price, 2) }}</p>
                <p class="text-sm text-gray-500">Stock: {{ $product->stock }}</p>

                <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button class="w-full btn-green text-white font-medium py-2 rounded-md">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
        @empty
            <p class="col-span-full text-center text-gray-500">No products available.</p>
        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>

</x-guest-layout>
