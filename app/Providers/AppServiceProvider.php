<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\View\Components\Layout\Guest as GuestLayout;
use App\View\Components\Layout\PublicLayout;
use App\View\Components\Layout\Admin as AdminLayout;
use App\View\Components\Layout\Seller as SellerLayout;
use App\View\Components\Ui\Button;
use App\View\Components\Ui\Card;
use App\View\Components\Ui\Modal;
use App\View\Components\Ui\Table;
use App\View\Components\Ui\Tabs;
use App\View\Components\Ui\Input;
use App\View\Components\Ui\Select;
use App\View\Components\Ui\Badge;
use App\View\Components\Ui\Alert;
use App\View\Components\Navigation\SidebarAdmin;
use App\View\Components\Navigation\SidebarAdminItem;
use App\View\Components\Navigation\SidebarAdminHeader;
use App\View\Components\Navigation\SidebarSellerItem;
use App\View\Components\Navigation\BottomNavItem;
use App\View\Components\Icons\Icon;
use App\View\Components\Ui\Card as UiCard;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::component('layout.guest', GuestLayout::class);
        Blade::component('layout.public', PublicLayout::class);
        Blade::component('layout.admin', AdminLayout::class);
        Blade::component('layout.seller', SellerLayout::class);

        Blade::component('ui.button', Button::class);
        Blade::component('ui.card', UiCard::class);
        Blade::component('card', \App\View\Components\Card::class);
        Blade::component('ui.modal', Modal::class);
        Blade::component('ui.table', Table::class);
        Blade::component('ui.tabs', Tabs::class);
        Blade::component('ui.input', Input::class);
        Blade::component('ui.select', Select::class);
        Blade::component('ui.badge', Badge::class);
        Blade::component('ui.alert', Alert::class);

        Blade::component('navigation.sidebar-admin', SidebarAdmin::class);
        Blade::component('navigation.sidebar-admin-item', SidebarAdminItem::class);
        Blade::component('navigation.sidebar-admin-header', SidebarAdminHeader::class);
        Blade::component('navigation.sidebar-seller-item', SidebarSellerItem::class);
        Blade::component('navigation.bottom-nav-item', BottomNavItem::class);

        Blade::component('icon', Icon::class);
        Blade::component('card', \App\View\Components\Card::class);
    }
}
