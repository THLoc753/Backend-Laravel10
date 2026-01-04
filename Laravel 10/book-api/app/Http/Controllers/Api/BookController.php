<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // 🔍 Search theo title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $books = $query->paginate(5);

        return response()->json([
            'success' => true,
            'message' => 'Danh sách sách',
            'data' => $books->items(),
            'pagination' => [
                'current_page' => $books->currentPage(),
                'per_page' => $books->perPage(),
                'last_page' => $books->lastPage(),
                'total' => $books->total(),
            ],
        ], 200);
    }

    // POST /api/books
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price'  => 'required|numeric',
            'stock'  => 'required|integer',
        ]);

        $book = Book::create($data);

        return response()->json($book, 201);
    }

    // GET /api/books/{id}
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book, 200);
    }

    // PUT /api/books/{id}
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'title'  => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'price'  => 'sometimes|numeric',
            'stock'  => 'sometimes|integer',
        ]);

        $book->update($data);

        return response()->json($book, 200);
    }

    // DELETE /api/books/{id}
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ], 200);
    }
}
