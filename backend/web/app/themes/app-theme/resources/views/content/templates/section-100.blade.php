<section
    @include('content.components.id')
    class="
        section
        {{ background_colour($data, 'section_background_colour') }}
        {{ section_padding_top($data) }}
        {{ section_padding_bottom($data) }}
        {{ section_text_alignment($data) }}
    ">
    <div class="{{ section_container_size($data) }}">
        <div class="grid text-center">
            @if (!empty($data['pre_headline']))
                <p class="mb-3 text-lg font-medium {{ colour($data, 'pre_headline_colour') }}">
                    {{ $data['pre_headline'] }}
                </p>
            @endif

            @if (!empty($data['headline']))
                <h2 class="{{ headline($data, 'headline_size') }} {{ colour($data, 'headline_colour') }}">
                    {{ $data['headline'] }}
                </h2>
            @endif

            @if (!empty($data['text']))
                <div class="content {{ section_font_size($data) }} mt-6">
                    {!! rich_text($data, 'text') !!}
                </div>
            @endif

            @if (!empty($data['btns']))
                <div class="btn-wrapper mt-12 flex justify-center gap-4">
                    {!! buttons($data, 'btns') !!}
                </div>
            @endif
        </div>
    </div>
</section>
