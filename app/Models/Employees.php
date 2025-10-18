<?php

namespace App\Models;
use App\Models\Designation;
use App\Models\Salary;
use App\Models\Payment;

use Illuminate\Database\Eloquent\Model;

class Employees extends Model
{
    //
    protected $fillable =[
        'designation_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        // 'created_at',
        // 'updated_at',

    ];
    public function designation(){
        return $this->belongsTo(Designation::class);
    }
    public function department(){
        return $this->throughDesignation()->department();
    }
    public function company(){
        return $this->designation->department->company();
    }
    public function scopeInCompany($query){
            return $query->whereHas('designation',function($q){
                $q->inCompany();
            });
        }
    public function getNameAttribute(){
        return $this->first_name.' '.$this->last_name;
    }
    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }


    public function contracts(){
    return $this->hasMany(Contract::class);
    }

   public function scopeSearchByName($query,$name){
    return $query->where('first_name','like',"%$name%")
                 ->orWhere('last_name','like',"%$name%");
   }


}