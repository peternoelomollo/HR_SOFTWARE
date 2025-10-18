<?php

namespace App\Livewire\Admin\Designations;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\Designation;
use Illuminate\Support\Facades\Session;


class Index extends Component
{
    use WithPagination,WithoutUrlPagination;

    public function delete($id)
    {
        $designation = Designation::find($id);
        if ($designation) {
            $designation->delete();
            session()->flash('success', 'Designation deleted successfully.');
        } else {
            session()->flash('error', 'Designation not found.');
        }
    }

    public function render()
    {
        return view('livewire.admin.designations.index');
    }
}
