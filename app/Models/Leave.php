<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
     protected $table = 'leaves';// database table name here

    protected $fillable = ['employee_id', 'from_date', 'to_date', 'reason', 'status']; // database table related fields in this fillable array


// Associated leave relation with the leaves table
public function employee() {
    return $this->belongsTo(Employee::class);
}

}