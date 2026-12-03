<div class="topbar">
    <div class="topbar-inner" id="topbarSlider">
        <button class="topbar-arrow topbar-prev" type="button" data-dir="-1" aria-label="{{ __('site.prev') }}">
            <svg class="i i-flip"><use href="#i-chev-left"/></svg>
        </button>

        <div class="topbar-track">
            @foreach ($data['announcements'] as $text)
                <p class="topbar-item {{ $loop->first ? 'is-active' : '' }}">{{ $text }}</p>
            @endforeach
        </div>

        <button class="topbar-arrow topbar-next" type="button" data-dir="1" aria-label="{{ __('site.next') }}">
            <svg class="i i-flip"><use href="#i-chev-right"/></svg>
        </button>
    </div>
</div>
