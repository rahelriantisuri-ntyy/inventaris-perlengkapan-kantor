@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <span class="muted">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</span>
        <ul class="pagination">
            <li class="{{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span>&laquo; Sebelumnya</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
                @endif
            </li>
            <li class="disabled"><span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span></li>
            <li class="{{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>
                @else
                    <span>Berikutnya &raquo;</span>
                @endif
            </li>
        </ul>
    </div>
@endif
