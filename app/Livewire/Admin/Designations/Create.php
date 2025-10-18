<?php

namespace App\Livewire\Admin\Designations;

use Livewire\Component;
use App\Models\Designation;

class Create extends Component
{
    public $designation;
    public function rules(){
        return[
            'designation.name'=>'required|string|max:255|unique:designations',
            'designation.department_id'=>'required|exists:department,id',

        ];
    }
    public function mount(){
        $this->designation = new Designation();
    }
    public function save(){
        $this->validate();
        $this->designation->save();
        session()->flash('success','Designation created Sucessfully,');
        return $this->redirectIntended('designation.index');
    }
    public function render()
    {
        return view('livewire.admin.designations.create');
        
    }
}
