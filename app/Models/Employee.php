<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';// database table name here

    protected $fillable = ['name', 'email', 'phone', 'department']; // database table related fields in this fillable array


// Associated employee relation with the leaves table
    public function leaves() {
        return $this->hasMany(Leave::class);
}
}
