<x-panel judul="Ganti kata sandi" :sub="$p->nama" :kembali="route('akun')">
    <form method="post" action="{{ route('akun.sandi.simpan', $p) }}" data-kirim class="space-y-4">
        @csrf @method('put')
        <x-isian nama="password" label="Kata sandi baru" tipe="password" autocomplete="new-password" bantuan="Minimal 8 karakter."/>
        <x-isian nama="password_confirmation" label="Ulangi kata sandi baru" tipe="password" autocomplete="new-password"/>
        <button type="submit" class="tombol tombol-utama w-full">Simpan</button>
    </form>
</x-panel>
