<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PengalihanLaporan extends Model
{
    protected $table = 'pengalihan_laporan';

    protected $primaryKey = 'id_pengalihan';

    protected $fillable = [
        'laporan_id',
        'history_id',
        'unit_asal_id',
        'kategori_asal_id',
        'sub_kategori_asal_id',
        'unit_tujuan_id',
        'kategori_tujuan_id',
        'sub_kategori_tujuan_id',
        'unit_disetujui_id',
        'kategori_disetujui_id',
        'sub_kategori_disetujui_id',
        'diajukan_oleh',
        'alasan_pengalihan',
        'status',
        'diproses_oleh',
        'catatan_admin',
        'diproses_at',
    ];

    protected $casts = [
        'diproses_at' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id', 'id_laporan');
    }

    public function historyLaporan()
    {
        return $this->belongsTo(HistoryLaporan::class, 'history_id', 'id_history');
    }

    public function unitAsal()
    {
        return $this->belongsTo(Unit::class, 'unit_asal_id', 'id_unit');
    }

    public function kategoriAsal()
    {
        return $this->belongsTo(Kategori::class, 'kategori_asal_id', 'id_kategori');
    }

    public function subKategoriAsal()
    {
        return $this->belongsTo(SubKategori::class, 'sub_kategori_asal_id', 'id_sub');
    }

    public function unitTujuan()
    {
        return $this->belongsTo(Unit::class, 'unit_tujuan_id', 'id_unit');
    }

    public function kategoriTujuan()
    {
        return $this->belongsTo(Kategori::class, 'kategori_tujuan_id', 'id_kategori');
    }

    public function subKategoriTujuan()
    {
        return $this->belongsTo(SubKategori::class, 'sub_kategori_tujuan_id', 'id_sub');
    }

    public function unitDisetujui()
    {
        return $this->belongsTo(Unit::class, 'unit_disetujui_id', 'id_unit');
    }

    public function kategoriDisetujui()
    {
        return $this->belongsTo(Kategori::class, 'kategori_disetujui_id', 'id_kategori');
    }

    public function subKategoriDisetujui()
    {
        return $this->belongsTo(SubKategori::class, 'sub_kategori_disetujui_id', 'id_sub');
    }

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'diajukan_oleh', 'id');
    }

    public function pemroses()
    {
        return $this->belongsTo(User::class, 'diproses_oleh', 'id');
    }
}
