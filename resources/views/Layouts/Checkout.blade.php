@extends('Base')

@section('title', 'Thanh toán đơn hàng - LARANA PERFUME')

@push('styles')
<style>
    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 30px;
        max-width: 1280px;
        margin: 40px auto;
        padding: 0 24px;
        align-items: start;
    }

    .checkout-form-box,
    .checkout-summary-box {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 28px;
        box-shadow: var(--shadow-sm);
    }

    .checkout-section-title {
        font-size: 15px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--primary-color);
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 8px;
        margin-bottom: 20px;
        display: inline-block;
    }

    .checkout-form-box .form-group {
        margin-bottom: 18px;
    }

    .checkout-form-box label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 6px;
        color: var(--text-color);
    }

    .checkout-form-box input,
    .checkout-form-box select,
    .checkout-form-box textarea {
        width: 100%;
        padding: 11px 15px;
        border: 1.5px solid #D5D5D5;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        font-family: var(--font-family);
        background: var(--bg-white);
    }

    .checkout-form-box input:focus,
    .checkout-form-box select:focus,
    .checkout-form-box textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(7, 80, 61, 0.08);
    }

    /* Payment method bars */
    .payment-options {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 16px 0 24px;
    }

    .payment-bar {
        display: flex;
        align-items: center;
        gap: 14px;
        border: 1.5px solid var(--border-color);
        border-radius: 10px;
        padding: 14px 18px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: var(--bg-white);
    }

    .payment-bar:hover {
        border-color: var(--primary-color);
        background: #f0faf6;
    }

    .payment-bar.selected {
        border-color: var(--primary-color);
        background: #e6f3ee;
    }

    .payment-bar input[type="radio"] {
        width: 18px;
        height: 18px;
        accent-color: var(--primary-color);
        flex-shrink: 0;
    }

    .payment-bar .payment-info h6 {
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 3px;
        color: var(--text-color);
    }

    .payment-bar .payment-info p {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0;
    }

    .payment-bar .payment-icon {
        margin-left: auto;
        font-size: 22px;
        color: var(--text-muted);
    }

    /* Order summary in sidebar */
    .order-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-color);
        font-size: 13px;
    }

    .order-item-row:last-child {
        border-bottom: none;
    }

    .order-item-img {
        width: 52px;
        height: 52px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        object-fit: contain;
        padding: 3px;
        background: #fafafa;
    }

    .order-item-name {
        flex: 1;
        font-weight: 500;
        line-height: 1.3;
    }

    .order-item-price {
        font-weight: 700;
        color: var(--primary-color);
        white-space: nowrap;
    }

    .order-total-row {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        padding: 8px 0;
    }

    .order-total-row.grand {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary-color);
        border-top: 2px solid var(--border-color);
        margin-top: 8px;
        padding-top: 14px;
    }

    /* Submit button */
    .btn-checkout-submit {
        width: 100%;
        padding: 14px;
        background-color: var(--primary-color);
        color: white;
        border: none;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.25s ease;
        margin-top: 20px;
    }

    .btn-checkout-submit:hover {
        background-color: var(--accent-color);
        box-shadow: 0 4px 14px rgba(7, 80, 61, 0.3);
        transform: translateY(-1px);
    }

    /* QR code modal area */
    #qrModal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.6);
        z-index: 9000;
        align-items: center;
        justify-content: center;
    }

    #qrModal.active {
        display: flex;
    }

    .qr-box {
        background: white;
        border-radius: 16px;
        padding: 32px;
        text-align: center;
        max-width: 380px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .qr-box h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 16px;
        text-transform: uppercase;
    }

    .qr-box #qrcode {
        margin: 16px auto;
    }

    .qr-box p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.5;
    }

    .qr-box .btn-close-qr {
        margin-top: 20px;
        padding: 10px 28px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 20px;
        font-weight: 600;
        cursor: pointer;
    }

    @media (max-width: 900px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div style="background-color: var(--bg-light); padding: 40px 0; min-height: 60vh;">

        <div class="section-header-banner" style="max-width: 1280px; margin: 0 auto 30px;">
            <h2>Thanh toán đơn hàng</h2>
        </div>

        <div class="checkout-layout">

            {{-- LEFT: Shipping info + payment method --}}
            <div class="checkout-form-box">
                <span class="checkout-section-title">Thông tin nhận hàng</span>

                @if(session('success'))
                    <div style="padding:12px 16px; border-radius:8px; margin-bottom:16px; background:#E6F3EE; color:var(--primary-color); border:1px solid #C2F0DD; font-size:13px;">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div style="padding:12px 16px; border-radius:8px; margin-bottom:16px; background:#FFE6E6; color:#D40000; border:1px solid #FFC2C2; font-size:13px;">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="checkoutForm" action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Họ và tên người nhận *</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Nguyễn Văn A" required>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại *</label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="0912 345 678" required>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ giao hàng *</label>
                        <input type="text" name="address" value="{{ old('address', auth()->user()->address ?? '') }}" placeholder="Số nhà, tên đường, phường/xã..." required>
                    </div>
                    <div class="form-group">
                        <label>Tỉnh / Thành phố *</label>
                        <input type="text" name="city" value="{{ old('city', auth()->user()->city ?? '') }}" placeholder="Hà Nội / TP. Hồ Chí Minh..." required>
                    </div>
                    <div class="form-group">
                        <label>Ghi chú đơn hàng</label>
                        <textarea name="note" rows="3" placeholder="Yêu cầu đặc biệt, thời gian nhận hàng...">{{ old('note') }}</textarea>
                    </div>

                    <span class="checkout-section-title" style="margin-top: 10px;">Phương thức thanh toán</span>

                    <div class="payment-options">
                        <label class="payment-bar" id="bar-cod">
                            <input type="radio" name="payment_method" value="COD" checked onchange="switchPayment('COD')">
                            <div class="payment-info">
                                <h6>Thanh toán khi nhận hàng (COD)</h6>
                                <p>Thanh toán bằng tiền mặt khi shipper giao hàng đến tay bạn</p>
                            </div>
                            <i class="fas fa-money-bill-wave payment-icon"></i>
                        </label>

                        <label class="payment-bar" id="bar-qr">
                            <input type="radio" name="payment_method" value="QR" onchange="switchPayment('QR')">
                            <div class="payment-info">
                                <h6>Chuyển khoản QR ngân hàng</h6>
                                <p>Quét mã QR để chuyển khoản qua ứng dụng ngân hàng</p>
                            </div>
                            <i class="fas fa-qrcode payment-icon"></i>
                        </label>
                    </div>

                    <button type="submit" class="btn-checkout-submit" id="placeOrderBtn">
                        <i class="fas fa-check-circle" style="margin-right: 8px;"></i> ĐẶT HÀNG NGAY
                    </button>
                </form>
            </div>

            {{-- RIGHT: Order summary --}}
            <div class="checkout-summary-box">
                <span class="checkout-section-title">Tóm tắt đơn hàng</span>

                <div style="margin-top: 16px;">
                    @if(isset($cartItems) && $cartItems->count() > 0)
                        @foreach($cartItems as $item)
                            <div class="order-item-row">
                                <img class="order-item-img"
                                     src="{{ $item->product_image ?? asset('img/placeholder-product.png') }}"
                                     alt="{{ $item->product_name }}"
                                     onerror="this.src='/img/placeholder-product.png'">
                                <div class="order-item-name">
                                    {{ $item->product_name }}
                                    <small style="display:block; color: var(--text-muted);">x{{ $item->quantity }}</small>
                                </div>
                                <span class="order-item-price">
                                    {{ \App\Helpers\helpers::format($item->subtotal) }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <p style="color: var(--text-muted); font-size: 13px; padding: 12px 0;">Không có sản phẩm nào.</p>
                    @endif
                </div>

                <div style="margin-top: 16px;">
                    <div class="order-total-row">
                        <span style="color: var(--text-muted);">Tạm tính:</span>
                        <span>{{ \App\Helpers\helpers::format($total ?? 0) }}</span>
                    </div>
                    <div class="order-total-row">
                        <span style="color: var(--text-muted);">Phí vận chuyển:</span>
                        <span style="color: #27ae60; font-weight: 600;">MIỄN PHÍ</span>
                    </div>
                    <div class="order-total-row grand">
                        <span>Tổng thanh toán:</span>
                        <span>{{ \App\Helpers\helpers::format($total ?? 0) }}</span>
                    </div>
                </div>

                <div style="margin-top: 16px; padding: 12px; background: #f0faf6; border-radius: 8px; font-size: 12px; color: var(--text-muted);">
                    <i class="fas fa-shield-alt" style="color: var(--primary-color); margin-right: 6px;"></i>
                    Thông tin của bạn được bảo mật tuyệt đối. Larana cam kết không chia sẻ dữ liệu cá nhân.
                </div>
            </div>
        </div>

        {{-- QR Modal --}}
        <div id="qrModal">
            <div class="qr-box">
                <h3><i class="fas fa-qrcode" style="margin-right: 8px;"></i>Quét mã QR thanh toán</h3>
                <div id="qrcode"></div>
                <p>Quét mã QR trên bằng ứng dụng ngân hàng của bạn để chuyển khoản.<br>
                Sau khi thanh toán, nhấn <strong>Đặt hàng ngay</strong> để hoàn tất.</p>
                <button class="btn-close-qr" onclick="document.getElementById('qrModal').classList.remove('active')">Đóng</button>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="{{ asset('JS/Checkout.js') }}"></script>
<script>
    function switchPayment(method) {
        document.querySelectorAll('.payment-bar').forEach(b => b.classList.remove('selected'));
        if (method === 'COD') {
            document.getElementById('bar-cod').classList.add('selected');
        } else {
            document.getElementById('bar-qr').classList.add('selected');
            // Generate QR on demand
            const qrDiv = document.getElementById('qrcode');
            if (!qrDiv.querySelector('canvas')) {
                new QRCode(qrDiv, {
                    text: 'Chuyen khoan Larana Perfume - STK: 0386759355 - NH: VietinBank',
                    width: 200, height: 200
                });
            }
            document.getElementById('qrModal').classList.add('active');
        }
    }
    // Default selected state
    document.getElementById('bar-cod').classList.add('selected');
</script>
@endpush
