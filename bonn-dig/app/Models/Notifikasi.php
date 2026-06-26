<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $fillable = [
        'user_id',
        'bon_barang_id',
        'judul',
        'pesan',
        'tipe',
        'dibaca',
    ];

    protected $casts = [
        'dibaca' => 'boolean',
    ];

    // Tipe notifikasi constants
    const TIPE_BON_MASUK = 'bon_masuk';
    const TIPE_BON_DISETUJUI_ATASAN = 'bon_disetujui_atasan';
    const TIPE_BON_DISETUJUI_GUDANG = 'bon_disetujui_gudang';
    const TIPE_BON_DITOLAK_ATASAN = 'bon_ditolak_atasan';
    const TIPE_BON_DITOLAK_GUDANG = 'bon_ditolak_gudang';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bonBarang(): BelongsTo
    {
        return $this->belongsTo(BonBarang::class);
    }

    public static function getTipeNotifikasi()
    {
        return [
            self::TIPE_BON_MASUK => 'Bon Masuk',
            self::TIPE_BON_DISETUJUI_ATASAN => 'Bon Disetujui Atasan',
            self::TIPE_BON_DISETUJUI_GUDANG => 'Bon Disetujui Gudang',
            self::TIPE_BON_DITOLAK_ATASAN => 'Bon Ditolak Atasan',
            self::TIPE_BON_DITOLAK_GUDANG => 'Bon Ditolak Gudang',
        ];
    }

    public function scopeUnread($query)
    {
        return $query->where('dibaca', false);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function markAsRead()
    {
        $this->dibaca = true;
        $this->save();
    }
}
