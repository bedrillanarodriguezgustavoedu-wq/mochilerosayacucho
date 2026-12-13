<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DestinationController extends Controller
{
    private const PERU_REGIONS = [
        'Amazonas',
        'Áncash',
        'Apurímac',
        'Arequipa',
        'Ayacucho',
        'Cajamarca',
        'Callao',
        'Cusco',
        'Huancavelica',
        'Huánuco',
        'Ica',
        'Junín',
        'La Libertad',
        'Lambayeque',
        'Lima',
        'Loreto',
        'Madre de Dios',
        'Moquegua',
        'Pasco',
        'Piura',
        'Puno',
        'San Martín',
        'Tacna',
        'Tumbes',
        'Ucayali',
    ];

    public function index(): View
    {
        return view('admin.destinations.index', [
            'destinations' => Destination::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.destinations.form', [
            'destination' => new Destination,
            'regions' => self::PERU_REGIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Destination::query()->create($this->validatedData($request));

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', 'Destino creado correctamente.');
    }

    public function edit(Destination $destination): View
    {
        return view('admin.destinations.form', [
            'destination' => $destination,
            'regions' => self::PERU_REGIONS,
        ]);
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $destination->update($this->validatedData($request, $destination));

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', 'Destino actualizado correctamente.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', 'Destino eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Destination $destination = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('destinations', 'slug')->ignore($destination)],
            'country' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starting_price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'featured_image' => ['nullable', 'url', 'max:255'],
        ]);

        return [
            ...$validated,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
