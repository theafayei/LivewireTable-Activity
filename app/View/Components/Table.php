<?php

namespace App\Livewire\Users;

use Livewire\Component;

class Table extends Component
{
    public function mount()
    {
        $this->users = \App\Models\User::all();
    }
    public function render()
    {
        return view('livewire.users.table', [
            'users' => \App\Models\User::all(),
        ]);     
    }
}
