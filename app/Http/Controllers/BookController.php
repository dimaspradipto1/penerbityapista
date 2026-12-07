<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('book_category_id', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status_stok', $request->status);
        }

        $books = $query->latest()->get();
        $categories = BookCategory::orderBy('urutan')->orderBy('name')->get();
        $stats = [
            'total' => Book::count(),
            'aktif' => Book::where('is_active', true)->count(),
            'ebook' => Book::where('tersedia_ebook', true)->count(),
            'stok_menipis' => Book::where('tersedia_cetak', true)->where('stok', '<=', 5)->count(),
        ];

        return view('pages.books.index', compact('books', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = BookCategory::where('is_active', true)->orderBy('urutan')->orderBy('name')->get();
        $jenisOptions = Book::jenisOptions();
        $bidangOptions = Book::bidangIlmuOptions();

        return view('pages.books.create', compact('categories', 'jenisOptions', 'bidangOptions'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBook($request);

        $baseSlug = Str::slug($data['judul']);
        $slug = $baseSlug;
        $i = 1;
        while (Book::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $data['slug'] = $slug;

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->storeCoverToPublic($request->file('cover'));
        }
        if ($request->hasFile('preview_pdf')) {
            $data['preview_pdf'] = $request->file('preview_pdf')->store('books/previews', 'public');
        }
        if ($request->hasFile('ebook_pdf')) {
            $data['ebook_pdf'] = $request->file('ebook_pdf')->store('books/ebooks', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan ke katalog.');
    }

    public function edit(Book $book)
    {
        $categories = BookCategory::orderBy('urutan')->orderBy('name')->get();
        $jenisOptions = Book::jenisOptions();
        $bidangOptions = Book::bidangIlmuOptions();

        return view('pages.books.edit', compact('book', 'categories', 'jenisOptions', 'bidangOptions'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request);

        if ($request->hasFile('cover')) {
            $this->deleteBookFile($book->cover);
            $data['cover'] = $this->storeCoverToPublic($request->file('cover'));
        }
        if ($request->hasFile('preview_pdf')) {
            if ($book->preview_pdf && Storage::disk('public')->exists($book->preview_pdf)) {
                Storage::disk('public')->delete($book->preview_pdf);
            }
            $data['preview_pdf'] = $request->file('preview_pdf')->store('books/previews', 'public');
        }
        if ($request->hasFile('ebook_pdf')) {
            if ($book->ebook_pdf && Storage::disk('public')->exists($book->ebook_pdf)) {
                Storage::disk('public')->delete($book->ebook_pdf);
            }
            $data['ebook_pdf'] = $request->file('ebook_pdf')->store('books/ebooks', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $this->deleteBookFile($book->cover);
        foreach (['preview_pdf', 'ebook_pdf'] as $col) {
            if ($book->$col && Storage::disk('public')->exists($book->$col)) {
                Storage::disk('public')->delete($book->$col);
            }
        }
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    private function storeCoverToPublic($file): string
    {
        $dir = public_path('uploads/books/covers');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $filename);

        return 'uploads/books/covers/' . $filename;
    }

    private function deleteBookFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }
        if (file_exists(public_path($path)) && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function validateBook(Request $request): array
    {
        $validated = $request->validate([
            'book_category_id' => 'nullable|exists:book_categories,id',
            'judul' => 'required|string|max:255',
            'subjudul' => 'nullable|string|max:255',
            'penulis' => 'required|string|max:255',
            'afiliasi_penulis' => 'nullable|string|max:255',
            'editor' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'e_isbn' => 'nullable|string|max:50',
            'jenis_buku' => 'required|string|max:80',
            'bidang_ilmu' => 'nullable|string|max:120',
            'tahun_terbit' => 'nullable|integer|min:1990|max:2099',
            'edisi' => 'nullable|string|max:80',
            'bahasa' => 'nullable|string|max:50',
            'jumlah_halaman' => 'nullable|string|max:50',
            'ukuran_buku' => 'nullable|string|max:80',
            'berat_gram' => 'nullable|integer|min:0',
            'sinopsis' => 'nullable|string',
            'daftar_isi' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'preview_pdf' => 'nullable|mimes:pdf|max:15360',
            'ebook_pdf' => 'nullable|mimes:pdf|max:51200',
            'harga_cetak' => 'nullable|integer|min:0',
            'harga_diskon_cetak' => 'nullable|integer|min:0',
            'stok' => 'nullable|integer|min:0',
            'harga_ebook' => 'nullable|integer|min:0',
            'status_stok' => 'required|in:ready,preorder,habis',
            'link_shopee' => 'nullable|url|max:500',
            'link_tokopedia' => 'nullable|url|max:500',
            'link_ypread' => 'nullable|url|max:500',
        ]);

        $validated['tersedia_cetak'] = $request->boolean('tersedia_cetak');
        $validated['tersedia_ebook'] = $request->boolean('tersedia_ebook');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['harga_cetak'] = $validated['harga_cetak'] ?? 0;
        $validated['stok'] = $validated['stok'] ?? 0;
        $validated['berat_gram'] = $validated['berat_gram'] ?? 300;
        $validated['bahasa'] = $validated['bahasa'] ?: 'Indonesia';

        return $validated;
    }
}
