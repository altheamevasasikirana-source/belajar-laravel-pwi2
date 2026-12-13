<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h3 class="mb-0">Panel Admin PLUG IT</h3>
        <small class="text-muted">Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->username }})</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="/plugit/materials/create" class="btn btn-sm btn-outline-primary">+ Materi</a>
        <a href="/plugit/cases/create" class="btn btn-sm btn-outline-success">+ Kasus</a>
    </div>
</div>

@if (session('message'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
