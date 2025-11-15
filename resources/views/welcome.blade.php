<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Vegan Food Store</title>

    <style>
        header {
            justify-content: flex-end;  
            gap: 2rem;  
        }

        header nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;  
            margin-left: 1rem;
        }

        header nav .flex.justify-center.mt-4 {
            margin-top: 0;
            display: flex;
            justify-content: flex-end;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #166534;
            background-color: #f0fdf4;
            min-height: 100vh;
        }

        header {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #166534;
        }

        nav a {
            text-decoration: none;
            transition: 0.3s;
        }

        main {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: linear-gradient(
                    rgba(0, 0, 0, 0.4),
                    rgba(0, 0, 0, 0.4)
                ),
                url('https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1600&q=80')
                no-repeat center center/cover;
            color: white;
            text-align: center;
            flex-direction: column;
            padding: 2rem;
        }

        .hero h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease-in-out;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.6;
            animation: fadeInUp 1.2s ease-in-out;
        }

        .btn-shop {
            background-color: #22c55e;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            animation: fadeIn 1.4s ease-in-out;
        }

        .btn-shop:hover {
            background-color: #16a34a;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        footer {
            text-align: center;
            padding: 1rem;
            background-color: #166534;
            color: white;
        }
    </style>
</head>
<body>

    <header>
        <h1>🥬 My Vegan Food Store</h1>

        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#166534] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#166534] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                    >
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#166534] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            Register
                        </a>

                        <div class="flex justify-center mt-4">
                            <a href="{{ route('shop.index') }}" class="text-lg font-semibold text-green-600 hover:text-green-900">
                                Go to Shop
                            </a>
                        </div>

                    @endif
                @endauth
            </nav>
        @endif
        
    </header>

    <main class="hero">
        <h2>Welcome to Fresh Vegan Delights</h2>
        <p>Discover nutritious, plant-based meals, wholesome ingredients, and delicious recipes — all in one place. Your next healthy meal is just a click away.</p>
        <a href="{{ route('shop.index') }}" class="btn-shop">Shop Vegan Foods</a>
    </main>

    <footer>
        © 2025 My Vegan Food Store | All Rights Reserved
    </footer>

    <script>
        window.addEventListener('scroll', () => {
            const hero = document.querySelector('.hero');
            const scrollY = window.scrollY;
            hero.style.opacity = 1 - scrollY / 500;
        });
    </script>
</body>
</html>
