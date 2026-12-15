@extends('admin.layout')

@section('title', 'Configuración del sitio')

@section('content')
    <div class="admin-page-heading">
        <div>
            <p class="admin-page-kicker">Personalización</p>
            <h1>Configuración del sitio</h1>
            <p>Actualiza la identidad, los datos de contacto y la información pública de tu página.</p>
        </div>
    </div>

    <form class="admin-settings-form" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="admin-settings-card" aria-labelledby="site-identity-title">
            <div class="admin-settings-card-heading">
                <h2 id="site-identity-title">Identidad del sitio</h2>
                <p>El nombre y el eslogan se muestran en la navegación y el pie de página.</p>
            </div>
            <div class="admin-settings-fields">
                <label class="admin-setting-field">
                    <span>Nombre del sitio</span>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings->site_name) }}" maxlength="120" required>
                    @error('site_name') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field">
                    <span>Eslogan</span>
                    <input type="text" name="tagline" value="{{ old('tagline', $settings->tagline) }}" maxlength="255">
                    @error('tagline') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <section class="admin-settings-card" aria-labelledby="site-logo-title">
            <div class="admin-settings-card-heading">
                <h2 id="site-logo-title">Logo</h2>
                <p>Puedes subir un archivo PNG, JPG o WebP, o pegar una URL. El nombre del sitio aparecerá junto al logo.</p>
            </div>
            @php($logoUrl = $settings->resolvedLogoUrl())
            <img class="admin-settings-logo-preview" data-logo-preview src="{{ $logoUrl }}" alt="Vista previa del logo de {{ $settings->site_name }}" @if (! $logoUrl) hidden @endif>
            <div class="admin-settings-fields">
                <label class="admin-setting-field">
                    <span>Subir logo desde el equipo</span>
                    <input type="file" name="logo_file" accept=".jpg,.jpeg,.png,.webp" data-logo-upload data-preview-target="[data-logo-preview]" data-remove-target="[data-remove-logo]">
                    <small>Imagen hasta 2 MB. Al elegir un archivo verás una vista previa; al guardar, reemplazará la URL.</small>
                    @error('logo_file') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field">
                    <span>O pegar URL del logo</span>
                    <input type="url" name="logo_url" value="{{ old('logo_url', $settings->logo_url) }}" maxlength="255" placeholder="https://ejemplo.com/logo.png">
                    @error('logo_url') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
            </div>
            @if ($settings->resolvedLogoUrl())
                <label class="admin-setting-checkbox">
                    <input type="checkbox" name="remove_logo" value="1" data-remove-logo @checked(old('remove_logo'))>
                    Eliminar el logo actual y usar el símbolo predeterminado
                </label>
            @endif
        </section>

        <section class="admin-settings-card" aria-labelledby="admin-logo-title">
            <div class="admin-settings-card-heading">
                <h2 id="admin-logo-title">Logo del administrador</h2>
                <p>Este logo es independiente y solo aparece en el panel y el inicio de sesión. No cambia el logo público.</p>
            </div>
            @php($adminLogoUrl = $settings->resolvedAdminLogoUrl())
            @php($hasCustomAdminLogo = $settings->admin_logo_path !== null || $settings->admin_logo_url !== null)
            <img class="admin-settings-logo-preview" data-admin-logo-preview @if ($adminLogoUrl) src="{{ $adminLogoUrl }}" @endif alt="Vista previa del logo administrativo de {{ $settings->site_name }}" @if (! $adminLogoUrl) hidden @endif>
            @unless ($hasCustomAdminLogo)
                <p class="admin-settings-logo-note">Aún se está usando el logo público. Puedes subir uno distinto aquí.</p>
            @endunless
            <div class="admin-settings-fields">
                <label class="admin-setting-field">
                    <span>Subir logo para administración</span>
                    <input type="file" name="admin_logo_file" accept=".jpg,.jpeg,.png,.webp" data-logo-upload data-preview-target="[data-admin-logo-preview]" data-remove-target="[data-remove-admin-logo]">
                    <small>PNG, JPG o WebP hasta 2 MB. Al guardarlo, no cambiará el logo del sitio público.</small>
                    @error('admin_logo_file') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field">
                    <span>O pegar URL del logo administrativo</span>
                    <input type="url" name="admin_logo_url" value="{{ old('admin_logo_url', $settings->admin_logo_url) }}" maxlength="255" placeholder="https://ejemplo.com/logo-admin.png">
                    @error('admin_logo_url') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
            </div>
            @if ($hasCustomAdminLogo)
                <label class="admin-setting-checkbox">
                    <input type="checkbox" name="remove_admin_logo" value="1" data-remove-admin-logo @checked(old('remove_admin_logo'))>
                    Quitar el logo propio y volver a usar el logo público
                </label>
            @endif
        </section>

        <section class="admin-settings-card" aria-labelledby="site-contact-title">
            <div class="admin-settings-card-heading">
                <h2 id="site-contact-title">Datos de contacto</h2>
                <p>Se muestran en la página de contacto y en el pie del sitio.</p>
            </div>
            <div class="admin-settings-fields">
                <label class="admin-setting-field">
                    <span>Correo electrónico</span>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}" maxlength="255">
                    @error('contact_email') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field">
                    <span>Teléfono</span>
                    <input type="tel" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}" maxlength="50">
                    @error('contact_phone') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field admin-setting-field-full">
                    <span>Dirección</span>
                    <input type="text" name="contact_address" value="{{ old('contact_address', $settings->contact_address) }}" maxlength="255">
                    @error('contact_address') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <section class="admin-settings-card" aria-labelledby="site-social-title">
            <div class="admin-settings-card-heading">
                <h2 id="site-social-title">Redes sociales</h2>
                <p>Deja vacío cualquier campo que no quieras mostrar.</p>
            </div>
            <div class="admin-settings-fields">
                @foreach ([
                    'instagram_url' => 'Instagram',
                    'facebook_url' => 'Facebook',
                    'tiktok_url' => 'TikTok',
                    'youtube_url' => 'YouTube',
                    'whatsapp_url' => 'WhatsApp',
                ] as $field => $label)
                    <label class="admin-setting-field">
                        <span>{{ $label }} (URL)</span>
                        <input type="url" name="{{ $field }}" value="{{ old($field, $settings->{$field}) }}" maxlength="255" placeholder="https://">
                        @error($field) <span class="admin-setting-error">{{ $message }}</span> @enderror
                    </label>
                @endforeach
            </div>
        </section>

        <section class="admin-settings-card" aria-labelledby="site-seo-title">
            <div class="admin-settings-card-heading">
                <h2 id="site-seo-title">Buscadores y pie de página</h2>
                <p>El título y la descripción SEO se usan como valores predeterminados de la página principal.</p>
            </div>
            <div class="admin-settings-fields">
                <label class="admin-setting-field admin-setting-field-full">
                    <span>Título SEO</span>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $settings->seo_title) }}" maxlength="255">
                    @error('seo_title') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field admin-setting-field-full">
                    <span>Descripción SEO</span>
                    <textarea name="seo_description" rows="3" maxlength="500">{{ old('seo_description', $settings->seo_description) }}</textarea>
                    @error('seo_description') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field admin-setting-field-full">
                    <span>Texto del pie de página</span>
                    <textarea name="footer_text" rows="3" maxlength="1000">{{ old('footer_text', $settings->footer_text) }}</textarea>
                    @error('footer_text') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <section class="admin-settings-card" aria-labelledby="banner-options-title">
            <div class="admin-settings-card-heading">
                <h2 id="banner-options-title">Contenido de los banners</h2>
                <p>Estas opciones afectan a todos los banners publicados en la página principal.</p>
            </div>
            <div class="admin-settings-fields">
                <label class="admin-setting-checkbox">
                    <input type="checkbox" name="show_hero_text" value="1" @checked(old('show_hero_text', $settings->show_hero_text))>
                    Mostrar títulos, textos y botones
                </label>
                <label class="admin-setting-checkbox">
                    <input type="checkbox" name="show_hero_card" value="1" @checked(old('show_hero_card', $settings->show_hero_card))>
                    Mostrar el cuadro de viaje recomendado
                </label>
            </div>
        </section>

        <section class="admin-settings-card" aria-labelledby="site-colors-title">
            <div class="admin-settings-card-heading">
                <h2 id="site-colors-title">Colores principales</h2>
                <p>Elige un color oscuro para la marca y uno de acento que mantenga buen contraste.</p>
            </div>
            <div class="admin-settings-fields">
                <label class="admin-setting-field admin-setting-color">
                    <span>Color principal</span>
                    <input type="color" name="primary_color" value="{{ old('primary_color', $settings->primary_color) }}">
                    @error('primary_color') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-setting-field admin-setting-color">
                    <span>Color de acento</span>
                    <input type="color" name="accent_color" value="{{ old('accent_color', $settings->accent_color) }}">
                    @error('accent_color') <span class="admin-setting-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <div class="admin-settings-actions">
            <button class="admin-primary-button" type="submit">Guardar configuración</button>
        </div>
    </form>
@endsection
