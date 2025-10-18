<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    //
    protected $fillable =[
        'department_id',
        'name',
        // 'created_at',
        // 'updated_at',

    ];
    public function department(){
        return $this->belongsTo(Department::class);

    }
    public function employees(){
        return $this->hasMany(Employee::class);
    }
     public function scopeInCompany(){
        return $this->whereHas('department',function($q){
            $q->inCompany();
        });
    }
}
