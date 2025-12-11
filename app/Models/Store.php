<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $table = 'store';

    protected $fillable = ['store_name'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
