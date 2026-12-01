@extends('layouts.app')

@section('content')
  @include('front-page.front-page-banner')
  @include('front-page.front-page-about')
  @include('partials.manifest-form-block')
  @include('front-page.front-page-gallery')
  @include('front-page.front-page-faq')
  @include('partials.booking-form-block')
@endsection
