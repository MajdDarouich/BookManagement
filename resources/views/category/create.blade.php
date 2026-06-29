@extends('layout.app')
@section('content')
    <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto mt-10">
        <legend class="fieldset-legend">Add a Category</legend>
        <form action="{{ route('category.store') }}" method="POST">
        @csrf
        <label for="name" class="label" style="color: white">Name:</label>
        <x-c-input id="name" name="name" label="Name" required />

        <x-c-button type="submit" class="mx-auto">Add Category</x-c-button>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </fieldset>
@endsection