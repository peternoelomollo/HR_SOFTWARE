<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use App\Models\Department;


class Index extends Component
{

    use WithPagination, WithoutUrlPagination;

    public $search = '';
    public function delete($id){
        Contract::find($id)->delete();
        session()->flash('sucess','Contrat deleted successfully.');
    }


    public function render()
    {
        return view('livewire.admin.contracts.index',[
            // 'contracts'=>Contract::inCompany()->searchByEmployee($this->search)->paginate(10),

        ]);
    }
}
