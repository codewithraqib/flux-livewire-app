<?php

namespace App\Livewire\Layout;

use Livewire\Component;

class Sidebar extends Component
{
    public $mobile = false;

    public function mount($mobile = false)
    {
        $this->mobile = $mobile;
    }

    public function getNavigationItems()
    {
        return [
            [
                'name' => 'Dashboard',
                'href' => route('dashboard'),
                'icon' => 'home',
                'current' => request()->routeIs('dashboard'),
            ],
            [
                'name' => 'Analytics',
                'href' => route('analytics'),
                'icon' => 'chart-bar',
                'current' => request()->routeIs('analytics'),
            ],
            [
                'name' => 'Users',
                'href' => route('users.index'),
                'icon' => 'users',
                'current' => request()->routeIs('users.*'),
            ],
            [
                'name' => 'Projects',
                'href' => route('projects.index'),
                'icon' => 'folder',
                'current' => request()->routeIs('projects.*'),
            ],
            [
                'name' => 'Tasks',
                'href' => route('tasks.index'),
                'icon' => 'clipboard-list',
                'current' => request()->routeIs('tasks.*'),
            ],
            [
                'name' => 'Reports',
                'href' => route('reports.index'),
                'icon' => 'document-report',
                'current' => request()->routeIs('reports.*'),
            ],
            [
                'name' => 'Settings',
                'href' => route('settings'),
                'icon' => 'cog',
                'current' => request()->routeIs('settings'),
            ],
        ];
    }

    public function render()
    {
        return view('livewire.layout.sidebar', [
            'navigationItems' => $this->getNavigationItems(),
        ]);
    }
}
