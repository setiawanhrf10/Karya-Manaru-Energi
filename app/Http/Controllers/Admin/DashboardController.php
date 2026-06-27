<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Article;
use App\Models\Gallery;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts  = Product::count();
        $totalArticles  = Article::count();
        $totalGalleries = Gallery::count();

        return view('admin.dashboard', compact('totalProducts', 'totalArticles', 'totalGalleries'));
    }

    public function exportPdf()
    {
        $products = Product::all();
        $pdf = Pdf::loadView('admin.pdf.laporan', compact('products'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('DataProduk.pdf');
    }
}
