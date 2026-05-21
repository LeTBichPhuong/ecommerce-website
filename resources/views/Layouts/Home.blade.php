@extends('Base')

@section('title', 'LARANA PERFUME - Cửa hàng nước hoa chính hãng cao cấp')

@push('styles')
    <style>
        .hero-banner-container {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-bottom: 3px solid var(--accent-color);
        }

        .hero-banner-container img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 12s ease;
        }

        .hero-banner-container:hover img {
            transform: scale(1.05);
        }

        .slider {
            display: none;
            gap: 16px;
            padding: 10px 4px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .slider::-webkit-scrollbar {
            display: none;
        }

        .slider.active {
            display: flex;
        }

        .slider-container {
            position: relative;
            margin: 20px 0 40px;
        }

        .slider .product {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 16px;
            text-align: center;
            width: 220px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 330px;
            transition: var(--transition);
            position: relative;
        }

        .slider .product:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-md);
            transform: translateY(-4px);
        }

        .slider .product img {
            height: 160px;
            width: 100%;
            object-fit: contain;
            margin-bottom: 12px;
            transition: var(--transition);
        }

        .slider .product:hover img {
            transform: scale(1.05);
        }

        .slider .product h3 {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .slider .product p {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-color);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 8px;
            height: 36px;
        }

        .slider .price-box {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .slider .price-box .original-price {
            font-size: 11px;
            color: var(--text-muted);
            text-decoration: line-through;
        }

        .slider .price-box .discounted-price {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-color);
        }
    </style>
@endpush

@section('content')
    <section class="hero-banner-container">
        <a href="{{ route('products.list') }}">
            <img src="{{ asset('img/Banner.PNG') }}" alt="Larana Perfume Banner"
                onerror="this.src='https://placehold.co/1920x600/07503d/ffffff?text=LARANA+PERFUME+BANNER';">
        </a>
    </section>
    <div class="section-header-banner">
        <h2>Thương hiệu nước hoa nổi tiếng</h2>
    </div>
    <section class="brands-container">
        <div class="brand-grid">
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fas fa-spinner fa-spin" style="font-size: 24px;"></i> Đang tải danh sách thương hiệu...
            </div>
        </div>
    </section>

    <hr class="section-divider">

    <section class="home-row-section">
        <div class="home-row-box">
            <img src="{{ asset('img/Nuoc-hoa-nam.png') }}" alt="Nước hoa nam Collection"
                onerror="this.src='https://placehold.co/400x300/f0faf6/07503d?text=Nam+Perfume';">
            <h3>Nước hoa Nam</h3>
            <a href="{{ route('products.gender', 'nam') }}">KHÁM PHÁ</a>
        </div>
        <div class="home-row-box">
            <img src="{{ asset('img/Nuoc-hoa-unisex.png') }}" alt="Nước hoa Unisex Collection"
                onerror="this.src='https://placehold.co/400x300/f0faf6/07503d?text=Unisex+Perfume';">
            <h3>Nước hoa Unisex</h3>
            <a href="{{ route('products.gender', 'unisex') }}">KHÁM PHÁ</a>
        </div>
        <div class="home-row-box">
            <img src="{{ asset('img/Nuoc-hoa-nu.png') }}" alt="Nước hoa Nữ Collection"
                onerror="this.src='https://placehold.co/400x300/f0faf6/07503d?text=Nu+Perfume';">
            <h3>Nước hoa Nữ</h3>
            <a href="{{ route('products.gender', 'khac') }}">KHÁM PHÁ</a>
        </div>
    </section>

    <hr class="section-divider">
    <div class="section-header-banner">
        <h2>Sản phẩm nổi bật</h2>
    </div>
    <section class="products-container">
        <div class="tabs-container">
            <button class="tab-btn active" data-tab="nam" onclick="showTab('nam', event)">NƯỚC HOA NAM</button>
            <button class="tab-btn" data-tab="nu" onclick="showTab('nu', event)">NƯỚC HOA NỮ</button>
            <button class="tab-btn" data-tab="unisex" onclick="showTab('unisex', event)">UNISEX</button>
        </div>
        <div class="slider-container">
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fas fa-spinner fa-spin" style="font-size: 24px;"></i> Đang tải sản phẩm nổi bật...
            </div>
        </div>

        <div class="show-all-container">
            <a href="{{ route('products.list') }}" class="btn-premium">XEM TẤT CẢ SẢN PHẨM <i
                    class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

    <section class="why-choose-section">
        <div class="why-choose-container">
            <div class="why-choose-grid">
                <div class="why-choose-card">
                    <i class="fas fa-credit-card"></i>
                    <h3>Thành viên thân thiết</h3>
                    <p>Khách hàng VIP vàng được giảm thêm 5% cho tất cả đơn hàng. Thành viên bạc nhận ngay ưu đãi giảm 3%
                        trọn đời.</p>
                </div>
                <div class="why-choose-card">
                    <i class="fas fa-shipping-fast"></i>
                    <h3>Freeship toàn quốc</h3>
                    <p>Miễn phí vận chuyển cho tất cả đơn hàng trên toàn quốc. Đảm bảo giao hàng nhanh chóng, an toàn tận
                        tay khách hàng.</p>
                </div>
                <div class="why-choose-card">
                    <i class="fas fa-award"></i>
                    <h3>Sản phẩm chính hãng</h3>
                    <p>Cam kết authentic 100%, sản phẩm được mua trực tiếp tại các showroom quốc tế uy tín, phát hiện fake
                        hoàn tiền gấp đôi.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
