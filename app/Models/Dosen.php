<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Dosen extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'dosen';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nama',
        'nidn',
        'prodi_id',
        'email',
        'foto',
        'google_scholar_id',
        'sinta_id',
        'no_hp',
        'alamat',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }

    /**
     * Relasi ke Penelitian.
     */
    public function penelitian()
    {
        return $this->hasMany(Penelitian::class, 'dosen_id');
    }

    /**
     * Relasi ke Pengabdian.
     */
    public function pengabdian()
    {
        return $this->hasMany(Pengabdian::class, 'dosen_id');
    }
}
