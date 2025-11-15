<x-app-layout>

    <style>
        /* Background */
        body {
            background: linear-gradient(
                rgba(234, 247, 236, 0.85),
                rgba(234, 247, 236, 0.85)
            ),
            url('https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
        }

        /* Header title */
        .vegan-header {
            color: #2f6a37;
            font-weight: 700;
        }

        /* Form container */
        .vegan-card {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #d6f5df;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            transition: 0.3s ease;
        }

        .vegan-card:hover {
            border-color: #6CC551;
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        }

        /* Labels */
        label {
            color: #2e5e34 !important;
            font-weight: 600;
        }

        /* Inputs */
        input, textarea {
            border: 1px solid #c9ebd1 !important;
        }

        input:focus, textarea:focus {
            border-color: #6CC551 !important;
            box-shadow: 0 0 0 2px #b8efc4 !important;
        }

        /* Buttons */
        .vegan-btn {
            background-color: #6CC551 !important;
            color: white !important;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            transition: 0.2s ease-in-out;
        }

        .vegan-btn:hover {
            background-color: #4fa83b !important;
        }

        .cancel-link {
            color: #2e5e34;
            font-weight: 500;
        }

        .cancel-link:hover {
            color: #1f4725;
        }
    </style>

    <x-slot name="header">
        <h2 class="vegan-header text-xl leading-tight">
            🌱 {{ __('Add New Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="vegan-card overflow-hidden sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Errors --}}
                    @if ($errors->any())
                        <div class="mb-4">
                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf

                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block mt-1 w-full"
                                type="text" name="name" :value="old('name')" required autofocus />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description"
                                class="block mt-1 w-full rounded-md shadow-sm">{{ old('description') }}</textarea>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="price" :value="__('Price')" />
                            <x-text-input id="price" class="block mt-1 w-full"
                                type="number" step="0.01" name="price" required :value="old('price')" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="stock" :value="__('Stock')" />
                            <x-text-input id="stock" class="block mt-1 w-full"
                                type="number" name="stock" required :value="old('stock')" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('products.index') }}" class="cancel-link mr-4">
                                {{ __('Cancel') }}
                            </a>

                            <button class="vegan-btn">
                                🌿 {{ __('Save Product') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
