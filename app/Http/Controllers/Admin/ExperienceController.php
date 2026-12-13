<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('admin.experiences.index', [
            'experiences' => Experience::query()
                ->with('destination:id,name')
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.experiences.form', [
            'experience' => new Experience,
            'destinations' => Destination::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Experience::query()->create($this->validatedData($request));

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experiencia creada correctamente.');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', [
            'experience' => $experience,
            'destinations' => Destination::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $experience->update($this->validatedData($request, $experience));

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experiencia actualizada correctamente.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experiencia eliminada correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Experience $experience = null): array
    {
        $validated = $request->validate([
            'destination_id' => ['nullable', 'integer', Rule::exists('destinations', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('experiences', 'slug')->ignore($experience)],
            'description' => ['nullable', 'string', 'max:10000'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:10080'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'featured_image' => ['nullable', 'url', 'max:255'],
        ]);

        return [
            ...$validated,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
