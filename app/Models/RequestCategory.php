<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestCategory extends Model
{
    use HasFactory;

    protected $table = 'request_categorys';

    protected $fillable = [
        'Request_type',
        'Request_type_en',
    ];

    public function requestTypes()
    {
        return $this->hasMany(RequestType::class, 'category_id');
    }
}
