@extends('hl7::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>
        This view is loaded from module: {!! config('hl7.name') !!}
    </p>
@endsection
