@extends('Base')

@section('title', 'Thương hiệu nước hoa chính hãng - LARANA PERFUME')

@push('styles')
    <link rel="stylesheet" href="{{ asset('Brand.css') }}?v={{ time() }}">
@endpush

@section('content')
    <main class="brand-main" style="padding: 40px 0;">
        <div class="product-detail container" style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
            
            <div class="section-header-banner" style="margin-top: 20px;">
                <h2>Danh sách thương hiệu</h2>
            </div>

            <!-- Bộ lọc chữ cái -->
            <ul id="brands-filter" class="letter-filter">
                <li><a data-letter="all" class="all active">ALL BRANDS</a></li>
            </ul>

            <!-- Danh sách thương hiệu -->
            <div id="brand-list" style="margin-bottom: 40px;">
                <!-- JS render các nhóm A, B, C... vào đây -->
            </div>
            
            <!-- Sản phẩm thương hiệu -->
            <div class="brand-products-section">
                @yield('brand-products')
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('JS/Brand.js') }}"></script>
@endpush
