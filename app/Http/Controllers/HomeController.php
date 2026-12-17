<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman katalog buku dengan fitur pencarian, filter, sorting, dan paginasi.
     */
    public function index(Request $request)
    {
        $buku = Buku::when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%")
                      ->orWhere('penerbit', 'like', "%{$search}%");
                });
            })
            ->when($request->penerbit, function ($query, $penerbit) {
                $query->where('penerbit', $penerbit);
            })
            ->when($request->status, function ($query, $status) {
                if ($status === 'tersedia') {
                    $query->where('stok', '>', 0);
                } elseif ($status === 'habis') {
                    $query->where('stok', '<=', 0);
                }
            })
            ->when($request->sort, function ($query, $sort) {
                if ($sort === 'judul') {
                    $query->orderBy('judul', 'asc');
                } elseif ($sort === 'tahun') {
                    $query->orderBy('tahun_terbit', 'desc');
                } elseif ($sort === 'stok') {
                    $query->orderBy('stok', 'desc');
                } else {
                    $query->latest();
                }
            }, function ($query) {
                $query->latest();
            })
            ->paginate(8)
            ->withQueryString();

        $listPenerbit = Buku::select('penerbit')->distinct()->pluck('penerbit');

        return view('home', compact('buku', 'listPenerbit'));
    }

    /**
     * Menampilkan halaman detail informasi sebuah buku untuk publik/mahasiswa.
     */
    public function show(Buku $buku)
    {
        return view('home_show', compact('buku'));
    }
}