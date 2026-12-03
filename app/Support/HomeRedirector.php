<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class HomeRedirector
{
    // public static function for(?User $user): string
    // {
    //     if (!$user) {
    //         return route('login');
    //     }

    //     foreach (config('sidebar', []) as $item) {
    //         if (empty($item['permission']) || empty($item['route'])) {
    //             continue;
    //         }

    //         if (!$user->can($item['permission'])) {
    //             continue;
    //         }

    //         if (!Route::has($item['route'])) {
    //             continue;
    //         }

    //         return route($item['route']);
    //     }

    //     return redirect('/');
    // }

    public static function for(?User $user): string
    {
        if (!$user) {
            return route('login');
        }

        foreach (config('sidebar', []) as $item) {
            $permission = trim($item['permission'] ?? '');
            $routeName = trim($item['route'] ?? '');

            \Log::info('HomeRedirector checking', [
                'permission' => $permission,
                'route' => $routeName,
                'can' => $user->can($permission),
                'has_route' => Route::has($routeName),
                'raw_route_hex' => bin2hex($item['route'] ?? ''),  // ← សំខាន់!
            ]);

            if ($permission === '' || $routeName === '') {
                continue;
            }
            if (!$user->can($permission)) {
                continue;
            }
            if (!Route::has($routeName)) {
                continue;
            }

            $url = trim(route($routeName));
            \Log::info('HomeRedirector redirecting', ['url' => $url, 'url_hex' => bin2hex($url)]);

            return $url;
        }

        return redirect('/');
    }
}
