<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookCategoryController extends Controller
{
    public function attach(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $book->categories()->attach($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function detach(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validate([
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        if (!empty($data['category_ids'])) {
            $book->categories()->detach($data['category_ids']);
        } else {
            $book->categories()->detach();
        }

        return response()->json($book->load('categories'));
    }

    public function sync(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validate([
            'category_ids' => 'present|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $book->categories()->sync($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function syncWithoutDetaching(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $book->categories()->syncWithoutDetaching($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function toggle(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $book->categories()->toggle($data['category_ids']);

        return response()->json($book->load('categories'));
    }
}