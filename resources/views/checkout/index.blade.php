<x-app-layout>

    {{-- VEGAN STYLE --}}
    <style>
        body {
            background: #f1f8f2;
        }

        .header-title {
            color: #306b34;
            font-weight: 700;
        }

        .vegan-card {
            background: #ffffff;
            border: 2px solid #d7f2d4;
            border-radius: 14px;
            box-shadow: 0 5px 14px rgba(0, 0, 0, 0.05);
        }

        h3 {
            color: #2f5f2f;
        }

        hr {
            border-color: #cae8cc;
        }

        .info-box {
            background: #edfbee;
            border-left: 4px solid #6CC551;
        }

        .vegan-btn {
            background-color: #6CC551 !important;
            color: white !important;
            font-size: 1.1rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            width: 100%;
        }

        .vegan-btn:hover {
            background-color: #4fa23e !important;
        }

        .input-label {
            color: #2f4f2f;
        }

        .input-field {
            border-color: #b9e4b8;
        }

        .input-field:focus {
            border-color: #6CC551 !important;
            box-shadow: 0 0 0 2px #c3edc2;
        }

        .order-summary div {
            color: #355e3b;
        }
    </style>


    <x-slot name="header">
        <h2 class="font-semibold text-xl header-title leading-tight">
            {{ __('Checkout') }} 🌱
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="vegan-card overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- LEFT SIDE — SHIPPING INFO --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Shipping Information</h3>

                        @if ($errors->any())
                            <div class="mb-4">
                                <ul class="list-disc list-inside text-sm text-red-600">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                            @csrf

                            {{-- Name --}}
                            <div>
                                <x-input-label class="input-label" for="shipping_name" :value="__('Full Name')" />
                                <x-text-input
                                    id="shipping_name"
                                    class="block mt-1 w-full input-field"
                                    type="text"
                                    name="shipping_name"
                                    :value="old('shipping_name', auth()->user()->name)"
                                    required autofocus
                                />
                            </div>

                            {{-- Address --}}
                            <div class="mt-4">
                                <x-input-label class="input-label" for="shipping_address" :value="__('Street Address')" />
                                <x-text-input
                                    id="shipping_address"
                                    class="block mt-1 w-full input-field"
                                    type="text"
                                    name="shipping_address"
                                    :value="old('shipping_address')"
                                    required
                                />
                            </div>

                            {{-- City --}}
                            <div class="mt-4">
                                <x-input-label class="input-label" for="shipping_city" :value="__('City')" />
                                <x-text-input
                                    id="shipping_city"
                                    class="block mt-1 w-full input-field"
                                    type="text"
                                    name="shipping_city"
                                    :value="old('shipping_city')"
                                    required
                                />
                            </div>

                            {{-- Phone --}}
                            <div class="mt-4">
                                <x-input-label class="input-label" for="shipping_phone" :value="__('Phone Number')" />
                                <x-text-input
                                    id="shipping_phone"
                                    class="block mt-1 w-full input-field"
                                    type="tel"
                                    name="shipping_phone"
                                    :value="old('shipping_phone')"
                                    required
                                />
                            </div>

                        </form>
                    </div>


                    {{-- RIGHT SIDE — ORDER SUMMARY --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Your Order</h3>

                        <div class="space-y-2 order-summary">
                            @foreach (Cart::content() as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->name }} (x{{ $item->qty }})</span>
                                    <span>${{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <hr class="my-4">

                        <div class="flex justify-between font-bold text-lg text-green-900">
                            <span>Total</span>
                            <span>${{ $cartTotal }}</span>
                        </div>

                        <div class="mt-4 p-4 rounded info-box">
                            <p class="text-sm text-green-700">
                                Payment Method: <strong>Cash on Delivery</strong><br>
                                No online payment needed. Pay when your vegan goodies arrive! 🍃
                            </p>
                        </div>

                        <div class="mt-6">
                            <button type="submit" form="checkout-form" class="vegan-btn">
                                Place Order 🌿
                            </button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
