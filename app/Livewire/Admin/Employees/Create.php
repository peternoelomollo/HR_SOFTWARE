<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use App\Models\Employees;
use App\Models\Designation;


class Create extends Component
{
    public $employee;

    public $department_id;

    public function rules(){
        return[
            'employee.name' => 'required|string|max:255',
            'employee.email' => 'required|email|max:255',
            'employee.phone' => 'required|string|max:255',
            'employee.address' => 'required|string|max:255',
            'employee.designation_id' => 'required|exists:designations,id',
        ];
    }
    public function mount(){
        $this->employee = new Employees();
    }
    public function save(){
        $this->validate();
        $this->employee->save();
        session()->flash('success','Empolyee created successfully.');
        return $this->redirectIntended('employees.index');
    }

    public function render()
    {
        // $designations = Designation::inCompany()->where('department_id',$this->department_id)->get();
        return view('livewire.admin.employees.create',[
            // 'designations' => $designations,
            // 'departments' => Department::inCompany()->get(),
        ]);
    }
}
