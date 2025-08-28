<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\BookRepositoryInterface;
use Exception;
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected $bookRepository;

    public function __construct(BookRepositoryInterface $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function index()
    {
        $books = $this->bookRepository->all();
        return response()->json($books);
    }

    public function show($id)
    {
        $book = $this->bookRepository->find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json($book);
    }

    public function store(Request $request)
    {
        $this->authorize('is-admin');

        $this->validate($request, [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $book = $this->bookRepository->create($request->all());
            return response()->json($book, 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to create book',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $this->authorize('is-admin');

        $book = $this->bookRepository->find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $this->validate($request, [
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->bookRepository->update($request->all(), $id);

        return response()->json($this->bookRepository->find($id), 200);
    }

    public function destroy($id)
    {
        $this->authorize('is-admin');

        $book = $this->bookRepository->find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $this->bookRepository->delete($id);

        return response()->json(['message' => 'Book successfully deleted'], 200);
    }
}
