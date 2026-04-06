<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;


class InformasiLowongan extends Model
{
    use HasFactory, Searchable, SoftDeletes;
    protected $table = 'informasi_lowongans';

    protected $fillable = [
        'pemberi_informasi_id',
        'judul_lowongan',
        'perusahaan',
        'salary',
        'jenis_lowongan',
        'pendidikan',
        'pengalaman',
        'keterampilan',
        'jenis_kelamin',
        'bidang',
        'jurusan',
        'deskripsi',
        'verifikasi',
        'status_lowongan',
        'tgl_buka',
        'tgl_tutup',
        'lokasi',
        'foto_lowongan',
    ];

    public function lamars()
    {
        return $this->hasMany(Lamar::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'pemberi_informasi_id', 'id_user');
    }

    public function toSearchableArray()
    {
        return [
            'judul_lowongan'     => $this->judul_lowongan,
        ];
    }

    public function getFotoUrlAttribute()
    {
        $path = public_path('storage/informasi-lowongan/'.$this->foto_lowongan);

        return file_exists($path)
            ? asset('storage/informasi-lowongan/'.$this->foto_lowongan)
            : asset('storage/informasi-lowongan/default/default.jpg');
    }
}
