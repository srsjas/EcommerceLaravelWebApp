<x-app-layout>
    <style>
        /* Page background */
        body {
            background: linear-gradient(
                rgba(232, 245, 233, 0.7),
                rgba(232, 245, 233, 0.7)
            ),
            url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
        }

        /* Header text */
        .vegan-header {
            color: #2e5e34;
        }

        /* Container background */
        .vegan-box {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #d5f5dd;
            border-radius: 12px;
        }

        /* Table header */
        table thead {
            background-color: #e6f6e8;
        }

        table thead th {
            color: #2e5e34;
            font-weight: 600;
        }

        /* Table rows */
        table tbody tr:hover {
            background-color: #f1fdf4;
        }

        /* Text color adjustments */
        .veg-link {
            color: #3A7D44;
        }

        .veg-link:hover {
            color: #2c6635;
        }

        /* Buttons */
        .vegan-btn {
            background-color: #6CC551 !important;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            color: white !important;
            transition: 0.2s ease-in-out;
        }

        .vegan-btn:hover {
            background-color: #4ea43b !important;
        }

        /* Delete button */
        .delete-btn {
            color: #c0392b;
            font-weight: 500;
        }

        .delete-btn:hover {
            color: #922b21;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl vegan-header leading-tight">
            🌱 {{ __('Vegan Product Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="vegan-box overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-end mb-4">
                        <a href="{{ route('products.create') }}">
                            <button class="vegan-btn">
                                ➕ Add New Product
                            </button>
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-green-200 rounded-lg overflow-hidden">
                            <thead>
                                <tr>
                                    <th class="py-3 px-4 border-b text-left">Name</th>
                                    <th class="py-3 px-4 border-b text-left">Price</th>
                                    <th class="py-3 px-4 border-b text-left">Stock</th>
                                    <th class="py-3 px-4 border-b text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="py-3 px-4 border-b">{{ $product->name }}</td>
                                        <td class="py-3 px-4 border-b">${{ number_format($product->price, 2) }}</td>
                                        <td class="py-3 px-4 border-b">{{ $product->stock }}</td>
                                        <td class="py-3 px-4 border-b">

                                            <a href="{{ route('products.edit', $product->id) }}" class="veg-link mr-3">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">
                                                    Delete
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-4 border-b text-center text-green-700">
                                            No products found 🌿
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
