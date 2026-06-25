<?php

namespace App\View\Components\Navigation;

use Illuminate\View\Component;

class SidebarAdminItem extends Component
{
    public bool $active;

    public function __construct(bool $active = false)
    {
        $this->active = $active;
    }

    public function render()
    {
        return view('components.navigation.sidebar-admin-item');
    }
}
