<?php

namespace App\Http\Controllers;

use App\Models\Bookshelves;
use Illuminate\Http\Request;

class BookshelfController extends Controller
{
    public function index()
    {
        $bookshelves = Bookshelves::all();
        return view('bookshelves.index', compact('bookshelves'));
    }

    public function create()
    {
        return view('bookshelves.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:bookshelves,code',
            'name' => 'required|string|max:255',
        ]);

        Bookshelves::create($validated);

        $notification = array(
            'message' => 'Rak Buku Berhasil Ditambahkan!',
            'alert_type' => 'success'
        );

        return redirect()->route('bookshelves.index')->with($notification);
    }

    public function edit(string $id)
    {
        $bookshelf = Bookshelves::findOrFail($id);
        return view('bookshelves.edit', compact('bookshelf'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:bookshelves,code,' . $id,
            'name' => 'required|string|max:255',
        ]);

        Bookshelves::where('id', $id)->update($validated);

        $notification = array(
            'message' => 'Rak Buku Berhasil Diperbarui!',
            'alert_type' => 'success'
        );

        return redirect()->route('bookshelves.index')->with($notification);
    }

    public function destroy(string $id)
    {
        $bookshelf = Bookshelves::findOrFail($id);
        $bookshelf->delete();

        $notification = array(
            'message' => 'Rak Buku Berhasil Dihapus!',
            'alert_type' => 'success'
        );

        return redirect()->route('bookshelves.index')->with($notification);
    }
}