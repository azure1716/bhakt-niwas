@extends('frontend.layouts.master')

@section('content')
    <div class="container pt-4">
        <a href="{{ route('locations') }}">Back to locations</a>
        <h1 class="mt-3">{{ $guide['title'] }}</h1>
        <p>{{ $guide['description'] }}</p>
        <p>Independent travel guidance. Confirm bookings and temple arrangements with the respective operators.</p>
    </div>
    @include('frontend.partials.pilgrim-guide', ['guide' => $guide])
@endsection
