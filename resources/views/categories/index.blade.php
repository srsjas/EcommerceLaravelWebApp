<x-app-layout>

    <style>
        /* Page Background */
        body {
            background: linear-gradient(
                rgba(234, 247, 236, 0.88),
                rgba(234, 247, 236, 0.88)
            ),
            url('https://images.unsplash.com/photo-1524593119771-7a9a63fbe612?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
        }

        /* Header */
        .vegan-header {
            color: #2e5e34 !important;
            font-weight: 700;
        }

        /* Cards */
        .vegan-card {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #d5f5dd;
            border-radius: 14px;
            transition: 0.25s;
        }

        .vegan-card:hover {
            border-color: #6CC551;
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.08);
        }

        /* Headings */
        .vegan-title {
            color: #306a38;
            font-weight: 600;
        }

        /* Labels */
        label {
            color: #2e5e34 !important;
            font-weight: 600;
        }

        /* Inputs */
        input {
            border: 1px solid #cfe9d7 !important;
        }

        input:focus {
            border-color: #6CC551 !important;
            box-shadow: 0 0 0 2px #b9eec3 !important;
        }

        /* Buttons */
        .vegan-btn {
            background-color: #6CC551 !important;
            color: white !important;
            padding: 0.55rem 1.2rem;
            border-radius: 8px;
            transition: 0.15s;
        }
        .vegan-btn:hover {
            background-color: #4ea43b !important;
        }

        /* Table */
        table {
            border: 1px solid #d5ecd4;
        }

        thead {
            background: #e9f8ec;
        }

        thead th {
            color: #2f6a37;
            font-weight: 600;
        }

        tbody tr:hover {
            background: #f4fdf5;
        }

        .delete-btn {
            color: #c0392b;
            font-weight: 500;
        }
        .delete-btn:hover {
            color: #93271f;
        }
    </style>


    <x-slot name="header">
        <h2 class="vegan-header text-xl leading-tight">
            🌿 {{ __('Category Management') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Add Category -->
                <div class="vegan-card shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <h3 class="text-lg vegan-title mb-4">Add New Category</h3>

                        @if ($errors->any())
                            <div class="mb-4">
                                <ul class="list-disc list-inside text-sm text-red-600">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-300">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('categories.store') }}" method="POST">
                            @csrf

                            <div>
                                <x-input-label for="name" :value="__('Category Name')" />
                                <x-text-input id="name" class="block mt-1 w-full"
                                    type="text" name="name" :value="old('name')" required autofocus />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <button class="vegan-btn">
                                    🌱 Save Category
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Existing Categories -->
                <div class="vegan-card shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <h3 class="text-lg vegan-title mb-4">Existing Categories</h3>

                        <table class="min-w-full bg-white rounded-lg overflow-hidden">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Name</th>
                                    <th class="py-2 px-4 border-b">Product Count</th>
                                    <th class="py-2 px-4 border-b">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="py-2 px-4 border-b">{{ $category->name }}</td>
                                        <td class="py-2 px-4 border-b">{{ $category->products_count }}</td>
                                        <td class="py-2 px-4 border-b">

                                            <form action="{{ route('categories.destroy', $category->id) }}"
                                                  method="POST"
                                                  class="inline-block"
                                                  onsubmit="return confirm('Are you sure? This will not delete products.');">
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
                                        <td colspan="3"
                                            class="py-4 px-4 border-b text-center text-green-800">
                                            No categories found 🌱
                                        </td>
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
