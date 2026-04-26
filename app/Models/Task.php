<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;
    
    // Disable standard timestamps because columns are named differently
    public $timestamps = false;

    protected $fillable = [
        'id',
        'userId',
        'title',
        'description',
        'status',
        'priority',
        'dueDate',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }
}
