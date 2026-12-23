<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crews extends Model
{
    // buatkan model
    use HasFactory;
    protected $table = "Crews";
    protected $primaryKey = 'crew_id';
    // primary key bertipe integer auto-increment
    public $incrementing = true;
    protected $keyType = 'int';
    
    // kolom yang boleh diisi secara massal
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'username',
        'number_phone',
        'identity_file_path',
    ];

    public $timestamps = true;
    // Casting tipe data kolom (opsional, menyesuaikan kebutuhan)
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
