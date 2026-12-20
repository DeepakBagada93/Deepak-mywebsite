@extends('layouts.saasnext')

@section('content')
    @include('home.partials.hero')
    @include('home.partials.features')
    @include('home.partials.plugins')
    @include('home.partials.workflow')
    @include('home.partials.pricing')
    @include('home.partials.custom-development')
    @include('home.partials.production')
    @include('home.partials.faq')
    @include('home.partials.cta')
@endsection
