<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(): View
    {
        return view('destinations.index', [
            'destinations' => Destination::query()
                ->where('is_published', true)
                ->withCount([
                    'packages as published_packages_count' => static function (Builder $query): void {
                        $query->where('is_published', true);
                    },
                ])
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->paginate(9),
        ]);
    }

    public function show(Destination $destination): View
    {
        abort_unless($destination->is_published, 404);

        return view('destinations.show', [
            'destination' => $destination,
            'packages' => $destination->packages()
                ->where('is_published', true)
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->paginate(6),
        ]);
    }
}
