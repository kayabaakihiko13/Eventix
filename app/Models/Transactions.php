<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transactions extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $primaryKey = 'transaction_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'ticket_id',
        'promo_id',
        'kode_booking',
        'tanggal_pemesanan',
        'jumlah_tiket',
        'harga_satuan',
        'subtotal',
        'diskon',
        'total_bayar',
        'asal_universitas',
        'nomor_mahasiswa',
        'bukti_pembayaran',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemesanan' => 'date',
            'jumlah_tiket' => 'integer',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
            'diskon' => 'integer',
            'total_bayar' => 'integer',
            'status' => TransactionStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Tickets::class, 'ticket_id', 'ticket_id');
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promos::class, 'promo_id', 'promo_id');
    }
}
