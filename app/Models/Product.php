<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $timestamps = true;
    public $incrementing = true;
    protected $fillable = ['name', 'price', 'description', 'image_uri', 'category_id', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
