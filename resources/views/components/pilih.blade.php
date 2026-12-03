@props(['nama', 'label', 'bantuan' => null])
<div>
    <label for="p-{{ $nama }}" class="mb-1 block text-sm font-semibold">{{ $label }}</label>
    <select id="p-{{ $nama }}" name="{{ $nama }}" {{ $attributes->merge(['class' => 'isian'.($errors->has($nama) ? ' salah' : '')]) }}>{{ $slot }}</select>
    @if ($bantuan)<p class="mt-1 text-sm text-redup">{{ $bantuan }}</p>@endif
    <p class="galat" data-galat="{{ $nama }}">{{ $errors->first($nama) }}</p>
</div>
