@props(['hideNavbar' => false])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'GoStay' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-brand-bg text-brand-text">
    {{-- Sembunyikan navbar jika hideNavbar=true --}}
    @unless($hideNavbar)
        <x-navbar />
    @endunless

    <main class="min-h-[60vh]">
        {{ $slot }}
    </main>

    <x-footer />
    <x-toast />
</body>

</html>
