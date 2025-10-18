<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Component;
use App\Models\Department;
use Illuminate\Support\Facades\Session;



class Create extends Component
{
    public $department;

    public function rules()
    {
        return [
            'department.name'=>'required|string|max:255',
        ];
    }
    public function mount(){
        $this->department = new Department();
    }
    public function save(){
        $this->validate();
        $this->department->company_id = session('company_id');
        $this->department->save();
        session()->flash('sucess','Department created successfully.');
        return $this->redirectIntended('departments.index');
    }
    public function render()
    {
        return view('livewire.admin.contracts.create');
    }
}
