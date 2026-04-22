<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Books extends Model
{
    public function categories(){
        return $this->belongsTo(Categories::class,"category_id");
    }
    protected $fillable = [
        "title",
        "author",
        "publish_year",
        "stock",
        "category_id",

        ];
}
