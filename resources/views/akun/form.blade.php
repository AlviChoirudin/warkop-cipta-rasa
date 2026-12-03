<x-panel judul="Tambah akun pegawai" :kembali="route('akun')">
    <form method="post" action="{{ route('akun.store') }}" data-kirim class="space-y-4">
        @csrf
        <x-isian nama="nama" label="Nama" maxlength="100"/>
        <x-isian nama="username" label="Nama pengguna" maxlength="50" autocapitalize="none" autocomplete="off"/>
        <x-isian nama="password" label="Kata sandi awal" tipe="password" autocomplete="new-password" bantuan="Minimal 8 karakter."/>
        <button type="submit" class="tombol tombol-utama w-full">Buat akun</button>
    </form>
</x-panel>
