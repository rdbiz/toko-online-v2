<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function galleryProduct()
    {
        // v1
        // return $this->hasMany('App\Models\ProductGallery');

        // v2 hasMany format(related(child_table), foreign_key(child_table),local_key(tabel saat ini))
        return $this->hasMany(GalleryProduct::class, 'product_id', 'id');
    }

    public function user()
    {
        // hasOne format(related, local_key, foreign_key)
        // salah
        // return $this->hasOne(User::class, 'id', 'user_id');

        // belongsTo format(related table, foreign_key model saat ini, owner_key tabel tujuan)
        return $this->belongsTo(User::class, 'user_id','id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id','id');
    }
}
