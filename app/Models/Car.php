<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Car extends Model {
    protected $fillable = ['plate', 'model', 'user_id'];

    public function user() {
        return $this->belongsTo(User::class); 
    }
}