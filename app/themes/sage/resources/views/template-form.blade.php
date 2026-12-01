{{--
  Template Name: Template - "Form"
--}}

@extends('layouts.app')

@section('content')
  @php $form = get_field('form') @endphp
  @php $currentlang = get_bloginfo('language'); @endphp
  <div class="form-page">
    <div class="form-page__header">
      @if($form['form_heading'])
        <h1 class="form-page__heading">{!! $form['form_heading'] !!}</h1>
      @else
        <h1 class="form-page__heading">{!! the_title() !!}</h1>
      @endif
    </div>
    <div class="form-page__main">
      <aside class="form-page__main-sidebar">
        @if($form['form_sidebar_title'])<div class="form-page__main-sidebar-title">{!! $form['form_sidebar_title'] !!}</div>@endif
        @if($form['form_sidebar_text'])<div class="form-page__main-sidebar-text">{!! $form['form_sidebar_text'] !!}</div>@endif
      </aside>
      <div class="form-page__main-content">
        @if($form['form_main_title'])<div class="form-page__main-content-title">{!! $form['form_main_title'] !!}</div>@endif
        <div class="form-page__main-content-item">
          {!! do_shortcode($form['form_shortcode']) !!}
        </div>
      </div>
    </div>
  </div>
@endsection

{{-- СТИЛИ CSS --}}
<link rel="stylesheet" href="/app/themes/sage/other/css/form.css">

{{-- СКРИПТЫ JS --}}
<script src="/app/themes/sage/other/js/form.js"></script>
