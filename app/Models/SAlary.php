<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SAlary extends Model
{
    //
    protected $fillable =[
        'employee_id',
        'payroll_id',
        'gross_salary'
        'amount',
        'month',
        'year',
        // 'created_at',
        // 'updated_at',

    ];
    public function employee(){
        return $this->belongsTo(Employee::class);
}

public function payroll(){
        return $this->belongsTo(Payroll::class);
    }
    public function scopeInCompany($query){
        return $query->whereHas('employee',function($q){
            $q->inCompany();
        });
    }
    public function scopeSearchByEmployee($query,$name){
          return $query->whereHas('employee',function($q) use ($name){
               $q->searchByName($name);
          });
    }
}
