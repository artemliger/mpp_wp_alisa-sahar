@extends('layouts.app')

@section('content')
  <div class="not-found-page">
    <div class="not-found-page__main">
      @if (!have_posts())
        <div class="not-found-page__code">
          Ошибка 404
        </div>
        <div class="not-found-page__warning">
          {{ __('Извините, но страница, которую вы пытались просмотреть, не существует.', 'sage') }}
        </div>
        <a href="/" class="not-found-page__button button">На главную</a>
      @endif
    </div>
  </div>
@endsection
