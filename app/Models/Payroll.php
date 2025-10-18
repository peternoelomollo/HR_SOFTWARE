<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    //
    protected $fillable =[
        'employee_id',
        // 'month',
        'year',
        'company_id'
        'basic_salary',
        'total_deductions',
        'total_earnings',
        'net_salary',
        
        // 'created_at',
        // 'updated_at',

    ];
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment:class);
    }
    public function getMonthYearAttribute()
    {
        return $this->month.'-'.$this->year;
    }
    public function scopeInCompany($query){
        return $query->whereHas('employee',function($q){
            $q->inCompany();
        });
    }
    public function employee(){
        return $this->belongsTo(Employee::class);
    }
    public function getMonthStringAttribute(){
        return Carbon::parse($this->month_year)->format('F Y');
    }

}
