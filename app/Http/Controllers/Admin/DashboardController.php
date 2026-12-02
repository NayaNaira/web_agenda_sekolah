<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $cards = [];
        foreach (config('crud') as $key => $cfg) {
            $cards[] = [
                'key' => $key,
                'title' => $cfg['title'],
                'group' => $cfg['group'],
                'total' => $cfg['model']::count(),
            ];
        }

        return view('admin.dashboard', ['cards' => collect($cards)->groupBy('group')]);
    }
}
