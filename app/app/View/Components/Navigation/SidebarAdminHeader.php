<?php

namespace App\View\Components\Navigation;

use Illuminate\View\Component;

class SidebarAdminHeader extends Component
{
    public string $title;

    public function __construct(string $title = 'Kopi Miring')
    {
        $this->title = $title;
    }

    public function render()
    {
        return view('components.navigation.sidebar-admin-header');
    }
}
