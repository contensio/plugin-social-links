{{--
    Social links partial - include this in your theme wherever you want to show social icons.

    Usage:
        @include('contensio-social-links::partials.social-links')

    Optional variables (set before including):
        $socialLinksClass  - extra CSS classes for the <ul> wrapper (default: 'flex items-center gap-4')
        $socialIconClass   - extra CSS classes for each <i> icon (default: 'text-xl')
        $socialLinkClass   - extra CSS classes for each <a> tag
--}}

@php
    use Contensio\SocialLinks\Models\SocialLink;
    try {
        $__links = SocialLink::active()->ordered()->get();
    } catch (\Throwable) {
        $__links = collect();
    }
    $__wrapClass = $socialLinksClass ?? 'flex items-center gap-4';
    $__iconClass = $socialIconClass  ?? 'text-xl';
    $__linkClass = $socialLinkClass  ?? '';
@endphp

@if($__links->isNotEmpty())
<ul class="{{ $__wrapClass }}">
    @foreach($__links as $__link)
    <li>
        <a href="{{ $__link->url }}"
           target="_blank"
           rel="noopener noreferrer"
           title="{{ $__link->label }}"
           class="hover:opacity-75 transition-opacity {{ $__linkClass }}">
            <i class="bi {{ $__link->icon }} {{ $__iconClass }}"></i>
            <span class="sr-only">{{ $__link->label }}</span>
        </a>
    </li>
    @endforeach
</ul>
@endif
