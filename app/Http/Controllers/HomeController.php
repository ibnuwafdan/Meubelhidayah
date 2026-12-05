<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::take(4)->get();
        $heroProducts = Product::whereNotNull('imageUrl')->latest()->take(6)->get();
        return view('home', compact('categories', 'heroProducts'));
    }

    public function katalog(Request $request)
    {
        $categories = Category::all();
        
        $query = Product::with('category');
        
        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Pencarian berdasarkan nama atau deskripsi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Pengurutan
        switch ($request->sort) {
            case 'harga-rendah':
                $query->orderBy('price', 'asc');
                break;
            case 'harga-tinggi':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }
        
        $products = $query->get();
        
        return view('katalog', compact('categories', 'products'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function sendKontak(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
    }

    public function cart()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product.category')->where('user_id', $user->id)->first();
        
        $cartItems = $cart ? $cart->items : collect([]);
        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        
        return view('cart', compact('cartItems', 'total'));
    }

    public function cartAdd(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::user();
        $product = Product::findOrFail($request->product_id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, stok produk ini sudah habis.');
        }

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        
        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($existingItem) {
            // Cek apakah kuantitas baru melebihi stok
            if ($existingItem->quantity >= $product->stock) {
                return back()->with('error', 'Jumlah produk di keranjang sudah mencapai batas stok yang tersedia (' . $product->stock . ' unit).');
            }
            $existingItem->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'quantity' => 1,
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function cartUpdate(Request $request, $id)
    {
        $item = CartItem::with('product')->findOrFail($id);
        
        if ($request->quantity <= 0) {
            $item->delete();
        } else {
            // Pastikan tidak melebihi stok
            $maxQty = $item->product->stock;
            $newQty = min((int) $request->quantity, $maxQty);
            $item->update(['quantity' => $newQty]);

            if ((int) $request->quantity > $maxQty) {
                return redirect()->route('cart')->with('error', 'Kuantitas disesuaikan ke batas stok tersedia: ' . $maxQty . ' unit.');
            }
        }

        return redirect()->route('cart');
    }

    public function cartRemove($id)
    {
        CartItem::destroy($id);
        return redirect()->route('cart');
    }

    public function showProduct($id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        // Dapatkan nomor whatsapp dari pengaturan, atau gunakan default
        $whatsapp = Setting::get('whatsapp', '6287855160288');
        
        return view('produk.show', compact('product', 'whatsapp'));
    }

    public function cartCheckout()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang Anda kosong.');
        }

        $items = $cart->items;
        $total = 0;

        // Susun pesan WhatsApp
        $message = "Halo, saya tertarik memesan produk berikut dari Meubel Hidayah:\n\n";
        foreach ($items as $item) {
            $subtotal = $item->product->price * $item->quantity;
            $total += $subtotal;
            $message .= "- {$item->product->name} (x{$item->quantity}) : Rp " . number_format($subtotal, 0, ',', '.') . "\n";
        }
        $message .= "\n*Total: Rp " . number_format($total, 0, ',', '.') . "*\n\n";
        $message .= "Mohon informasi ketersediaan dan ongkos kirim. Terima kasih!";

        // Simpan order ke database dengan status pending
        $order = Order::create([
            'user_id'           => $user->id,
            'order_number'      => Order::generateOrderNumber(),
            'total'             => $total,
            'whatsapp_message'  => $message,
            'status'            => 'pending',
        ]);

        // Simpan item-item pesanan (snapshot harga saat order)
        foreach ($items as $item) {
            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $item->product_id,
                'product_name'  => $item->product->name,
                'product_price' => $item->product->price,
                'quantity'      => $item->quantity,
                'subtotal'      => $item->product->price * $item->quantity,
            ]);
        }

        // Kosongkan keranjang
        $cart->items()->delete();

        // Redirect ke halaman konfirmasi (bukan langsung ke WA)
        return redirect()->route('order.konfirmasi', $order->id);
    }

    // Halaman konfirmasi setelah checkout — user pilih Konfirmasi atau Batalkan
    public function orderKonfirmasi($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        $whatsapp = Setting::get('whatsapp', '6287855160288');
        $waLink = 'https://api.whatsapp.com/send/?phone=' . $whatsapp . '&text=' . urlencode($order->whatsapp_message);

        return view('order.konfirmasi', compact('order', 'waLink'));
    }

    // User klik tombol "✅ Konfirmasi — Saya sudah deal di WA"
    public function orderSetDikonfirmasi(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending')->findOrFail($id);
        $order->update(['status' => 'dikonfirmasi']);

        return redirect()->route('order.riwayat')->with('success', 'Pesanan #' . $order->order_number . ' berhasil dikonfirmasi!');
    }

    // User klik tombol "❌ Batalkan Pesanan"
    public function orderBatalkan(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending')->findOrFail($id);
        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('order.riwayat')->with('info', 'Pesanan #' . $order->order_number . ' telah dibatalkan.');
    }

    // Riwayat semua pesanan user
    public function orderRiwayat()
    {
        $orders = Order::with('items')->where('user_id', Auth::id())->latest()->get();
        return view('order.riwayat', compact('orders'));
    }
}
