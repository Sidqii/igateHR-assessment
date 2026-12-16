@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="landing-hero-grid">
        @include('landing.greeting.card')
        @include('landing.masa-kerja.card')
    </div>

    @include('landing.staff-information.card')

    <div class="landing-feature-grid">
        @include('landing.quick-access.card')
        @include('landing.quote.card')
    </div>
@endsection
