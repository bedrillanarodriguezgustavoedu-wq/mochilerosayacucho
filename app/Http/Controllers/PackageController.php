<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('packages.index', [
            'packages' => Package::query()
                ->where('is_published', true)
                ->with('destination:id,name,country')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->paginate(9),
        ]);
    }

    public function show(Package $package): View
    {
        abort_unless($package->is_published, 404);

        $package->load('destination:id,name,country');

        return view('packages.show', [
            'package' => $package,
            'relatedPackages' => Package::query()
                ->where('is_published', true)
                ->where('id', '!=', $package->id)
                ->with('destination:id,name,country')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(3)
                ->get(),
        ]);
    }
}
