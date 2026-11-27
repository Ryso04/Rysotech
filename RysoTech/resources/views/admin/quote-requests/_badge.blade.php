@php
    $colors = [
        'pending'   => 'bg-amber-100 text-amber-800',
        'in_review' => 'bg-blue-100 text-blue-800',
        'accepted'  => 'bg-green-100 text-green-800',
        'rejected'  => 'bg-red-100 text-red-800',
    ];
@endphp
<span class="rounded-full px-2 py-1 text-xs {{ $colors[$quote->status] ?? 'bg-slate-100 text-slate-600' }}">{{ $quote->status_label }}</span>