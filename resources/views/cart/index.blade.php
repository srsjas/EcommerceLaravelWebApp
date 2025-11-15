<x-guest-layout>

    <style>
        /* Background */
        body {
            background: linear-gradient(
                rgba(234, 247, 236, 0.85),
                rgba(234, 247, 236, 0.85)
            ),
            url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
        }

        /* Heading */
        h1 {
            color: #2e5e34;
            font-weight: 700;
        }

        /* Table container */
        .vegan-card {
            background: rgba(255, 255, 255, 0.96);
            border: 2px solid #d4f5dc;
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        /* Table */
        table {
            border-color: #d7ebd3 !important;
        }

        thead {
            background: #e7f6e8 !important;
        }

        thead th {
            color: #2f6a37;
            font-weight: 600;
        }

        tbody tr:hover {
            background: #f5fdf6;
        }

        /* Buttons */
        .vegan-btn {
            background-color: #6CC551 !important;
            color: white !important;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            transition: 0.2s;
        }

        .vegan-btn:hover {
            background-color: #4da23b !important;
        }

        /* Remove button */
        .remove-btn {
            color: #c0392b;
        }

        .remove-btn:hover {
            color: #99261e;
        }

        /* Clear cart link */
        .clear-btn {
            color: #2e5e34;
            font-weight: 500;
        }
        .clear-btn:hover {
            color: #b82a2a;
        }

        /* Empty state */
        .empty-text {
            color: #456c49;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .shop-link {
            color: #3A7D44;
            font-weight: 600;
        }
        .shop-link:hover {
            color: #2a5b32;
        }
    </style>


    <div class="container mx-auto px-4 py-8">

        <h1 class="text-3xl font-bold mb-6">🌿 Your Shopping Cart</h1>

        {{-- Success/Error Alerts --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg">
                {{ session('error') }}
            </div>
        @endif


        @if (Cart::count() > 0)

            <div class="vegan-card">
                <table class="min-w-full border">
                    <thead>
                        <tr>
                            <th class="py-3 px-4 text-left">Product</th>
                            <th class="py-3 px-4 text-left">Price</th>
                            <th class="py-3 px-4 text-left">Quantity</th>
                            <th class="py-3 px-4 text-left">Subtotal</th>
                            <th class="py-3 px-4 text-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach (Cart::content() as $item)
                            <tr class="border-b">
                                <td class="py-3 px-4">{{ $item->name }}</td>
                                <td class="py-3 px-4">${{ number_format($item->price, 2) }}</td>
                                <td class="py-3 px-4">{{ $item->qty }}</td>
                                <td class="py-3 px-4">${{ number_format($item->subtotal, 2) }}</td>

                                <td class="py-3 px-4">

                                    <form action="{{ route('cart.destroy', $item->rowId) }}"
                                          method="POST"
                                          onsubmit="return confirm('Remove this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="remove-btn hover:text-red-800">
                                            Remove
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach

                        <tr class="font-bold bg-green-50 border-t">
                            <td colspan="3" class="py-3 px-4 text-right">Total</td>
                            <td class="py-3 px-4">${{ Cart::total() }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Checkout + Clear Cart --}}
            <div class="flex justify-between items-center mt-6">

                <a href="{{ route('checkout.index') }}">
                    <button class="vegan-btn">
                        Proceed to Checkout
                    </button>
                </a>

                <form action="{{ route('cart.clear') }}" method="POST"
                      onsubmit="return confirm('Clear the entire cart?');">
                    @csrf
                    @method('DELETE')

                    <button class="clear-btn hover:text-red-600 text-sm">
                        Clear Cart
                    </button>
                </form>

            </div>

        @else

            {{-- Empty Cart Message --}}
            <p class="text-center empty-text mt-10">Your cart is empty 🌱</p>

            <div class="text-center mt-4">
                <a href="{{ route('shop.index') }}" class="shop-link text-lg">
                    Continue Shopping
                </a>
            </div>

        @endif

    </div>

</x-guest-layout>
