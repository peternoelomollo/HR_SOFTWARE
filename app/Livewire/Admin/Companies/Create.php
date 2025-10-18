<?php

namespace App\Livewire\Admin\Companies;

use App\Models\Company;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;



class Create extends Component
{
    use WithFileUploads;
     
    public $company;
    public $name;
    public $email;
    public $logo;
    public $website;
    public function rules()
    {
        return [
            'company.name' => 'required|string|max:255',
            'company.email' => 'required|email|max:255|unique:companies,email',
            'company.website' => 'nullable|url|max:255',
            'company.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function mount()
    {
        $this->company = new Company();

    }

    public function save()
    {
        $this->validate();
        if($this->logo){
          
            
        $this->company->logo = $this->logo->store('logos', 'public');
 
        };

        $this->company->save();
        session()->flash('success', 'Company created successfully.');
        return $this->redirectIntended(route('companies.index'));
    }
    public function render()
    {
        return view('livewire.admin.companies.create ');
    }


}