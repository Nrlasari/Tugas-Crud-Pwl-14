<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelves;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $data['books'] = Book::with('bookshelf')->get();
        return view('books.index', $data);
    }

    public function create()
    {
        $data['bookshelves'] = Bookshelves::pluck('name', 'id');
        return view('books.create', $data);
    }

    public function show(string $id)
    {
        $book = Book::with('bookshelf')->findOrFail($id);
        return view('books.show', compact('book'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:150',
            'year' => 'required|digits:4|integer|min:2000|max:' . (date('Y')),
            'publisher' => 'required|max:100',
            'city' => 'required|max:100',
            'quantity' => 'required|numeric',
            'bookshelf_id' => 'required',
            'cover' => 'nullable|image',
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku_' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        $book = Book::create($validated);

        if ($request->save == true) {
            return redirect()->route('book.show', $book->id)
                ->with('message', 'Data Buku Berhasil Ditambahkan!')
                ->with('alert_type', 'success')
                ->with('new_book', true);
        } else {
            return redirect()->route('books.create')
                ->with('message', 'Data Buku Berhasil Ditambahkan!')
                ->with('alert_type', 'success');
        }
    }

    public function update(Request $request, string $id)
    {
        $book = Book::find($id);
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:150',
            'year' => 'required|digits:4|integer|min:2000|max:' . (date('Y')),
            'publisher' => 'required|max:100',
            'city' => 'required|max:100',
            'bookshelf_id' => 'required',
            'cover' => 'nullable|image',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover != null) {
                Storage::disk('public')->delete('cover_buku/' . $book->cover);
            }
            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku_' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::where('id', $id)->update($validated);

        $notification = array(
            'message' => 'Data Buku Berhasil Diperbarui!',
            'alert_type' => 'success'
        );

        return redirect()->route('book')->with($notification);
    }

    public function edit(string $id)
    {
        $data['book'] = Book::find($id);
        $data['bookshelves'] = Bookshelves::pluck('name', 'id');
        return view('books.edit', $data);
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover != null) {
            Storage::disk('public')->delete('cover_buku/' . $book->cover);
        }

        $book->delete();

        $notification = array(
            'message' => 'Data Buku Berhasil Dihapus!',
            'alert_type' => 'success'
        );

        return redirect()->route('book')->with($notification);
    }
}