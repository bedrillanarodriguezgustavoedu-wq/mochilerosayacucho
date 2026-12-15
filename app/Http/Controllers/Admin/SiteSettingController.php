<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::query()->find(1) ?? new SiteSetting,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $settings = SiteSetting::query()->find(1) ?? new SiteSetting;
        $settings->setAttribute('id', 1);

        $attributes = $request->validated();
        $logoFile = $request->file('logo_file');
        $adminLogoFile = $request->file('admin_logo_file');
        $removeLogo = $request->boolean('remove_logo');
        $removeAdminLogo = $request->boolean('remove_admin_logo');
        $attributes['show_hero_text'] = $request->boolean('show_hero_text');
        $attributes['show_hero_card'] = $request->boolean('show_hero_card');
        $oldLogoPath = $settings->logo_path;
        $oldAdminLogoPath = $settings->admin_logo_path;

        unset(
            $attributes['logo_file'],
            $attributes['remove_logo'],
            $attributes['admin_logo_file'],
            $attributes['remove_admin_logo'],
        );

        $newLogoPath = null;
        if ($removeLogo) {
            $attributes['logo_path'] = null;
            $attributes['logo_url'] = null;
        } elseif ($logoFile !== null) {
            $newLogoPath = $logoFile->store('site', 'public');

            if (! is_string($newLogoPath)) {
                return back()
                    ->withInput()
                    ->withErrors(['logo_file' => 'No se pudo guardar el logo. Inténtalo nuevamente.']);
            }

            $attributes['logo_path'] = $newLogoPath;
            $attributes['logo_url'] = null;
        } elseif ($request->filled('logo_url')) {
            $attributes['logo_path'] = null;
        }

        if ($removeAdminLogo) {
            $attributes['admin_logo_path'] = null;
            $attributes['admin_logo_url'] = null;
        } elseif ($adminLogoFile !== null) {
            $newAdminLogoPath = $adminLogoFile->store('site', 'public');

            if (! is_string($newAdminLogoPath)) {
                if ($newLogoPath !== null && ! Storage::disk('public')->delete($newLogoPath)) {
                    Log::warning('No se pudo limpiar el nuevo logo público tras fallar la carga del logo administrativo.', [
                        'path' => $newLogoPath,
                    ]);
                }

                return back()
                    ->withInput()
                    ->withErrors(['admin_logo_file' => 'No se pudo guardar el logo administrativo. Inténtalo nuevamente.']);
            }

            $attributes['admin_logo_path'] = $newAdminLogoPath;
            $attributes['admin_logo_url'] = null;
        } elseif ($request->filled('admin_logo_url')) {
            $attributes['admin_logo_path'] = null;
        }

        $settings->fill($attributes)->save();

        if ($oldLogoPath !== null && $settings->logo_path !== $oldLogoPath) {
            if (! Storage::disk('public')->delete($oldLogoPath)) {
                Log::warning('No se pudo eliminar el logo anterior del sitio.', ['path' => $oldLogoPath]);
            }
        }

        if ($oldAdminLogoPath !== null && $settings->admin_logo_path !== $oldAdminLogoPath) {
            if (! Storage::disk('public')->delete($oldAdminLogoPath)) {
                Log::warning('No se pudo eliminar el logo anterior del administrador.', ['path' => $oldAdminLogoPath]);
            }
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Configuración del sitio actualizada correctamente.');
    }
}
