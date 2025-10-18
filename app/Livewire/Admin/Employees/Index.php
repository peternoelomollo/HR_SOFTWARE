<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\Employees;


class Index extends Component
{
    use WithPagination,WithoutUrlPagination;

    public function delete($id){
        Employees::find($id)->delete();
        session()->flash('success','Employee deleted sucessfully,');
    }


    public function render()
    {
        return view('livewire.admin.employees.index',[
            // 'employees' => Employees::inCompany()->paginate(10)
        ]);
    }
}
