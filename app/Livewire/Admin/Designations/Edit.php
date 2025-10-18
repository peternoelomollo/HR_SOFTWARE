<?php

namespace App\Livewire\Admin\Designations;

use Livewire\Component;
use App\Models\Designation;


class Edit extends Component
{
    public $designaton;
    public function rules()
    {
        return [
            'designtion.name'=>'required|string|max:255',
            'designation.department_id'=>'required|exists:department,id',

        ];
    }
    public function mount($id){
        $this->designation = Designation::find($id);
    }
    public function save(){
        $this->validate();
        $this->designation->save();
        session()->flash('success','Designation eddited successfully.');
        return $this->redirectIntended('designtion.index');
    }


    public function render()
    {
        return view('livewire.admin.designations.edit');
    }
}
