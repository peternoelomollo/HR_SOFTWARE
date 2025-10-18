<?php

namespace App\Livewire\Admin\Companies;

use Illuminate\Support\Facades\Storage;
use App\Models\Company;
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
        $company=Company::find($id);
        if ($company->logo){
            Storage::disk('public')->delete($company->logo); 
        }
        $company->delete();
        session()->flash('message','company deleted successfully.');

    }
    
    public function render()
    {
        return view('livewire.admin.companies.index',
    [
        // 'companies' => Company::latest()->paginte(10),

    ]);
    }
}
