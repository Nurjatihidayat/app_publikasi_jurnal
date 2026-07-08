<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Penelitian extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'penelitian';

    protected $fillable = [
        'dosen_id',
        'judul',
        'tahun',
        'jenis_publikasi',
        'nama_jurnal',
        'penulis',
        'abstrak',
        'kata_kunci',
        'link_publikasi',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable();
    }

    /**
     * Relasi balik ke Dosen.
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
