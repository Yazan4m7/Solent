@push('theme-scopes') generic-oops @endpush
@extends('layouts.app' ,[ 'pageSlug' => 'Oops' ])


@section('content')
    <head>

    </head>

<div class=" oops bg-white">
    <div class=" oops ">
        <div class=" oops header one">
            <h1>Oops! Something Went Wrong :(</h1>
            <p>{{ $errorMessage  ?? "No Error Message provided"}}</p>
        </div>
        <div class=" oops header two">
            <p style="overflow: scroll">{{ $exception ?? "No Exception provided" }}</p>
        </div>
        <div class=" oops error-content">

            <button onclick="window.location.href='/home'">Back to Dashboard</button>
        </div>
    </div>

    </div>


    @endsection
