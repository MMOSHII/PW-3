<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function home()
    {
        $produks = Product::latest()->get();
        return view('home', compact('produks'));
    }

    public function index()
    {
        $produks = Product::all();
        return view('product.index', compact('produks'));
    }

    public function create()
    {
        return view('product.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|unique:products,nama',
            'harga'     => 'required|integer|min:0',
            'stok'      => 'required|integer|min:0',
            'tersedia'  => 'required|boolean',
            'file_foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $pathFoto = null;
        if ($request->hasFile('file_foto')) {
            $pathFoto = $request->file('file_foto')->store('produk', 'public');
        }

        Product::create([
            'user_id'   => auth()->id() ?? 1,
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'tersedia'  => $request->tersedia,
            'file_foto' => $pathFoto,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/produk')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Product::findOrFail($id);
        return view('product.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Product::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|unique:products,nama,' . $produk->id,
            'harga'     => 'required|integer|min:0',
            'stok'      => 'required|integer|min:0',
            'tersedia'  => 'required|boolean',
            'file_foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $pathFoto = $produk->file_foto;

        if ($request->hasFile('file_foto')) {
            if ($produk->file_foto && Storage::disk('public')->exists($produk->file_foto)) {
                Storage::disk('public')->delete($produk->file_foto);
            }
            $pathFoto = $request->file('file_foto')->store('produk', 'public');
        }

        $produk->update([
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'tersedia'  => $request->tersedia,
            'file_foto' => $pathFoto,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/produk')->with('success', 'Data produk berhasil diubah!');
    }

    public function destroy($id)
    {
        $produk = Product::findOrFail($id);

        // Hapus file foto dari storage sebelum menghapus data di database
        if ($produk->file_foto && Storage::disk('public')->exists($produk->file_foto)) {
            Storage::disk('public')->delete($produk->file_foto);
        }

        $produk->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}