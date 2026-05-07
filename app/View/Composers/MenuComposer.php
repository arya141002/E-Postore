<?php

namespace App\View\Composers;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MenuComposer
{
    public function compose(View $view)
    {
        $menus = Menu::query()->orderBy('order');

        $user = Auth::user();
        if ($user && $user->role === 'cashier') {
            $menus->whereNotIn('route_name', [
                'menus.index',
                'user_management',
                'system_management',
            ]);
        }

        $menus = $menus->get();
        
        $view->with('sidebarMenus', $menus);
    }
}
