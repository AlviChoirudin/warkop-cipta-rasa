@props(['nama', 'label', 'nilai' => '', 'tipe' => 'text', 'bantuan' => null, 'akhiran' => null])
@php $kunci = trim(str_replace(['[', ']'], ['.', ''], $nama), '.'); $id = 'i-'.str_replace('.', '-', $kunci); @endphp
<div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-semibold">{{ $label }}</label>
    <div class="flex items-center gap-2">
        <input id="{{ $id }}" name="{{ $nama }}" type="{{ $tipe }}" @if ($tipe !== 'password') value="{{ old($kunci, $nilai) }}" @endif {{ $attributes->merge(['class' => 'isian'.($errors->has($kunci) ? ' salah' : '')]) }}>
        @if ($akhiran !== null){{ $akhiran }}@endif
    </div>
    @if ($bantuan)<p class="mt-1 text-sm text-redup">{{ $bantuan }}</p>@endif
    <p class="galat" data-galat="{{ $kunci }}">{{ $errors->first($kunci) }}</p>
</div>
