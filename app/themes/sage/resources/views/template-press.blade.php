{{--
  Template Name: Template - "Press"
--}}

@extends('layouts.app')

@section('content')
  @php $press = get_field('press') @endphp
  <div class="press-page">
    <div class="press-page__header">
      @if($press['press_heading'])
        <h1 class="press-page__heading">{!! $press['press_heading'] !!}</h1>
      @else
        <h1 class="press-page__heading">{!! the_title() !!}</h1>
      @endif
    </div>

    <div class="press-page__main">
      <div class="press-page__main-content">
        @foreach($press['press_item'] as $press_item)
          <div class="press-page__main-item">
            <a href="{!! $press_item['press_item_link'] !!}" class="press-page__main-item-link" target="_blank" rel="nofollow noopener noreferrer">
              <div class="press-page__main-item-content">
                <div class="press-page__main-item-name">{!! $press_item['press_item_name'] !!}</div>
                <div class="press-page__main-item-date">{!! $press_item['press_item_date'] !!}</div>
              </div>
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <use xlink:href="#stroke0_2056_1336" fill="#121212" />
                <mask id="stroke1_2056_1336" maskUnits="userSpaceOnUse" x="1.5" y="4.5" width="14" height="14" fill="black">
                  <rect fill="white" x="1.5" y="4.5" width="14" height="14" />
                  <use xlink:href="#stroke0_2056_1336" />
                </mask>
                <path d="M14.4792 5C14.6173 5 14.7498 5.05487 14.8475 5.15254C14.9451 5.25021 15 5.38268 15 5.52081V11.7705C15 11.9086 14.9451 12.0411 14.8475 12.1387C14.7498 12.2364 14.6173 12.2913 14.4792 12.2913C14.3411 12.2913 14.2086 12.2364 14.1109 12.1387C14.0133 12.0411 13.9584 11.9086 13.9584 11.7705V6.77803L3.3902 17.3473C3.34177 17.3957 3.28429 17.4341 3.22102 17.4603C3.15775 17.4865 3.08994 17.5 3.02146 17.5C2.95299 17.5 2.88518 17.4865 2.82191 17.4603C2.75864 17.4341 2.70116 17.3957 2.65273 17.3473C2.60431 17.2988 2.5659 17.2414 2.53969 17.1781C2.51349 17.1148 2.5 17.047 2.5 16.9785C2.5 16.9101 2.51349 16.8422 2.53969 16.779C2.5659 16.7157 2.60431 16.6582 2.65273 16.6098L13.222 6.04161L8.22952 6.04161C8.0914 6.04161 7.95893 5.98674 7.86126 5.88907C7.76359 5.7914 7.70872 5.65893 7.70872 5.52081C7.70872 5.38268 7.76359 5.25021 7.86126 5.15254C7.95893 5.05487 8.0914 5 8.22952 5L14.4792 5Z" stroke-width="0.75" stroke="#121212" mask="url(#stroke1_2056_1336)" />
                <defs>
                  <path id="stroke0_2056_1336" d="M14.4792 5C14.6173 5 14.7498 5.05487 14.8475 5.15254C14.9451 5.25021 15 5.38268 15 5.52081V11.7705C15 11.9086 14.9451 12.0411 14.8475 12.1387C14.7498 12.2364 14.6173 12.2913 14.4792 12.2913C14.3411 12.2913 14.2086 12.2364 14.1109 12.1387C14.0133 12.0411 13.9584 11.9086 13.9584 11.7705V6.77803L3.3902 17.3473C3.34177 17.3957 3.28429 17.4341 3.22102 17.4603C3.15775 17.4865 3.08994 17.5 3.02146 17.5C2.95299 17.5 2.88518 17.4865 2.82191 17.4603C2.75864 17.4341 2.70116 17.3957 2.65273 17.3473C2.60431 17.2988 2.5659 17.2414 2.53969 17.1781C2.51349 17.1148 2.5 17.047 2.5 16.9785C2.5 16.9101 2.51349 16.8422 2.53969 16.779C2.5659 16.7157 2.60431 16.6582 2.65273 16.6098L13.222 6.04161L8.22952 6.04161C8.0914 6.04161 7.95893 5.98674 7.86126 5.88907C7.76359 5.7914 7.70872 5.65893 7.70872 5.52081C7.70872 5.38268 7.76359 5.25021 7.86126 5.15254C7.95893 5.05487 8.0914 5 8.22952 5L14.4792 5Z" fill-rule="evenodd" clip-rule="evenodd" />
                </defs>
              </svg>
            </a>
          </div>
        @endforeach
      </div>
    </div>

    @include('partials.booking-form-block')
  </div>
@endsection
