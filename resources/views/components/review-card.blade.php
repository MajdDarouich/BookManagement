@props([
    'reviewerName' => 'Default Reviewer Name',
    'rating' => null,
    'comment' => null
])

<div class="card bg-primary text-primary-content w-full">
    <div class="card-body">
        <h2 class="card-title">{{ $reviewerName }}</h2>

        <div class="mt-2 flex items-center gap-1">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $rating)
                    <div class="mask mask-star h-5 w-5 bg-orange-700" aria-label="{{ $i }} star"></div>
                @endif
            @endfor
        </div>

        <p>{{ $comment }}</p>
    </div>
</div>