<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style> body { font-family: 'Instrument Sans', sans-serif; } </style>
</head>
<body class="bg-[#FDFDFC] text-[#1b1b18] p-4 lg:p-8 flex flex-col items-center">

    <nav class="w-full max-w-4xl flex justify-between items-center mb-8 px-2">
        <a href="{{ route('parking.index') }}" class="font-bold text-lg uppercase tracking-tight italic">Parking<span class="text-[#f53003]">Manager</span></a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="{{ route('parking.index') }}" class="hover:text-[#f53003] transition">Zerrenda </a>
            <a href="{{ route('parking.search') }}" class="hover:text-[#f53003] transition">Bilaketa</a>
        </div>
    </nav>

    <main class="w-full max-w-4xl bg-white border border-[#e3e3e0] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.05)] rounded-xl p-6 lg:p-10">
        @yield('content')
    </main>

</body>
</html>