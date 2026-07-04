<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $primaryKey = 'staff_id';

    protected $fillable = [
        'name',
        'role',
        'email',
        'department_id'
    ];

    // Staff belongs to one Department
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    // Staff can have many ticket assignments
    public function ticketAssignments()
    {
        return $this->hasMany(TicketAssignment::class, 'staff_id', 'staff_id');
    }
}