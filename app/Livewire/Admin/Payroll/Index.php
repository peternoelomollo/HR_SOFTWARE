<?php

namespace App\Livewire\Admin\Payroll;



use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Component;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Contracts;
use App\Models\Salary;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Expr\Cast\Object_;



class Index extends Component
{
    // use WithPagination, WithoutUrlPagination;

    // public $monthYear;
    
    // public function rules(){
    //     return [
    //         'monthYear'=>'required',
    //     ];
    // }
    // public function generatePayroll(){
    //     $this->validate();
    //     $date = Carbon::parse($this->monthYear);
    //     if (Payroll::inCompany()->where('month' , $date->format('m'))->where('year',$date->format('Y'))->exists()){
    //        throw ValidationException::withMassages(['monthYear'=>' Payroll generated for this month '. ]);
    //     }
    //     else{
    //         $payroll = new Payroll(){
    //         $payroll->month = $date->format('m');
    //         $payroll->year = $date->format('Y');
    //         $payroll->company_id = Auth::user()->company_id;
    //         $payroll->created_by = Auth::id();
    //         $payroll->save();
    //         foreach(Employee::inCompany()->get() as $employee){
    //             $contract = $employees->getActiveContract($date->startOfMonth()->toDateString(),$date->endOfMonth()->toDateString());
    //             $payroll->employees()->attach($employee-id,['basic_salary'=>$employee->basic_salary]);
    //         }
    //       }
    //       session()->flash('success','Payroll generated successfully .');
    //     }
    // }

    // public function updatePayroll($id){
    //     $payroll = Payroll::inCompany()->find($id);
    //     $payroll->salaries->delete();
    //     foreach(Employee::inCompany()->get() as $employee){
    //         $contract =$employee->getActiveContract($payroll->year.'-'.$payroll->month.'01',$payroll->year.'-'.$payroll->month.'-01')
    //         if($contract){
    //             $payroll->salaries()->create([
    //                 'empolyee_id' => $employee->id,
    //                 'gross_salary'=>$contract->getTotalEarnings($date->format('y-m')),
    //             ]);
    //         }
    //     }
    //     session()->flash('success','payroll updated sucessfully.');
    // }

    

    // public function render()
    // {
    //     return view( 'livewire.admin.payroll.index',[
    //         'payrolls' => Payroll::inCompany()->orderBy('year','desc')->orderBy('month','desc')->paginate(perPage:10),
    //     ]);
    // }
  
    
}
