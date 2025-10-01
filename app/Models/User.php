<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\InitialBalance;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function initialBalance(): HasOne
    {
        return $this->hasOne(InitialBalance::class);
    }

    // Helper methods for balance calculations
    public function getTotalIncomeForDate($date, $paymentMethod = null)
    {
        $query = $this->transactions()
            ->income()
            ->whereDate('transaction_date', $date);

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        return $query->sum('amount');
    }

    public function getTotalExpenseForDate($date, $paymentMethod = null)
    {
        $query = $this->transactions()
            ->expense()
            ->whereDate('transaction_date', $date);

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        return $query->sum('amount');
    }
}
