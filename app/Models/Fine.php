<?php
// File: app/Models/Fine.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Fine extends Model
{
    protected $fillable = [
        'loan_id', 'jumlah_hari', 'tarif_per_hari', 'total',
        'status', 'tanggal_bayar', 'dibayar_oleh',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibayar_oleh');
    }
    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

}