<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'title', 'author', 'category', 'unit_price', 'description', 'availability_status'];
    
    // A book belongs to a user (creator)
    public function user() {
        return $this->belongsTo(User::class);
    }
}
