@if($paginator->hasPages())
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-3 py-3 border-top" style="border-color:var(--line)!important">
    <div class="text-muted small">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}</div>
    {{ $paginator->links('pagination::bootstrap-5') }}
  </div>
@endif
