<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sepatu;

class SepatuController extends Controller
{
    public function index() {
        return view('sepatu.form');
    }

    public function proses(Request $request) {
        // validate input 
        $request->validate([
            'nama_pembeli' => 'required',
            'no_hp' => 'required',
            'merk' => 'required',
            'ukuran' => 'required',
            'jumlah' => 'required|numeric'
        ]);

        // instansiansi model
        $sepatu = new Sepatu();
        $sepatu->nama_pembeli = $request->nama_pembeli;
        $sepatu->no_hp = $request->no_hp;
        $sepatu->merk = $request->merk;
        $sepatu->ukuran = $request->ukuran;
        $sepatu->jumlah = $request->jumlah;

        // get final total from models
        $harga = $sepatu->getHarga();
        $total = $sepatu->getTotal();

        return view('sepatu.result', compact('sepatu', 'harga', 'total'));
    }
}
