@extends('layouts.app')

@section('content')
    <div class="container py-12">
        <h1 class="text-3xl font-bold mb-4">{{ wp_title('', false) }}</h1>

        @if (have_posts())
            @while (have_posts()) @php(the_post())
                <article class="mb-8">
                    <h2 class="text-2xl font-semibold mb-2">
                        <a href="{{ get_permalink() }}">{{ get_the_title() }}</a>
                    </h2>
                    <div class="prose">
                        {!! get_the_excerpt() !!}
                    </div>
                </article>
            @endwhile
        @else
            <p>No posts found.</p>
        @endif
    </div>
@endsection
