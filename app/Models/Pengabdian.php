<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Pengabdian extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'pengabdian';

    protected $fillable = [
        'dosen_id',
        'judul',
        'tahun',
        'lokasi',
        'skema',
        'ketua',
        'anggota',
        'deskripsi',
        'link_dokumentasi',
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
