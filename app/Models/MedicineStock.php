<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineStock extends Model
{
    use HasFactory;

    protected $table = 'medicine_stocks';

    protected $fillable = [
        'medicine_id',
        'type',
        'quantity',
        'date',
        'description',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
