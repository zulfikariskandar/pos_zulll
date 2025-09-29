<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Product;

class Categories extends Model
{
    protected $table='categories';
    protected $primaryKey = 'categorie_id';
    protected $fillable =['name', 'description'];

    public function product()
    {
        return $this->hasMany(Product::class, 'categorie_id');
    }
}
