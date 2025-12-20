<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestType extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'request_name',
        'request_name_en',
    ];

    public function category()
    {
        return $this->belongsTo(RequestCategory::class, 'category_id');
    }

    public function requests()
    {
        return $this->hasMany(Request::class, 'Request_type_id');
    }

    public function details()
    {
        return $this->hasMany(RequestDetail::class, 'Request_type_id');
    }
}
