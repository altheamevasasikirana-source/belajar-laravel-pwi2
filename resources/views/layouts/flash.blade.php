@if (session('message'))
    <div class="mb-6 rounded-2xl border-2 border-emerald-200 bg-emerald-50 px-5 py-3 font-semibold text-emerald-800">
        {{ session('message') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-2xl border-2 border-plug-red-soft bg-plug-red-soft px-5 py-3 font-semibold text-plug-red">
        {{ session('error') }}
    </div>
@endif
