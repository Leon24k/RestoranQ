<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'name', 'phone', 'date', 'time', 'party_size', 'table_id', 'status'
    ];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}
