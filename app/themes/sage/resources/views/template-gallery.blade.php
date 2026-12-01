{{--
  Template Name: Template - "Gallery"
--}}

@extends('layouts.app')

@section('content')
  @php $gallery = get_field('gallery') @endphp
  <div class="gallery-page">
    <div class="gallery-page__header">
      @if($gallery['gallery_heading'])
        <h1 class="gallery-page__heading">{!! $gallery['gallery_heading'] !!}</h1>
      @else
        <h1 class="gallery-page__heading">{!! the_title() !!}</h1>
      @endif
    </div>

    <div class="gallery-page__main">
      @foreach($gallery['gallery_item'] as $gallery_item)
        <div class="gallery-page__main-item">
          <a href="{!! $gallery_item['gallery_item_link'] !!}" class="gallery-page__main-item-link">
            <div class="gallery-page__main-item-num">{!! $gallery_item['gallery_item_num'] !!}</div>
            <div class="gallery-page__main-item-image">
              <img src="{!! $gallery_item['gallery_item_image'] !!}" alt="" class="gallery-page__main-item-image-img">
            </div>
            <div class="gallery-page__main-item-name">{!! $gallery_item['gallery_item_name'] !!}</div>
          </a>
        </div>
      @endforeach
    </div>

    @include('partials.booking-form-block')
  </div>
@endsection
