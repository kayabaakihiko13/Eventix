<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promos extends Model
{
    use HasFactory;

    protected $table = 'promos';

    protected $primaryKey = 'promo_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'kode_promo',
        'nama',
        'diskon',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'diskon' => 'integer',
            'status' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transactions::class, 'promo_id', 'promo_id');
    }
}
