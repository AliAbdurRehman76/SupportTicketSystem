<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketAssignment extends Model
{
    use HasFactory;

    protected $table = 'ticket_assignments';

    protected $primaryKey = 'assignment_id';

    public $timestamps = true;

    protected $fillable = [
        'ticket_id',
        'staff_id',
        'assigned_date'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class,'ticket_id','ticket_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class,'staff_id','staff_id');
    }
}