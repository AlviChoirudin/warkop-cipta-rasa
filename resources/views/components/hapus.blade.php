@props(['aksi', 'label', 'tanya'])
{{-- Tombol hapus dengan konfirmasi. --}}
<div class="mt-3">
    <button type="button" data-tampilkan="konfirmasi" class="tombol tombol-bahaya w-full">{{ $label }}</button>
    <form id="konfirmasi" hidden method="post" action="{{ $aksi }}" data-kirim class="kartu p-4">
        @csrf @method('delete')
        <p class="mb-3 text-sm">{{ $tanya }}</p>
        <p class="galat mb-3" data-galat="hapus">{{ $errors->first('hapus') }}</p>
        <button type="submit" class="tombol w-full border-habis bg-habis text-white hover:bg-habis">Ya, {{ mb_strtolower($label) }}</button>
    </form>
    @error('hapus')<p class="galat">{{ $message }}</p>@enderror
</div>
