<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\User;

class debtRecord extends Model
{
    use HasFactory;

    protected $table = 'debt_records';
    protected $fillable = [
        'money_placing_id',
        'amount',
        'status',
        'nama_pemberi_hutang',
        'keterangan',
        'tanggal_hutang',
        'tanggal_rencana_bayar',
    ];

    protected $casts = [
        'tanggal_hutang' => 'date',
        'tanggal_rencana_bayar' => 'date',
        'amount' => 'float',
    ];

    public function moneyPlacing(){
        return $this->belongsTo(moneyPlacingModel::class, 'money_placing_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
