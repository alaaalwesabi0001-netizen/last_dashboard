<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'Request_Status_type_id',
        'Request_type_id',
        'stats',
    ];

    protected $casts = [
        'stats' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function status()
    {
        return $this->belongsTo(RequestStatusType::class, 'Request_Status_type_id');
    }

    public function requestType()
    {
        return $this->belongsTo(RequestType::class, 'Request_type_id');
    }

    public function detailValues()
    {
        return $this->hasMany(RequestDetailValue::class, 'Request_Details_id');
    }
}
