@extends('layout.app')
@section('content')
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <div class="d-inline-flex align-items-center gap-2 flex-nowrap">
                            <form action="{{ route('category.edit', $category->id) }}" method="GET" class="m-0 d-inline-flex">
                                <x-c-button type="submit" variant="warning" wrapper-class="d-inline-block p-0 m-0" class="btn-sm">Edit</x-c-button>
                            </form>
                            <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="m-0 d-inline-flex">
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
    <x-c-button type="button" class="mx-auto"><a href="{{ route('category.create') }}">Add New Category</a></x-c-button>
@endsection
