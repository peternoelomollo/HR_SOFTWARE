<?php

namespace App\Livewire\Admin\Departments;

use Illuminate\Support\Facades\Storage;
use App\Models\Department;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\WithFileUploads;
use Livewire\WithSorting;
use Livewire\Component;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
     
    public function delete($id)
    {
        $departments=Department::find($id);
        // if ($company->logo){
        //     Storage::disk('public')->delete($company->logo); 
        // }
        $company->delete();
        session()->flash('message','department deleted successfully.');

    }
    
    public function render()
    {
        return view('livewire.admin.departments.index',
    [
        // 'departments' => Department::latest()->paginte(10),

    ]);
    }
}
