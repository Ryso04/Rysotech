@if (session('success'))
    <div role="status" class="mb-6 flex gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
        <span aria-hidden="true">✓</span><p>{{ session('success') }}</p>
    </div>
@endif
@if ($errors->any())
    <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
        <p class="font-bold">Le formulaire contient des erreurs :</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
