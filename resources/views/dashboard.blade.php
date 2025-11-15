<x-app-layout>
    <style>
        /* Vegan-themed page background */
        body {
            background: linear-gradient(
                rgba(234, 247, 236, 0.85),
                rgba(234, 247, 236, 0.85)
            ),
            url('https://images.unsplash.com/photo-1524593119771-7a9a63fbe612?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
        }

        /* Header */
        .vegan-header {
            color: #2e5e34;
            font-weight: 700;
        }

        /* Dashboard card */
        .vegan-card {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #d3f3da;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.25s ease;
        }

        .vegan-card:hover {
            border-color: #6CC551;
            box-shadow: 0 8px 16px rgba(0,0,0,0.07);
            transform: translateY(-4px);
        }

        /* Logged-in message */
        .vegan-text {
            color: #2f6a37;
            font-size: 1.1rem;
            font-weight: 500;
        }
    </style>


    <x-slot name="header">
        <h2 class="vegan-header text-xl leading-tight">
            🌱 {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="vegan-card overflow-hidden sm:rounded-lg">
                <div class="p-6 vegan-text">
                    {{ __("You're logged in! Welcome to your Vegan Store Dashboard 🌿") }}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
