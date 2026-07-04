<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $primaryKey = 'ticket_id';

    public $timestamps = true;

    protected $fillable = [
        'title',
        'description',
        'issue_type',
        'priority',
        'status',
        'created_date',
        'closed_date',
        'parent_id',
        'student_id',
        'department_id'
    ];

    public function parent()
    {
        return $this->belongsTo(ParentModel::class,'parent_id','parent_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class,'student_id','student_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class,'department_id','department_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class,'ticket_id','ticket_id');
    }

    public function assignments()
    {
        return $this->hasMany(TicketAssignment::class,'ticket_id','ticket_id');
    }

    public function statusHistory()
    {
        return $this->hasMany(StatusHistory::class,'ticket_id','ticket_id');
    }
}