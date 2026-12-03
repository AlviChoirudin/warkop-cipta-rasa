@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3" aria-label="Halaman">
        @if ($paginator->onFirstPage())<span class="tombol opacity-50">Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}" class="tombol">Sebelumnya</a>@endif
        <span class="text-sm text-redup">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" class="tombol">Berikutnya</a>@else<span class="tombol opacity-50">Berikutnya</span>@endif
    </nav>
@endif
