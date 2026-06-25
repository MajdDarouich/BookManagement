@extends('layout.app')
@section('content')
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($reviews as $review)
        <x-review-card
            :reviewer-name="$review->reviewer_name"
            :rating="$review->rating"
            :comment="$review->comment"
        />
    @empty
        <div role="alert" class="alert alert-error">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>No Reviews Yet.</span>
        </div>
    @endforelse
</div>
@endsection