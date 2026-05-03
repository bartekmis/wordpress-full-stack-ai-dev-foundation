<section
    @include('content.components.id')
    class="
        section
        {{ background_colour($data, 'section_background_colour') }}
        {{ section_padding_top($data) }}
        {{ section_padding_bottom($data) }}
        {{ section_text_alignment($data) }}
    ">
    <div class="{{ section_container_size($data) }} content {{ section_font_size($data) }}">
        <div class="grid gap-12 md:grid-cols-3">
            <div>
                {!! rich_text($data, 'column1_text') !!}
            </div>
            <div>
                {!! rich_text($data, 'column2_text') !!}
            </div>
            <div>
                {!! rich_text($data, 'column3_text') !!}
            </div>
        </div>
    </div>
</section>
