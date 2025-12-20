<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestDetailValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'Request_Details_id',
        'value_ar',
        'value_en',
    ];

    public function requestDetail()
    {
        return $this->belongsTo(RequestDetail::class, 'Request_Details_id');
    }
}
