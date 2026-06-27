<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Article;
use App\Models\Contact;

class PageController extends Controller
{
    public function home() {
        $products = Product::limit(3)->get();
        $articles = Article::latest()->limit(3)->get();
        return view('pages.home', compact('products', 'articles'));
    }

    public function about() {
        return view('pages.about');
    }

    public function products()
{
    $products   = \App\Models\Product::latest()->paginate(6);
    $categories = \App\Models\Product::select('category')->distinct()->get();
    return view('pages.products', compact('products', 'categories'));
}

    public function news() {
        $articles = Article::latest()->get();
        return view('pages.news', compact('articles'));
    }

    public function newsDetail($id) {
        $article = Article::findOrFail($id);
        return view('pages.news-detail', compact('article'));
    }

    public function contact() {
        return view('pages.contact');
    }

    public function sendContact(Request $request) {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        Contact::create($request->only(['name', 'email', 'phone', 'message']));

        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
    }

    // ✅ Tambahkan function baru untuk simpan produk + gambar
    public function storeProduct(Request $request) {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name'        => $request->name,
            'category'    => $request->category,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }
}
