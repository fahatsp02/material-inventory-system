<?php

namespace App\Models;
use App\Models\Category;
use App\Models\MaterialTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'category_id', 'opening_balance'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function materialTransactions()
    {
        return $this->hasMany(MaterialTransaction::class);
    }
}
