<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang - FLATSHEZ</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDFDFC] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col font-sans">
    
    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 border-[#19140035] border rounded-sm text-sm hover:bg-gray-50 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 text-sm hover:underline">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 border-[#19140035] border rounded-sm text-sm hover:bg-gray-50 transition">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
        <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            
            <div class="flex-1 p-8 lg:p-20 bg-white">
                <h1 class="text-4xl font-extrabold mb-4 text-[#1b1b18]">👟 FLATSHEZ</h1>
                <p class="text-lg text-gray-500 mb-8 leading-relaxed">
                    Koleksi sepatu flatshoes terbaik dengan kualitas premium. 
                    Didesain untuk kenyamanan langkahmu di setiap momen berharga.
                </p>
                
                <div class="flex gap-4">
                    @auth
                        <a href="{{ route('products.index') }}" class="px-8 py-3 bg-[#1b1b18] text-white rounded-xl font-semibold hover:bg-black transition shadow-lg">
                            Lihat Koleksi
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-8 py-3 bg-[#1b1b18] text-white rounded-xl font-semibold hover:bg-black transition shadow-lg">
                            Mulai Belanja
                        </a>
                    @endauth
                </div>
            </div>

            <div class="bg-[#fff2f2] w-full lg:w-[400px] flex items-center justify-center p-12">
                <div class="text-center">
                    <div class="text-8xl animate-bounce">👠</div>
                    <p class="mt-6 font-bold text-[#f53003] tracking-widest uppercase text-sm">Elegance in Every Step</p>
                    <div class="mt-2 h-1 w-12 bg-[#f53003] mx-auto rounded-full"></div>
                </div>
            </div>

        </main>
    </div>

    <footer class="mt-10 text-xs text-gray-400 uppercase tracking-widest">
        &copy; 2026 FLATSHEZ — Laravel v{{ Illuminate\Foundation\Application::VERSION }}
    </footer>

</body>
</html>