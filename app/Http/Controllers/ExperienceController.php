<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('experiences.index', [
            'experiences' => Experience::query()
                ->where('is_published', true)
                ->with('destination:id,name,country')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->paginate(9),
        ]);
    }

    public function show(Experience $experience): View
    {
        abort_unless($experience->is_published, 404);

        $experience->load('destination:id,name,country');

        return view('experiences.show', [
            'experience' => $experience,
            'relatedExperiences' => Experience::query()
                ->where('is_published', true)
                ->where('id', '!=', $experience->id)
                ->with('destination:id,name,country')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(3)
                ->get(),
        ]);
    }
}
