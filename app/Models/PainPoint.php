<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PainPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'pain_point',
        'interaction_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'interaction_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
