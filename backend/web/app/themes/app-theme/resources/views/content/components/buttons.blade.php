@foreach ($buttons as $button)
    @if (empty($button['title']) || empty($button['url']))
        @continue
    @endif

    <a
        href="{{ $button['url'] }}"
        title="{{ $button['title'] }}"
        class="{{ $theme['buttons'][ $button['style'] ?? 0 ]['css_class'] }}"
        @if (!empty($button['is_open_in']) && $button['is_open_in'] === 1)
            target="_blank"
            rel="noopener noreferrer"
        @endif
    >
        {{ $button['title'] }}
    </a>
@endforeach
