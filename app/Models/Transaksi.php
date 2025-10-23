<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * Atribut yang bisa diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'total',
    ];

    /**
     * Relasi ke model User.
     *
     * Setiap transaksi dimiliki oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Produk.
     *
     * Setiap transaksi berhubungan dengan satu produk.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
