<?php

namespace App\Livewire;

use Livewire\Component;


class UserTable extends Component
{
    public function render()
    {
        $users = \App\Models\User::all();
        return view('livewire.user-table', ['users' => $users]);
    }
}
?>
