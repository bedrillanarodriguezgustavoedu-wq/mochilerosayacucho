@php
    $faviconUrl = request()->is('admin*')
        ? $siteSettings->resolvedAdminLogoUrl()
        : $siteSettings->resolvedLogoUrl();
    $faviconUrl = $faviconUrl ?: asset('favicon.ico');
    $faviconUrl .= (str_contains($faviconUrl, '?') ? '&' : '?').'v='.($siteSettings->updated_at?->timestamp ?? '0');
@endphp
<link rel="icon" href="{{ $faviconUrl }}">
