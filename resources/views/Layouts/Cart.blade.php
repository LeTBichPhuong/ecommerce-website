@extends('Base')

@section('title', 'Giỏ hàng của bạn - LARANA PERFUME')

@push('styles')
    <link rel="stylesheet" href="{{ asset('Cart.css') }}?v={{ time() }}">
@endpush

@section('content')
    <div class="main-content" style="padding: 40px 0; min-height: 50vh;">
        <div class="cart-container" style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
            
            <div class="section-header-banner" style="margin-top: 20px;">
                <h2>Giỏ hàng của bạn</h2>
            </div>

            @if(isset($cartItems) && $cartItems->count() > 0)
                <div class="cart-table-card">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th style="width: 120px;">Hình ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th style="width: 150px; text-align: right;">Đơn giá</th>
                                <th style="width: 120px; text-align: center;">Số lượng</th>
                                <th style="width: 150px; text-align: right;">Thành tiền</th>
                                <th style="width: 80px; text-align: center;">Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr data-id="{{ $item->id }}">
                                    <td>
                                        <img src="{{ $item->product_image ?? asset('img/placeholder-product.png') }}" 
                                             style="width: 70px; height: 70px; object-fit: contain; border: 1px solid var(--border-color); border-radius: 6px; padding: 4px;" 
                                             alt="{{ $item->product_name }}"
                                             onerror="this.src='/img/placeholder-product.png'">
                                    </td>
                                    <td>
                                        <span class="cart-product-title" style="font-weight: 600; font-size: 14px;">{{ $item->product_name }}</span>
                                    </td>
                                    <td style="text-align: right;" class="price" data-price="{{ $item->price_numeric }}" data-price-raw="{{ $item->price }}">
                                        <span style="font-weight: 500;">{{ \App\Helpers\helpers::format($item->price_numeric) }}</span>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="number" 
                                               value="{{ $item->quantity }}" 
                                               min="1" 
                                               class="form-control quantity" 
                                               data-id="{{ $item->id }}" 
                                               style="width: 70px; text-align: center; margin: 0 auto; display: block; padding: 6px; border: 1.5px solid #d5d5d5; border-radius: 6px; outline: none;">
                                    </td>
                                    <td style="text-align: right;" class="subtotal">
                                        <span class="cart-subtotal" style="font-weight: 700; color: var(--primary-color);">{{ \App\Helpers\helpers::format($item->subtotal) }}</span>
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-danger btn-sm remove-item" data-id="{{ $item->id }}" style="background: #E23E3E; border: none; color: white; padding: 6px 10px; border-radius: 4px; cursor: pointer; transition: var(--transition);">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- tổng giá và thanh toán -->
                    <div class="cart-summary-box" style="background: var(--bg-light); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; width: 350px; margin-left: auto;">
                        <h3 style="font-size: 15px; font-weight: 600; text-transform: uppercase; margin-bottom: 16px; border-bottom: 1px solid #D5D5D5; padding-bottom: 8px;">Tổng tiền giỏ hàng</h3>
                        <div class="summary-row" style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px;">
                            <span>Tạm tính:</span>
                            <span style="font-weight: 600;">{{ \App\Helpers\helpers::format($total) }}</span>
                        </div>
                        <div class="summary-row total" style="display: flex; justify-content: space-between; border-top: 1px solid #D5D5D5; padding-top: 12px; font-weight: 700; font-size: 16px; color: var(--primary-color);">
                            <span>Tổng cộng:</span>
                            <span>{{ \App\Helpers\helpers::format($total) }}</span>
                        </div>
                        
                        <button type="button" class="btn-premium" id="checkout-btn" style="width: 100%; margin-top: 15px; border-radius: 24px; padding: 12px 24px; font-size: 13px; font-weight: 600; text-transform: uppercase; border: none; cursor: pointer; background-color: var(--primary-color); color: var(--bg-white); transition: var(--transition);"
                                onclick="window.location.href='{{ route('checkout') }}'">
                            TIẾN HÀNH THANH TOÁN <i class="fa-solid fa-credit-card" style="margin-left: 5px;"></i>
                        </button>
                    </div>
                </div>
            @else
                <div class="text-center py-5" style="text-align: center; padding: 80px 0; background: var(--bg-white); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: var(--shadow-sm);">
                    <i class="fa fa-shopping-cart fa-5x text-muted mb-4" style="font-size: 64px; color: var(--text-muted); margin-bottom: 20px;"></i>
                    <h3 style="font-size: 20px; font-weight: 600; margin-bottom: 8px;">Giỏ hàng của bạn đang trống</h3>
                    <p class="text-muted" style="color: var(--text-muted); margin-bottom: 24px;">Hãy khám phá các sản phẩm nước hoa cao cấp của chúng tôi để mua sắm ngay.</p>
                    <a href="{{ route('products.list') }}" class="btn-premium" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 24px; padding: 10px 28px; font-size: 13px; font-weight: 600; border: none; background-color: var(--primary-color); color: var(--bg-white); transition: var(--transition);">
                        <i class="fa fa-shopping-bag"></i> MUA SẮM NGAY
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('JS/Cart.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endpush
