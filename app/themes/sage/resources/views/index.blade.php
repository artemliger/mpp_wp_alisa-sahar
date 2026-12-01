@php /** Шаблон страницы вывода содержания Рубрики */ @endphp

@extends('layouts.app')

@section('content')
  @if(is_category('articles'))
    <div class="post-page">
      <h1 class="post-page__heading">Articles</h1>

      @if (!have_posts())
        <div class="alert alert-warning">
          {{ __('Unfortunately, there is nothing here at the moment.', 'sage') }}
        </div>
        {!! get_search_form(false) !!}
      @else
        <div class="post-page__list">
          @php $news_page = get_posts('category_name=articles&posts_per_page=-1');@endphp
          @foreach( $news_page as $item)
            <div class="post-page__list-item">
              <a class="post-page__list-item-link" href="{!! get_permalink($item->ID) !!}">
                <div class="post-page__list-item-image">
                  <img class="post-page__list-item-image-img" src="{!! get_the_post_thumbnail_url($item,'post-thumbnail') !!}"
                       alt="{!! $item->post_title !!}">
                </div>
                <div class="post-page__list-item-content">
                  <div class="post-page__list-item-title">{!! $item->post_title !!}</div>
                  <div class="post-page__list-item-date">{!! date('d.m.Y', strtotime($item->post_date)); !!}</div>
                  @if($item->post_excerpt)<div class="post-page__list-item-desc">{!! $item->post_excerpt !!}</div>@endif
                  <div class="post-page__list-item-more">
                    Read article&nbsp;
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                      <use xlink:href="#stroke0_2083_2345" fill="#121212" />
                      <mask id="stroke1_2083_2345" maskUnits="userSpaceOnUse" x="1" y="3" width="12" height="12" fill="black">
                        <rect fill="white" x="1" y="3" width="12" height="12" />
                        <use xlink:href="#stroke0_2083_2345" />
                      </mask>
                      <path d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41664V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" stroke-width="0.6" stroke="#121212" mask="url(#stroke1_2083_2345)" />
                      <defs>
                        <path id="stroke0_2083_2345" d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41665V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" fill-rule="evenodd" clip-rule="evenodd" />
                      </defs>
                    </svg>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    @include('partials.booking-form-block')
  @else
    <div class="no-category-page">
      @if (!have_posts())
        <div class="alert alert-warning">
          {{ __('Unfortunately, there is nothing here at the moment.', 'sage') }}
        </div>
        {!! get_search_form(false) !!}
      @else
        <div class="no-category-page__list">
          @while (have_posts()) @php the_post() @endphp
          <h1 class="title">{!! get_the_title() !!}</h1>
          <a href="{!! get_permalink() !!}" class="link">{!! get_permalink() !!}</a>
          @endwhile
        </div>
      @endif

      @include('partials.booking-form-block')
    </div>
  @endif
@endsection
