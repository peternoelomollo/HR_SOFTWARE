<?php

namespace App\Livewire\Admin\Payroll;

use Livewire\Component;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;
use App\Models\Salary;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;



class Show extends Component
{
    public $payroll;
    public function mount($id){
        $this->payroll = Payroll::inCompany()->find($id);
    }

    public function generatePayslip($id){
        $salary = Salary::find($id);
        $pdf = Pdf::loadView('pdf.payslip',['salary'=>$salary]);
        $pdf->setPaper(array(0,0,400.00,1500.00),'portrait');
        $filepath = storage_path(Str::slug($salary->employee->name) .'-payslip.pdf');
        $pdf->save($filepath);
        return response()->download($filepath)->deleteFileAfterSend(shouldDelete:true);

    }
    public function render()
    {
        return view('livewire.admin.payroll.show');
    }
}
