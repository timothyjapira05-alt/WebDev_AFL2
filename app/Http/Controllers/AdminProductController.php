<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    /**
     * READ: Menampilkan daftar semua produk di panel admin.
     */
    public function index()
    {
        $products = Product::orderBy('id', 'asc')->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * CREATE (Form): Menampilkan form tambah produk baru.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * CREATE (Store): Menyimpan produk baru dan mengunggah foto produk.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:150|unique:products,name',
            'ingredients' => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'name.required'        => 'Nama produk wajib diisi.',
            'name.unique'          => 'Nama produk sudah terdaftar.',
            'ingredients.required' => 'Komposisi bahan wajib diisi.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'image.image'          => 'File harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPEG, PNG, JPG, atau WebP.',
            'image.max'            => 'Ukuran gambar maksimal 3MB.',
        ]);

        $imagePath = null;

        // Proses Unggah Gambar (File Upload)
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'), $validated['name']);
        }

        // Simpan ke database (slug otomatis digenerate dari name)
        Product::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'ingredients' => $validated['ingredients'],
            'price'       => $validated['price'],
            'description' => $validated['description'],
            'image'       => $imagePath,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    /**
     * READ (Single): Mengalihkan ke halaman detail produk di website publik.
     */
    public function show(Product $product)
    {
        return redirect()->route('products.show', $product);
    }

    /**
     * UPDATE (Form): Menampilkan form edit produk menggunakan Route Model Binding.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * UPDATE (Save): Memperbarui data produk dan mengganti foto jika ada foto baru.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:150|unique:products,name,' . $product->id,
            'ingredients' => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'name.required'        => 'Nama produk wajib diisi.',
            'name.unique'          => 'Nama produk sudah terdaftar.',
            'ingredients.required' => 'Komposisi bahan wajib diisi.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'image.image'          => 'File harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPEG, PNG, JPG, atau WebP.',
            'image.max'            => 'Ukuran gambar maksimal 3MB.',
        ]);

        $imagePath = $product->image;

        // kalau ada upload gambar baru, ganti gambar lama
        if ($request->hasFile('image')) {
            // Hapus gambar lama kalau ada di uploads/products
            if ($product->image && Str::startsWith($product->image, 'uploads/products/')) {
                $oldFile = public_path($product->image);
                if (File::exists($oldFile)) {
                    File::delete($oldFile);
                }
            }

            $imagePath = $this->uploadImage($request->file('image'), $validated['name']);
        }

        // Perbarui data produk
        $product->update([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'ingredients' => $validated['ingredients'],
            'price'       => $validated['price'],
            'description' => $validated['description'],
            'image'       => $imagePath,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil diperbarui!');
    }

    /**
     * DELETE: Menghapus produk dan file gambarnya dari server.
     */
    public function destroy(Product $product)
    {
        $name = $product->name;

        // Hapus file gambar kalau ada di uploads/products
        if ($product->image && Str::startsWith($product->image, 'uploads/products/')) {
            $file = public_path($product->image);
            if (File::exists($file)) {
                File::delete($file);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $name . '" berhasil dihapus!');
    }

    /**
     * Simpan file foto produk ke public/uploads/products dengan aman di Windows/OneDrive.
     */
    private function uploadImage(UploadedFile $file, string $productName): string
    {
        $uploadDir = public_path('uploads/products');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $filename = time() . '_' . Str::slug($productName) . '.' . $file->getClientOriginalExtension();
        $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

        if (!File::copy($file->getRealPath(), $targetPath)) {
            File::put($targetPath, $file->getContent());
        }

        return 'uploads/products/' . $filename;
    }
}
