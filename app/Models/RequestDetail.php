<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'Request_type_id',
        'request_name',
        'request_name_en',
        'selected',
        'selected_en',
    ];

    public function requestType()
    {
        return $this->belongsTo(RequestType::class, 'Request_type_id');
    }

    public function values()
    {
        return $this->hasMany(RequestDetailValue::class, 'Request_Details_id');
    }
}
