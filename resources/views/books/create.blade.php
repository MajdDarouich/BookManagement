@extends('layout.app')
@section('content')
    <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto mt-10">
        <legend class="fieldset-legend">Add a Book</legend>
        <form action="{{ route('book.store') }}" method="POST">
        @csrf
        <label for="title" class="label" style="color: white">Title:</label>
        <x-c-input id="title" name="title" label="Title" required />

        <label for="author" class="label" style="color: white">Author:</label>
        <x-c-input id="author" name="author" label="Author" required />

        <label for="published_year" class="label" style="color: white">Published Year:</label>
        <x-c-input id="published_year" name="published_year" label="Published Year" required />

        <label for="color" class="label" style="color: white">Color:</label>
        <x-c-input id="color" name="color" label="Color" required />

        <label for="format" class="label" style="color: white">Format:</label>
        <select id="format" name="format" class="select select-bordered my-2" required>
            <option value="">Select Format</option>
            @foreach (\App\FormatStatus::cases() as $format)
                <option value="{{ $format->value }}">{{ $format->name }}</option>
            @endforeach
        </select>

        {{-- <label for="category" class="label" style="color: white">Category:</label>
        <select id="category" name="category" class="select select-bordered my-2" required>
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->name }}">{{ $category->name }}</option>
            @endforeach
        </select> --}}

        <label for="is_available" class="label" style="color: white">Is Available:</label>
        <input type="hidden" name="is_available" value="0">
        <input type="checkbox" id="is_available" name="is_available" value="1" checked class="checkbox checkbox-primary my-2"><br>

        <label class="mb-3">Categories</label>
        <div class="space-y-2">
            <select multiple name="category[]" class="select my-2" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ in_array($category->id , old('category', [])) ? 'selected' : '' }} >{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <x-c-button type="submit" class="mx-auto">Add Book</x-c-button>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
    </form>
        
    </fieldset>
@endsection