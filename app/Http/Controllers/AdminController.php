<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Setting;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalUsers', 'totalCategories',
            'unreadMessages', 'recentMessages'
        ));
    }

    // ============ PRODUK ============

    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.produk.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'imageUrl' => 'nullable|url',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image_file.image' => 'File harus berupa gambar.',
            'image_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran gambar maksimal 5 MB.',
            'imageUrl.url' => 'URL gambar tidak valid.'
        ]);

        $data = $validated;

        // Handle image upload
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $data['imageUrl'] = '/storage/' . $path;
        } elseif (empty($data['imageUrl'])) {
            return back()->withErrors(['image_file' => 'Harap upload gambar produk (maks 5MB) atau masukkan URL gambar.'])->withInput();
        }

        unset($data['image_file']);
        Product::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.produk.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'imageUrl' => 'nullable|url',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image_file.image' => 'File harus berupa gambar.',
            'image_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran gambar maksimal 5 MB.',
            'imageUrl.url' => 'URL gambar tidak valid.'
        ]);

        $data = $validated;

        // Handle image upload
        if ($request->hasFile('image_file')) {
            // Hapus gambar lama jika ada di storage lokal
            if ($product->imageUrl && str_starts_with($product->imageUrl, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $product->imageUrl);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image_file')->store('products', 'public');
            $data['imageUrl'] = '/storage/' . $path;
        } elseif (empty($data['imageUrl'])) {
            $data['imageUrl'] = $product->imageUrl; // Pertahankan gambar lama
        }

        unset($data['image_file']);
        $product->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Hapus gambar dari storage jika lokal
        if ($product->imageUrl && str_starts_with($product->imageUrl, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $product->imageUrl);
            Storage::disk('public')->delete($oldPath);
        }

        $product->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    // ============ KATEGORI ============

    public function kategoriIndex()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.kategori.index', compact('categories'));
    }

    public function kategoriStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories']);
        Category::create(['name' => $request->name]);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function kategoriDestroy($id)
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            return redirect()->route('admin.kategori.index')
                ->with('error', "Tidak dapat menghapus kategori \"{$category->name}\" karena masih memiliki {$category->products_count} produk terkait. Pindahkan atau hapus produk terlebih dahulu.");
        }

        $category->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    // ============ PENGGUNA ============

    public function penggunaIndex()
    {
        $users = User::latest()->get();
        return view('admin.pengguna.index', compact('users'));
    }

    public function penggunaDestroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->email === 'meubelhidayah11@gmail.com') {
            return redirect()->route('admin.pengguna.index')
                ->with('error', 'Akun admin utama tidak dapat dihapus.');
        }

        $user->delete();
        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    // ============ PENGATURAN ============

    public function pengaturanIndex()
    {
        $settings = Setting::allSettings();
        return view('admin.pengaturan.index', compact('settings'));
    }

    public function pengaturanStore(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'address' => 'required|string',
            'email' => 'required|email',
            'free_shipping_min' => 'required|numeric|min:0',
        ]);

        Setting::set('store_name', $request->store_name);
        Setting::set('whatsapp', $request->whatsapp);
        Setting::set('address', $request->address);
        Setting::set('email', $request->email);
        Setting::set('free_shipping_min', $request->free_shipping_min);

        return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan berhasil disimpan.');
    }

    // ============ PESAN MASUK ============

    public function pesanIndex()
    {
        $messages = ContactMessage::latest()->get();
        return view('admin.pesan.index', compact('messages'));
    }

    public function pesanShow($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        return view('admin.pesan.show', compact('message'));
    }

    public function pesanDestroy($id)
    {
        ContactMessage::destroy($id);
        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil dihapus.');
    }

    // ============ PESANAN ============

    public function pesananIndex()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        return view('admin.pesanan.index', compact('orders'));
    }
}
