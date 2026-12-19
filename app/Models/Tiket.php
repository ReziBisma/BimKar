<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'tipe_tiket_id',
        'harga',
        'stok',
    ];

    // selalu ikut dimuat supaya tidak N+1 saat menampilkan nama tipe
    protected $with = ['tipeTiket'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function tipeTiket()
    {
        return $this->belongsTo(TipeTiket::class);
    }

    // $tiket->tipe => nama tipe tiket (kompatibel dengan view lama)
    protected function tipe(): Attribute
    {
        return Attribute::get(fn () => $this->tipeTiket?->nama);
    }

    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'detail_orders')
            ->withPivot('jumlah', 'subtotal_harga');
    }
}