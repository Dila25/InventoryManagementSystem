<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category', 'quantity', 'company_id', 'description'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
