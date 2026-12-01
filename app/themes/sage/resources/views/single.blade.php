@extends('layouts.app')

@php $single_news = get_field('single_news') @endphp

@section('content')
  <div class="blog-page">
    <div class="blog-page__wrapper">
      <div class="blog-page__header">
        @if (function_exists('yoast_breadcrumb'))
          {!! yoast_breadcrumb('<div class="breadcrumbs">', '</div>'); !!}
        @endif
        <h1 class="blog-page__header-title">{!! get_the_title() !!}</h1>
        <div class="blog-page__header-date">{!! get_the_date(); !!}</div>
      </div>
      <article class="blog-page__main">
        <div class="blog-page__main-image">
          @if($single_news['single_news_image'])
            <img class="blog-page__main-image-img" src="{!! $single_news['single_news_image'] !!}"
                 alt="{!! get_the_title() !!}">
          @else
            <img class="blog-page__main-image-img" src="{!! get_the_post_thumbnail_url() !!}"
                 alt="{!! get_the_title() !!}">
          @endif
        </div>

        <div class="blog-page__main-content">
          {!! get_the_content() !!}
        </div>

        @if($single_news['single_news_footer_title'] || $single_news['single_news_footer_list'])
        <div class="blog-page__main-footer">
          <h3 class="blog-page__main-footer-title">{!! $single_news['single_news_footer_title'] !!}</h3>
          <div class="blog-page__main-footer-content">
            @foreach($single_news['single_news_footer_list'] as $single_news_item)
              <a href="{!! $single_news_item['single_news_footer_file'] !!}" class="blog-page__main-footer-item" target="_blank" rel="nofollow noopener noreferrer">
                {!! $single_news_item['single_news_footer_file_name'] !!}
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10 2V13M14.5 8.5L10 13L5.5 8.5M3 18H17" stroke-width="1.5" stroke="#121212" />
                </svg>
              </a>
            @endforeach
          </div>
        </div>
        @endif
      </article>
    </div>
    <aside class="blog-page__aside">
      <h2 class="blog-page__aside-title">More Articles</h2>
      <div class="blog-page__aside-content">
        @php
          $news_page = get_posts(array(
          'numberposts' => 3,
          'orderby'     => 'rand ',
          'order'       => 'ASC',
          'exclude'     => $post->ID,
        ));
        @endphp
        @foreach( $news_page as $item)
          <div class="blog-page__aside-item">
            <a class="blog-page__aside-item-link" href="{!! get_permalink($item->ID) !!}">
              <div class="blog-page__aside-item-image">
                <img class="blog-page__main-image-img" src="{!! get_the_post_thumbnail_url($item,'post-thumbnail') !!}"
                     alt="">
              </div>
              <div class="blog-page__aside-item-title">{!! $item->post_title !!}</div>
              <div class="blog-page__aside-item-date">{!! date('d.m.Y', strtotime($item->post_date)); !!}</div>
            </a>
          </div>
        @endforeach
      </div>
    </aside>
  </div>

  @include('partials.booking-form-block')
@endsection
