<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ParentModel;
use App\Models\Ticket;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $primaryKey = 'student_id';

    protected $fillable = [
        'name',
        'class',
        'section',
        'roll_no',
        'parent_id'
    ];

    public function parent()
    {
        return $this->belongsTo(ParentModel::class, 'parent_id', 'parent_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'student_id', 'student_id');
    }
}