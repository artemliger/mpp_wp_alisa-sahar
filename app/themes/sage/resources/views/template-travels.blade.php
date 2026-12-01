{{--
  Template Name: Template - "Upcoming travels"
--}}

@extends('layouts.app')

@section('content')
  @php $travels = get_field('travels') @endphp
  <div class="travels-page">
    <div class="travels-page__upcoming-travels">
      @if($travels['travels_upcoming_title'])
        <h1 class="travels-page__heading">{!! $travels['travels_upcoming_title'] !!}</h1>
      @else
        <h1 class="travels-page__heading">{!! the_title() !!}</h1>
      @endif
      <div class="travels-page__upcoming-travels-main">
        @foreach($travels['travels_upcoming_item'] as $travels_upcoming_item)
          <div class="travels-page__upcoming-travels_item">
            <div class="travels-page__upcoming-travels_item-top">
              <div class="travels-page__upcoming-travels_item-city">{!! $travels_upcoming_item['travels_upcoming_item_city'] !!}</div>
              <div class="travels-page__upcoming-travels_item-slots">
                @if($travels_upcoming_item['travels_upcoming_item_check_fully'])
                  <div class="travels-page__upcoming-travels_item-slots-el" style="color: var(--color-text-muted-on-light);">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="4" cy="4" r="3.25" stroke="#121212" stroke-opacity="0.6" stroke-width="1.5" />
                    </svg>&nbsp;
                    Fully booked
                  </div>
                @endif
                @if($travels_upcoming_item['travels_upcoming_item_check_limited'])
                  <div class="travels-page__upcoming-travels_item-slots-el">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="4" cy="4" r="4" fill="#9E7748" />
                    </svg>&nbsp;
                    Limited slots
                  </div>
                @endif
                @if($travels_upcoming_item['travels_upcoming_item_check_apply'])
                  <div class="travels-page__upcoming-travels_item-slots-el">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="4" cy="4" r="4" fill="#121212" />
                    </svg>&nbsp;
                    Apply for booking
                  </div>
                @endif
              </div>
            </div>
            <div class="travels-page__upcoming-travels_item-bottom">
              @if($travels_upcoming_item['travels_upcoming_item_name'])<div class="travels-page__upcoming-travels_item-name">{!! $travels_upcoming_item['travels_upcoming_item_name'] !!}</div>@endif
              @if($travels_upcoming_item['travels_upcoming_item_date'])<div class="travels-page__upcoming-travels_item-date">{!! $travels_upcoming_item['travels_upcoming_item_date'] !!}</div>@endif
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="travels-page__gallery">
      <div class="travels-page__gallery-header">
        @if($travels['travels_gallery_link'])
          <a href="{!! $travels['travels_gallery_link'] !!}" class="travels-page__gallery-link">
            Show all&nbsp;
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
              <use xlink:href="#stroke0_2001_3250" fill="#121212" />
              <mask id="stroke1_2001_3250" maskUnits="userSpaceOnUse" x="1" y="3" width="12" height="12" fill="black">
                <rect fill="white" x="1" y="3" width="12" height="12" />
                <use xlink:href="#stroke0_2001_3250" />
              </mask>
              <path d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41664V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" stroke-width="0.6" stroke="#121212" mask="url(#stroke1_2001_3250)" />
              <defs>
                <path id="stroke0_2001_3250" d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41665V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" fill-rule="evenodd" clip-rule="evenodd" />
              </defs>
            </svg>
          </a>
        @endif
        <h2 class="travels-page__gallery-title">{!! $travels['travels_gallery_title'] !!}</h2>
      </div>
      <div class="travels-page__gallery-main swiper">
        <div class="swiper-wrapper">
          @foreach($travels['travels_gallery_item'] as $travels_gallery_item)
            <div class="travels-page__gallery-item swiper-slide">
              <div class="travels-page__gallery-item-num">{!! $travels_gallery_item['travels_gallery_item_num'] !!}</div>
              <div class="travels-page__gallery-item-image">
                <img src="{!! $travels_gallery_item['travels_gallery_item_image'] !!}" alt="" class="travels-page__gallery-item-image-img">
              </div>
              <div class="travels-page__gallery-item-name">{!! $travels_gallery_item['travels_gallery_item_name'] !!}</div>
            </div>
          @endforeach
        </div>
        <div class="swiper-pagination1"></div>
        <div class="swiper-scrollbar1"></div>
      </div>
    </div>

    @include('partials.booking-form-block')
  </div>
@endsection
