@extends('layout.app')
@section('content')
<form method="GET" action="{{ route('book.index') }}" class="mx-auto my-6 flex w-3/4 gap-3">
    <input
      type="text"
      name="search"
      value="{{ request('search') }}"
      placeholder="Search by book title"
      class="input input-bordered w-full"
    >
    <button type="submit" class="btn btn-primary">Search</button>
    @if (request('search'))
      <a href="{{ route('book.index') }}" class="btn btn-ghost">Clear</a>
    @endif
  </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Published Date</th>
                <th>Color</th>
                <th>Format</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->published_year }}</td>
                    <td>{{ $book->cover->color }}</td>
                    <td>{{ $book->cover->format->value }}</td>
                    <td>
                        @foreach ($book->categories as $category)
                            {{ $category->name }}@if (!$loop->last), @endif
                        @endforeach</td>
                            
                    <td>
                        <div class="d-inline-flex align-items-center gap-2 flex-nowrap">
                            <form action="{{ route('book.edit', $book->id) }}" method="GET" class="m-0 d-inline-flex">
                                <x-c-button type="submit" variant="warning" wrapper-class="d-inline-block p-0 m-0" class="btn-sm">Edit</x-c-button>
                            </form>
                            <form action="{{ route('book.review', $book->id) }}" method="GET" class="m-0 d-inline-flex">
                                <x-c-button type="submit" variant="info" wrapper-class="d-inline-block p-0 m-0" class="btn-sm">Reviews</x-c-button>
                            </form>
                            <form action="{{ route('book.destroy', $book->id) }}" method="POST" class="m-0 d-inline-flex">
                                @csrf
                                @method('DELETE')
                                <x-c-button type="submit" variant="danger" wrapper-class="d-inline-block p-0 m-0" class="btn-sm">Delete</x-c-button>
                            </form>
                            
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-c-button type="button" class="mx-auto"><a href="{{ route('book.create') }}">Add New Book</a></x-c-button>
@endsection
