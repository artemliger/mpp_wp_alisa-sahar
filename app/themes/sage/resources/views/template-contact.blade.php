{{--
  Template Name: Template - "Contacts"
--}}

@extends('layouts.app')

@section('content')
  @php $contact = get_field('contact') @endphp
  <div class="contact-page">
    <div class="contact-page__reach-out">
      @if($contact['contact_heading'])
        <h1 class="contact-page__heading">{!! $contact['contact_heading'] !!}</h1>
      @else
        <h1 class="contact-page__heading">{!! the_title() !!}</h1>
      @endif

      @if($contact['contact_reachout_item'])
      <div class="contact-page__reach-out-main">
        @foreach($contact['contact_reachout_item'] as $contact_reachout_item)
          <div class="contact-page__reach-out-item">
            <div class="contact-page__reach-out-item-title">{!! $contact_reachout_item['contact_reachout_item_title'] !!}</div>
            <a href="{!! $contact_reachout_item['contact_reachout_item_link'] !!}" class="contact-page__reach-out-item-link" target="_blank" rel="nofollow noopener noreferrer">
              {!! $contact_reachout_item['contact_reachout_item_name'] !!}&nbsp;
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <use xlink:href="#stroke0_2083_94" fill="#121212" />
                <mask id="stroke1_2083_94" maskUnits="userSpaceOnUse" x="1" y="3" width="12" height="12" fill="black">
                  <rect fill="white" x="1" y="3" width="12" height="12" />
                  <use xlink:href="#stroke0_2083_94" />
                </mask>
                <path d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41664V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" stroke-width="0.6" stroke="#121212" mask="url(#stroke1_2083_94)" />
                <defs>
                  <path id="stroke0_2083_94" d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41665V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" fill-rule="evenodd" clip-rule="evenodd" />
                </defs>
              </svg>
            </a>
          </div>
        @endforeach
      </div>
      @endif
    </div>

    <div class="contact-page__main">
      <div class="contact-page__main-info">
        <h2 class="contact-page__main-title">{!! $contact['contact_contact_title'] !!}</h2>
        @if(get_field('address_link', 'options') || get_field('address', 'options') || get_field('time', 'options'))
          <div class="contact-page__main-main">
            @if(get_field('address_link', 'options') || get_field('address', 'options'))
              <div class="contact-page__main-main_item">
                <svg width="24" height="28" viewBox="0 0 24 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 24C12 24 5 16.3077 5 11.1795C5 7.17949 8.1 4 12 4C15.9 4 19 7.17949 19 11.1795C19 16.3077 12 24 12 24ZM12 8.61538C13.4 8.61538 14.5 9.74359 14.5 11.1795C14.5 12.6154 13.4 13.7436 12 13.7436C10.6 13.7436 9.5 12.6154 9.5 11.1795C9.5 9.74359 10.6 8.61538 12 8.61538Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#9E7748" />
                </svg>
                <a href="{!! get_field('address_link', 'options') !!}" class="contact-page__main-address" target="_blank" rel="nofollow noopener noreferrer">
                  {!! get_field('address', 'options') !!}
                </a>
              </div>
            @endif
            @if(get_field('time', 'options'))
              <div class="contact-page__main-main_item">
                <svg width="24" height="28" viewBox="0 0 24 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 9V14L15.5 16.5M12 5C16.97 5 21 9.03 21 14C21 18.97 16.97 23 12 23C7.03 23 3 18.97 3 14C3 9.03 7.03 5 12 5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#9E7748" />
                </svg>
                <div class="contact-page__main-time">{!! get_field('time', 'options') !!}</div>
              </div>
            @endif
          </div>
        @endif

        <div class="contact-page__main-bottom">
          @if($contact['contact_contact_text'])<div class="contact-page__main-text">{!! $contact['contact_contact_text'] !!}</div>@endif

          @if($contact['contact_social_item'])
            <div class="contact-page__main-social">
              @foreach($contact['contact_social_item'] as $contact_social_item)
                <div class="contact-page__main-social_item">
                  <a href="{!! $contact_social_item['contact_social_item_link'] !!}" class="contact-page__main-social_item-link"  target="_blank" rel="nofollow noopener noreferrer">
                    {!! $contact_social_item['contact_social_item_title'] !!}&nbsp;
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                      <use xlink:href="#stroke0_2083_2239" fill="#121212" />
                      <mask id="stroke1_2083_2239" maskUnits="userSpaceOnUse" x="1" y="3" width="12" height="12" fill="black">
                        <rect fill="white" x="1" y="3" width="12" height="12" />
                        <use xlink:href="#stroke0_2083_2239" />
                      </mask>
                      <path d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41664V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" stroke-width="0.6" stroke="#121212" mask="url(#stroke1_2083_2239)" />
                      <defs>
                        <path id="stroke0_2083_2239" d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41665V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" fill-rule="evenodd" clip-rule="evenodd" />
                      </defs>
                    </svg>
                  </a>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
      @if(get_field('map', 'options'))<div class="contact-page__main-map">{!! get_field('map', 'options') !!}</div>@endif
    </div>

    @include('partials.booking-form-block')
  </div>
@endsection
