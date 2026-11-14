<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public array $links = [];

    /**
     * Create a new component instance using property promotion.
     */
    public function __construct(array $links = [])
    {
        // If links were passed manually, use them. Otherwise, generate them automatically!
        $this->links = !empty($links) ? $links : $this->generateAutomatedLinks();
    }

    /**
     * Auto-generate breadcrumbs from standard Laravel resource route names.
     */
    protected function generateAutomatedLinks(): array
    {
        $routeName = Route::currentRouteName();
        if (!$routeName) {
            return [];
        }

        $links = [];
        $parts = explode('.', $routeName); // e.g., ['departments', 'create']
        $runningRoute = '';

        foreach ($parts as $index => $part) {
            $runningRoute = $runningRoute ? "{$runningRoute}.{$part}" : $part;
            
            // Skip the standard layout action wrapper index string
            // if ($part === 'index') {
            //     continue;
            // }

            // Clean up the text label (e.g., 'departments' -> 'Departments')
            $label = match ($part) {
                'index'  => __('List'),
                'create' => __('Create'),
                'edit'   => __('Edit'),
                'show'   => __('View'),
                default  => Str::headline($part),
            };

            // Build structural target route paths
            if ($index === count($parts) - 1) {
                // The last active item shouldn't have a link (it's the current page)
                $links[$label] = null;
            } else {
                // If a standard index route exists for this segment, link to it
                $indexRoute = "{$runningRoute}.index";
                $links[$label] = Route::has($indexRoute) ? route($indexRoute) : (Route::has($runningRoute) ? route($runningRoute) : null);
            }
        }

        return $links;
    }

    public function render(): View|Closure|string
    {
        return view('components.breadcrumb');
    }
}
