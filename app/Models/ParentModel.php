<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $primaryKey = 'parent_id';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id', 'parent_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'parent_id', 'parent_id');
    }
}