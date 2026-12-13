<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\HeroSlide;
use App\Models\Package;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $destinationSearch = $request->string('destino')->trim()->toString();

        $packageQuery = Package::query()
            ->where('is_published', true)
            ->with('destination:id,name,country,featured_image')
            ->when($destinationSearch !== '', function ($query) use ($destinationSearch): void {
                $query->where(function ($query) use ($destinationSearch): void {
                    $query->where('name', 'like', "%{$destinationSearch}%")
                        ->orWhereHas('destination', function ($query) use ($destinationSearch): void {
                            $query->where('name', 'like', "%{$destinationSearch}%")
                                ->orWhere('country', 'like', "%{$destinationSearch}%");
                        });
                });
            });

        $featuredPackage = (clone $packageQuery)
            ->where('is_featured', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $packages = (clone $packageQuery)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $heroSlides = HeroSlide::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->limit(8)
            ->get();
        $requestedHeroSlideId = $request->integer('banner');
        $requestedHeroSlide = $heroSlides->firstWhere('id', $requestedHeroSlideId);

        if ($requestedHeroSlide) {
            $heroSlides = $heroSlides
                ->reject(fn (HeroSlide $slide): bool => $slide->is($requestedHeroSlide))
                ->prepend($requestedHeroSlide)
                ->values();
        }

        return view('welcome', [
            'featuredPackage' => $featuredPackage ?? $packages->first(),
            'packages' => $packages,
            'heroSlides' => $heroSlides,
            'experiences' => Experience::query()
                ->where('is_published', true)
                ->with('destination:id,name,country')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(3)
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_published', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }
}
