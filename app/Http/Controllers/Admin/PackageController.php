<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('admin.packages.index', [
            'packages' => Package::query()->with('destination:id,name,featured_image')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.packages.form', [
            'package' => new Package,
            'destinations' => Destination::query()
                ->where('is_published', true)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Package::query()->create($this->validatedData($request));

        return redirect()
            ->route('admin.packages.index')
            ->with('status', 'Paquete creado correctamente.');
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.form', [
            'package' => $package,
            'destinations' => Destination::query()
                ->where(function (Builder $query) use ($package): void {
                    $query->where('is_published', true);

                    if ($package->destination_id !== null) {
                        $query->orWhereKey($package->destination_id);
                    }
                })
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $oldImagePath = $package->image_path;
        $package->update($this->validatedData($request, $package));
        $this->deleteReplacedImage($oldImagePath, $package->image_path);

        return redirect()
            ->route('admin.packages.index')
            ->with('status', 'Paquete actualizado correctamente.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $oldImagePath = $package->image_path;
        $package->delete();
        $this->deleteReplacedImage($oldImagePath, null);

        return redirect()
            ->route('admin.packages.index')
            ->with('status', 'Paquete eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Package $package = null): array
    {
        $validated = $request->validate([
            'destination_id' => ['nullable', 'integer', Rule::exists('destinations', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('packages', 'slug')->ignore($package)],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'max_travelers' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'featured_image' => ['nullable', 'url', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'whatsapp_phone' => ['nullable', 'string', 'max:25', 'regex:/^\+?(?=(?:\D*\d){8,15}\D*$)[0-9\s().-]+$/'],
            'whatsapp_message' => ['nullable', 'string', 'max:500'],
        ]);

        $imagePath = $package?->image_path;
        $imageUrl = $validated['featured_image'] ?? null;

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('packages', 'public');

            if (! is_string($imagePath)) {
                throw ValidationException::withMessages([
                    'image_file' => 'No se pudo guardar la imagen del viaje. Inténtalo nuevamente.',
                ]);
            }

            $imageUrl = null;
        } elseif ($request->filled('featured_image')) {
            $imagePath = null;
        } elseif ($package?->image_path !== null) {
            $imageUrl = $package->featured_image;
        }

        unset($validated['featured_image'], $validated['image_file']);

        return [
            ...$validated,
            'featured_image' => $imageUrl,
            'image_path' => $imagePath,
            'whatsapp_phone' => $request->filled('whatsapp_phone')
                ? preg_replace('/\D+/', '', $validated['whatsapp_phone'])
                : null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ];
    }

    private function deleteReplacedImage(?string $oldImagePath, ?string $currentImagePath): void
    {
        if ($oldImagePath !== null && $oldImagePath !== $currentImagePath && ! Storage::disk('public')->delete($oldImagePath)) {
            Log::warning('No se pudo eliminar una imagen anterior del viaje.', ['path' => $oldImagePath]);
        }
    }
}
