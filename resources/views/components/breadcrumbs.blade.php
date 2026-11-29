@php
    $routeName = Route::currentRouteName();
    $segments = [];

    if ($routeName) {
        // Split the route name (e.g., 'admin.departments.create' into ['admin', 'departments', 'create'])
        $parts = explode('.', $routeName);
        $runningRoute = '';

        foreach ($parts as $index => $part) {
            // Rebuild the route name step-by-step to see if it exists
            $runningRoute = $runningRoute ? "{$runningRoute}.{$part}" : $part;
            
            // Check if it's the index action so we can match standard resource naming rules
            $targetRoute = Route::has("{$runningRoute}.index") ? "{$runningRoute}.index" : (Route::has($runningRoute) ? $runningRoute : null);
            
            // Skip naming layout wrappers (like 'admin' group prefixes if they aren't real routes)
            if ($part === 'index') continue;

            $segments[] = [
                'name' => match($part) {
                    'create' => 'Create',
                    'edit'   => 'Edit',
                    'show'   => 'View',
                    default  => Str::headline($part)
                },
                'url' => $targetRoute ? route($targetRoute) : null,
                'is_last' => $index === count($parts) - 1 || ($index === count($parts) - 2 && end($parts) === 'index')
            ];
        }
    }
@endphp

@if (count($segments) > 0)
    <nav class="flex text-sm font-medium text-gray-500" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <!-- Home Link -->
            <li class="inline-flex items-center">
                <a
                    href="{{ route('admin.dashboards') }}"
                    class="inline-flex items-center hover:text-gray-700"
                >
                    Dashboard
                </a>
            </li>

            <!-- Dynamic Segments -->
            @foreach ($segments as $segment)
                <li class="flex items-center">
                    <!-- Lucide Chevron-Right Icon Divider -->
                    <x-lucide-chevron-right
                        class="mx-1 h-3 w-3 shrink-0 text-gray-400"
                    />

                    @if ($segment['is_last'] || !$segment['url'])
                        <span
                            class="font-semibold text-gray-800 select-none"
                            aria-current="page"
                        >
                            {{ $segment['name'] }}
                        </span>
                    @else
                        <a
                            href="{{ $segment['url'] }}"
                            class="hover:text-gray-700"
                        >
                            {{ $segment['name'] }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
