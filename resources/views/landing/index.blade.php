@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="landing-hero-grid">
        @include('landing.greeting.card')
        @include('landing.masa-kerja.card')
    </div>

    @include('landing.staff-information.card')
@endsection
