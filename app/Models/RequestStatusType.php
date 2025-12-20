<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestStatusType extends Model
{
    use HasFactory;

    protected $fillable = [
        'status_name',
        'status_name_en',
    ];

    public function requests()
    {
        return $this->hasMany(Request::class, 'Request_Status_type_id');
    }
}
