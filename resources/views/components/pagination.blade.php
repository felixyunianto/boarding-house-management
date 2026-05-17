@if ($paginator->hasPages())
<div class="pagination">

    <a href="{{ $paginator->previousPageUrl() }}">
        <i class="mdi mdi-chevron-left pagination-btn @if($paginator->onFirstPage()) disabled @endif"></i>
    </a>

    <a href="{{ $paginator->nextPageUrl() }}">
        <i class="mdi mdi-chevron-right pagination-btn @if(!$paginator->hasMorePages()) disabled @endif"></i>
    </a>
</div>
@endif