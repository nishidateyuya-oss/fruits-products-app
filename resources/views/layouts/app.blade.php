<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mogitate</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center">
            <a href="{{ route('products.index') }}" class="text-2xl font-bold tracking-wider text-green-600 font-serif">
                Mogitate
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('top-bar') {{-- 一覧ページ用のヘッダー下ナビ --}}

        <div class="flex flex-col md:flex-row gap-8 mt-6">
            <aside class="w-full md:w-1/4 shrink-0">
                @yield('sidebar')
            </aside>

            <section class="w-full md:w-3/4">
                @yield('content')
            </section>
        </div>
    </main>

</body>
</html>