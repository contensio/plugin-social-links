{{-- Settings hub card for the Social Links plugin --}}

@php
    use Contensio\SocialLinks\Models\SocialLink;
    try {
        $total  = SocialLink::count();
        $active = SocialLink::active()->count();
    } catch (\Throwable) {
        $total = $active = 0;
    }
@endphp

<a href="{{ route('contensio-social-links.index') }}"
   class="block bg-white border border-gray-200 rounded-xl p-5 hover:border-ember-300 hover:shadow-sm transition group">
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-ember-50 text-ember-500 flex items-center justify-center text-lg">
                <i class="bi bi-share"></i>
            </div>
            <div>
                <div class="font-semibold text-ink-900 group-hover:text-ember-600 transition-colors">Social Links</div>
                <div class="text-sm text-ink-500 mt-0.5">
                    {{ $active }} active
                    @if($total !== $active)
                    <span class="text-gray-400">/ {{ $total }} total</span>
                    @endif
                </div>
            </div>
        </div>
        <i class="bi bi-chevron-right text-gray-400 group-hover:text-ember-500 transition-colors mt-1"></i>
    </div>
</a>
