<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sepatu extends Model
{
    public $nama_pembeli;
    public $no_hp;
    public $merk;
    public $ukuran;
    public $jumlah;

    public function getHarga() {
        $harga = 0;
        switch ($this->merk) {
            case 'Nike':
                $harga = 375000;
                break;
            case 'Adidas':
                $harga = 300000;
                break;
            case 'Kickers':
                $harga = 250000;
                break;
            case 'Eiger':
                $harga = 275000;
                break;
            case 'Bucherri':
                $harga = 400000;
                break;
        }
        return $harga;
    }

    public function getTotal() {
        return $this->getHarga() * $this->jumlah;
    }
}
