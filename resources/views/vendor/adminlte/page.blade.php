@extends('adminlte::master')
@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')
@section('classes_body', $layoutHelper->makeBodyClasses())
@section('body_data', $layoutHelper->makeBodyData())
@php
    $fixedFooter = $layoutHelper->isFixedFooterEnabled();
@endphp
@section('body')<div class="skip-links"><a href="#main" class="skip-link">{{ __('adminlte::adminlte.skip_to_content') }}</a><a href="#navigation" class="skip-link">{{ __('adminlte::adminlte.skip_to_navigation') }}</a></div><div class="{{ $layoutHelper->makeWrapperClasses() }}">@if($preloaderHelper->isPreloaderEnabled())
@include('adminlte::partials.common.preloader')
@endif
@if($layoutHelper->isLayoutTopnavEnabled())
@include('adminlte::partials.navbar.navbar-layout-topnav')
@else
@include('adminlte::partials.navbar.navbar')
@endif
@if(!$layoutHelper->isLayoutTopnavEnabled())
@include('adminlte::partials.sidebar.left-sidebar')
@endif
@empty($iFrameEnabled)
@include('adminlte::partials.cwrapper.cwrapper-default')
@else
@include('adminlte::partials.cwrapper.cwrapper-iframe')
@endempty
@if($fixedFooter || View::hasSection('footer'))
@include('adminlte::partials.footer.footer')
@endif
@if($layoutHelper->isRightSidebarEnabled())
@include('adminlte::partials.sidebar.right-sidebar')
@endif
</div>@stop
@section('adminlte_css')
@stack('css')
@yield('css')
@stop
@section('adminlte_js')
@stack('js')
@yield('js')
@stop