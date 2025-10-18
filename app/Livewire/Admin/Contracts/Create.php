<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use App\Models\Contracts;
use App\Models\Employees;



class Create extends Component
{

    public $contract;
    public $search = '';
    public $departmet_id;
    

    public function rules(){
        return[
            'contract.employee_id'=>'required',
            'contract.department_id'=>'required',
            'contract.designation_id'=>'required',
            'contract.rate_type'=>'required|numeric',
            'contract.start_date'=>'required|date',
            'contract.end_date'=>'required|date|after:contract.start_date',
            'contract.salary'=>'required|numeric',
        ];
    }

    public function mount(){
        $this->contract = new Contracts();
    }

    public function selectEmployee($id){
        $this->contract->employee_id = $id;
        $this->search = $this->contract->employee->name;
    }

    public function save(){
        $this->validate();
        // $this->contract->company_id = session('company_id');
        $this->contract->save();
        session()->flash('success','Contract created successfully.');

        return $this->redirectintended(route('contracts.index'));
    }
    public function render()
    {
    //  $empolyees = Employees::inCompany()->searchByName($this->search)->get();
    //  $departments = Department::inCompany()->get();
    //  $designations =$this->department_id ? Department::find($this->department_id)->designations:collect();
      return view('livewire.admin.contracts.create',[
        // 'employees'=>$empolyees,
        // 'departments'=>$departments,
        // 'designations'=>$designations,
    
    ]);
    }
    
}
