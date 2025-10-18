<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contracts extends Model
{
    //
   public function employee(){
       return $this->belongsTo(Employee::class);
   }  
   public function scopeInCompany($query){
       return $query->whereHas('employee',function($q){
           $q->inCompany();
       });
   }
   public function getDuration(){
         return Carbon::parse($this->start_date)->diffForHumans(Carbon::parse($this->end_date));
   }
   public function scopeSearchByEmployee($query,$name){
         return $query->whereHas('employee',function($q) use ($name){
              $q->searchByName($name);
         });
   }
   
         public function getTotalEarnings($month,$year){
            return $this->whereYear('start_date',$year)
                        ->whereMonth('start_date',$month)
                        ->sum('salary');
         }
   
}
