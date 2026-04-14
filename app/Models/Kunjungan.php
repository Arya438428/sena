<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    protected $fillable = [
        'kode_booking',
        'nama',
        'hp',
        'email',
        'tanggal_kunjungan',
        'harga',
        'bukti_pembayaran',
        'status'
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public static function generateKodeBooking()
    {
        $prefix = 'MB';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 4));
        return $prefix . $date . $random;
    }
}