<?php

namespace App\Http\Controllers;

use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookCategoryController extends Controller
{
    public function index()
    {
        $categories = BookCategory::withCount('books')
            ->orderBy('urutan')
            ->orderBy('name')
            ->get();

        return view('pages.book-category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'icon' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $i = 1;
        while (BookCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        BookCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'icon' => $validated['icon'] ?: 'bi-book',
            'description' => $validated['description'] ?? null,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('book-category.index')->with('success', 'Kategori buku berhasil ditambahkan.');
    }

    public function update(Request $request, BookCategory $bookCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'icon' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $bookCategory->update([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?: 'bi-book',
            'description' => $validated['description'] ?? null,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('book-category.index')->with('success', 'Kategori buku berhasil diperbarui.');
    }

    public function destroy(BookCategory $bookCategory)
    {
        $bookCategory->delete();

        return redirect()->route('book-category.index')->with('success', 'Kategori buku berhasil dihapus.');
    }
}
