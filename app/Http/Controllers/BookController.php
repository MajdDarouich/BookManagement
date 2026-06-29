<?php

namespace App\Http\Controllers;

use App\FormatStatus;
use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Cover;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $books = Book::query()->with('cover')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->paginate(5)
            ->withQueryString();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookStoreRequest $request)
    {
        
        $book = Book::create($request->validated());

        $book->cover()->create([
            'format' => $request->enum('format', FormatStatus::class),
            'color' => $request->input('color'),
        ]);

        $book->categories()->attach($request->input('category', []));


        return redirect()->route('book.index')->with('success', 'Book created successfully');

        
    }

    /**
     * Display the specified resource.
     */
    public function edit(Book $book)
    {
        // return $book;
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BookUpdateRequest $request, Book $book)
    {
        $book->update($request->validated());
        if ($request->has('format') || $request->has('color')){
            $book->cover()->update($request->only(['format', 'color']));
        }
        $book->categories()->sync($request->input('category'));
        return redirect()->route('book.index')->with('success', 'Book updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('book.index')->with('success', 'Book deleted successfully');
    }
}


