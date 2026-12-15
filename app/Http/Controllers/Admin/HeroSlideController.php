<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('buscar')->trim()->toString();

        return view('admin.hero-slides.index', [
            'slides' => HeroSlide::query()
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('eyebrow', 'like', "%{$search}%")
                            ->orWhere('subtitle', 'like', "%{$search}%");
                    });
                })
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.form', [
            'slide' => new HeroSlide,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        HeroSlide::query()->create($this->validatedData($request));

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Banner creado correctamente.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $oldImagePath = $heroSlide->image_path;
        $heroSlide->update($this->validatedData($request, $heroSlide));
        $this->deleteReplacedImage($oldImagePath, $heroSlide->image_path);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Banner actualizado correctamente.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $oldImagePath = $heroSlide->image_path;
        $heroSlide->delete();
        $this->deleteReplacedImage($oldImagePath, null);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Banner eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?HeroSlide $slide = null): array
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:2048', 'regex:/^(#|\/|https?:\/\/)/i'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_url' => [
                Rule::requiredIf(fn (): bool => ! $request->hasFile('image_file') && $slide?->resolvedImageUrl() === null),
                'nullable',
                'url:http,https',
                'max:2048',
            ],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $imagePath = $slide?->image_path;
        $imageUrl = $slide?->image_url;

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('hero-slides', 'public');

            if (! is_string($imagePath)) {
                throw ValidationException::withMessages([
                    'image_file' => 'No se pudo guardar la imagen del banner. Inténtalo nuevamente.',
                ]);
            }

            $imageUrl = '';
        } elseif ($request->filled('image_url')) {
            $imagePath = null;
            $imageUrl = $validated['image_url'];
        }

        unset($validated['image_file']);

        return [
            ...$validated,
            'image_path' => $imagePath,
            'image_url' => $imageUrl,
            'is_published' => $request->boolean('is_published'),
            'show_overlay_text' => $request->boolean('show_overlay_text'),
            'show_featured_card' => $request->boolean('show_featured_card'),
        ];
    }

    private function deleteReplacedImage(?string $oldImagePath, ?string $currentImagePath): void
    {
        if ($oldImagePath !== null && $oldImagePath !== $currentImagePath && ! Storage::disk('public')->delete($oldImagePath)) {
            Log::warning('No se pudo eliminar una imagen anterior del banner.', ['path' => $oldImagePath]);
        }
    }
}
