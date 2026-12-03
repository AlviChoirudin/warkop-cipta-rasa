<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Warkop Cipta Rasa</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-dvh lg:grid lg:grid-cols-2">
    <div class="bg-kopi-tua px-6 py-10 text-krem lg:flex lg:flex-col lg:justify-center lg:px-16">
        <span class="grid size-14 place-items-center rounded-2xl bg-kopi-muda"><x-ikon n="menu" class="size-8"/></span>
        <h1 class="mt-5 text-2xl font-bold lg:text-4xl">Inventaris Warkop Cipta Rasa</h1>
        <p class="mt-2 max-w-md text-krem/80 lg:text-lg">Catat pemakaian, pantau stok, dan siapkan belanja bahan dari satu tempat.</p>
    </div>
    <main class="mx-auto w-full max-w-md px-6 py-8 lg:self-center">
        <h2 class="mb-5 text-xl font-bold">Masuk</h2>
        <form method="post" action="{{ route('masuk') }}" class="space-y-4">
            @csrf
            <x-isian nama="username" label="Nama pengguna" autocomplete="username" autocapitalize="none" required autofocus/>
            <x-isian nama="password" label="Kata sandi" tipe="password" autocomplete="current-password" required/>
            <button type="submit" class="tombol tombol-utama w-full">Masuk</button>
        </form>
        <p class="mt-5 text-sm text-redup">Belum punya akun? Minta pemilik membuatkan.</p>
    </main>
</body>
</html>
