@extends('layouts.app')

@section('content')
    @php
        $content = get_page_content();
    @endphp

    @foreach ($content['headers'] as $data)
        @include('content.templates.' . $data['_type'])
    @endforeach

    @foreach ($content['sections'] as $data)
        @include('content.templates.' . $data['_type'])
    @endforeach
@endsection
