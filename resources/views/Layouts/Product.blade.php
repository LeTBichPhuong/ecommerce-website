@extends('Base')

@section('title')
    @yield('title', 'LARANA PERFUME - Sản phẩm nước hoa chính hãng')
@endsection

@push('styles')
    <!-- Propagate any legacy MasterCSS pushed by children views -->
    @stack('MasterCSS')
@endpush

@section('content')
    <!-- Render main list section if defined -->
    @yield('master')
    
    <!-- Render product details section if defined -->
    @yield('content')
@endsection
