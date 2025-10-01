<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InitialBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_balance',
        'online_balance',
        'set_date',
        'user_id',
    ];

    protected $casts = [
        'cash_balance' => 'decimal:2',
        'online_balance' => 'decimal:2',
        'set_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
