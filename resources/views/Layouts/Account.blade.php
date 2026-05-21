@extends('Base')

@section('title', 'Tài khoản của tôi - LARANA PERFUME')

@push('styles')
    <style>
        .account-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
            max-width: 1280px;
            margin: 40px auto;
            padding: 0 24px;
            min-height: 60vh;
        }

        .account-sidebar {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            box-shadow: var(--shadow-sm);
            height: fit-content;
        }

        .account-sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .account-sidebar-menu li {
            margin-bottom: 8px;
        }

        .account-sidebar-menu li a {
            display: block;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-color);
            transition: var(--transition);
        }

        .account-sidebar-menu li a:hover,
        .account-sidebar-menu li a.active {
            background-color: #E6F3EE;
            color: var(--primary-color);
            font-weight: 600;
        }

        .account-content {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 32px;
            box-shadow: var(--shadow-sm);
        }

        .account-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .account-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .account-section h2 {
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--primary-color);
            margin-bottom: 24px;
            border-bottom: 1.5px solid var(--border-color);
            padding-bottom: 10px;
        }

        .order-card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .order-header h3 {
            font-size: 15px;
            font-weight: 600;
        }

        .order-date {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-pending {
            background-color: #FFF6E6;
            color: #D48C00;
        }

        .badge-processing {
            background-color: #E6F0FF;
            color: #0055D4;
        }

        .badge-shipping {
            background-color: #E6FFF6;
            color: #00B36B;
        }

        .badge-completed {
            background-color: #E6FAF2;
            color: var(--primary-color);
        }

        .badge-cancelled {
            background-color: #FFE6E6;
            color: #D40000;
        }

        .order-items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .order-items-table th {
            background-color: var(--bg-light);
            padding: 8px 12px;
            font-size: 12px;
            color: var(--text-muted);
            text-align: left;
        }

        .order-items-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            font-size: 13px;
        }

        .product-thumb {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border: 1px solid var(--border-color);
            border-radius: 6px;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
        }

        .btn-outline-danger {
            border: 1.5px solid #E23E3E;
            background: transparent;
            color: #E23E3E;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-outline-danger:hover {
            background: #E23E3E;
            color: var(--bg-white);
        }

        .hidden {
            display: none;
        }

        .account-section button[type="button"],
        .account-section button[type="submit"] {
            background-color: var(--primary-color);
            color: var(--bg-white);
            border: none;
            padding: 10px 24px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .account-section button[type="button"]:hover,
        .account-section button[type="submit"]:hover {
            background-color: var(--accent-color);
        }

        /* Alert styling */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background-color: #E6FAF2;
            color: var(--primary-color);
            border: 1px solid #C2F0DD;
        }

        .alert-danger {
            background-color: #FFE6E6;
            color: #D40000;
            border: 1px solid #FFC2C2;
        }
    </style>
@endpush

@section('content')
    <div style="background-color: var(--bg-light); padding: 40px 0;">

        <div class="section-header-banner" style="max-width: 1280px; margin: 0 auto 30px;">
            <h2>Tài khoản của tôi</h2>
        </div>

        <div class="account-layout">
            <!-- Sidebar -->
            <aside class="account-sidebar">
                <ul class="account-sidebar-menu">
                    <li><a href="#" data-section="info" class="active"><i class="fa fa-user"
                                style="margin-right: 8px;"></i> Thông tin chung</a></li>
                    <li><a href="#" data-section="orders"><i class="fa fa-shopping-bag"
                                style="margin-right: 8px;"></i> Đơn hàng đã mua</a></li>
                    <li><a href="#" data-section="address"><i class="fa fa-map-marker-alt"
                                style="margin-right: 8px;"></i> Địa chỉ giao hàng</a></li>
                    <li><a href="#" data-section="downloads"><i class="fa fa-download" style="margin-right: 8px;"></i>
                            Tệp tải xuống</a></li>
                    <li>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            style="color: #D40000;">
                            <i class="fa-solid fa-right-from-bracket" style="margin-right: 8px;"></i> Đăng xuất
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </aside>

            <!-- Main -->
            <section class="account-content">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 16px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Thông tin tài khoản -->
                <div id="info" class="account-section active">
                    <h2>Thông tin tài khoản</h2>
                    <div style="margin-bottom: 24px; font-size: 14px;">
                        <p style="margin-bottom: 8px;"><strong>Tên đăng nhập:</strong> {{ Auth::user()->username }}</p>
                        <p style="margin-bottom: 8px;"><strong>Họ và tên:</strong> {{ Auth::user()->name }}</p>
                        <p><strong>Địa chỉ Email:</strong> {{ Auth::user()->email }}</p>
                    </div>

                    <button type="button" onclick="toggleForm('passwordForm')">ĐỔI MẬT KHẨU</button>

                    <form id="passwordForm" action="{{ route('account.changePassword') }}" method="POST" class="hidden"
                        style="margin-top: 24px; max-width: 450px;">
                        @csrf
                        <div class="form-group">
                            <label>Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Mật khẩu mới</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Nhập lại mật khẩu mới</label>
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit">CẬP NHẬT MẬT KHẨU</button>
                    </form>
                </div>

                <!-- Đơn hàng -->
                <div id="orders" class="account-section">
                    <h2>Đơn hàng của tôi</h2>

                    @if ($orders->isEmpty())
                        <div style="text-align: center; padding: 40px 0;">
                            <i class="fa fa-shopping-bag fa-3x text-muted"
                                style="font-size: 48px; color: var(--text-muted); margin-bottom: 16px; display: block;"></i>
                            <p style="color: var(--text-muted); margin-bottom: 20px;">Bạn chưa có đơn hàng nào tại cửa hàng.
                            </p>
                            <a href="{{ route('products.list') }}" class="btn-premium"
                                style="display: inline-flex; border-radius: 20px; font-size: 12px; padding: 8px 24px;">Mua
                                sắm ngay</a>
                        </div>
                    @else
                        @foreach ($orders as $order)
                            <div class="order-card">
                                <div class="order-header">
                                    <div>
                                        <h3>Đơn hàng #{{ $order->id }}</h3>
                                        <p class="order-date">
                                            <i class="fa fa-calendar" style="margin-right: 4px;"></i>
                                            Ngày đặt:
                                            {{ $order->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="order-status">
                                        <span class="badge badge-{{ $order->status }}">
                                            @switch($order->status)
                                                @case('pending')
                                                    Chờ xử lý
                                                @break

                                                @case('processing')
                                                    Đang xử lý
                                                @break

                                                @case('shipping')
                                                    Đang vận chuyển
                                                @break

                                                @case('completed')
                                                    Hoàn thành
                                                @break

                                                @case('cancelled')
                                                    Đã hủy
                                                @break

                                                @default
                                                    {{ ucfirst($order->status) }}
                                            @endswitch
                                        </span>
                                    </div>
                                </div>

                                @if ($order->items && $order->items->count() > 0)
                                    <table class="order-items-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 70px;">Ảnh</th>
                                                <th>Sản phẩm</th>
                                                <th style="width: 80px; text-align: center;">SL</th>
                                                <th style="width: 120px; text-align: right;">Đơn giá</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->items as $item)
                                                <tr>
                                                    <td>
                                                        <img src="{{ $item->product_image ?? asset('img/placeholder-product.png') }}"
                                                            alt="{{ $item->product_name }}" class="product-thumb"
                                                            onerror="this.src='/img/placeholder-product.png'">
                                                    </td>
                                                    <td>
                                                        <span style="font-weight: 500;">{{ $item->product_name }}</span>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        x{{ $item->quantity }}
                                                    </td>
                                                    <td style="text-align: right; font-weight: 600;">
                                                        {{ $item->price }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <p style="color: var(--text-muted); font-size: 13px;">Không tìm thấy thông tin sản phẩm.
                                    </p>
                                @endif

                                <div class="order-footer">
                                    <div>
                                        <span>Thanh toán:</span>
                                        <strong>
                                            @if ($order->payment_method == 'COD')
                                                Nhận hàng thanh toán (COD)
                                            @elseif($order->payment_method == 'QR')
                                                Chuyển khoản QR ngân hàng
                                            @else
                                                {{ $order->payment_method }}
                                            @endif
                                        </strong>
                                    </div>
                                    <div>
                                        <span>Tổng thanh toán:</span>
                                        <strong
                                            style="color: #D40000; font-size: 16px;">{{ \App\Helpers\helpers::format($order->total) }}</strong>
                                    </div>

                                    @if ($order->status == 'pending')
                                        <button class="btn-outline-danger cancel-order"
                                            data-order-id="{{ $order->id }}">
                                            <i class="fa fa-times"></i> Hủy đơn hàng
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <!-- Tệp tải xuống -->
                <div id="downloads" class="account-section">
                    <h2>Tệp tải xuống</h2>
                    <p style="color: var(--text-muted); font-size: 13px;">Chưa có tài liệu hay tệp tin nào có sẵn để tải
                        xuống.</p>
                </div>

                <!-- Địa chỉ -->
                <div id="address" class="account-section">
                    <h2>Địa chỉ nhận hàng</h2>
                    <div style="margin-bottom: 24px; font-size: 14px;">
                        @if (empty($user->address))
                            <p style="color: var(--text-muted);">Bạn chưa thiết lập thông tin địa chỉ nhận hàng mặc định.
                            </p>
                        @else
                            <p style="margin-bottom: 8px;"><strong>Địa chỉ:</strong> {{ $user->address }}</p>
                            <p style="margin-bottom: 8px;"><strong>Thành phố / Tỉnh:</strong> {{ $user->city }}</p>
                            <p><strong>Số điện thoại:</strong> {{ $user->phone }}</p>
                        @endif
                    </div>

                    <button type="button" onclick="toggleForm('addressForm')">CẬP NHẬT ĐỊA CHỈ</button>

                    <form id="addressForm" action="{{ route('account.update.address') }}" method="POST" class="hidden"
                        style="margin-top: 24px; max-width: 450px;">
                        @csrf
                        <div class="form-group">
                            <label>Địa chỉ nhận hàng</label>
                            <input type="text" name="address" value="{{ old('address', $user->address) }}"
                                class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Thành phố / Tỉnh</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}"
                                class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Số điện thoại liên hệ</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="form-control" required>
                        </div>

                        <button type="submit">LƯU ĐỊA CHỈ</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle hidden forms dynamically (password/address change)
        function toggleForm(id) {
            const form = document.getElementById(id);
            if (form) {
                form.classList.toggle('hidden');
            }
        }

        // Sidebar navigation tabs dynamic handler
        document.addEventListener("DOMContentLoaded", function() {
            const sidebarLinks = document.querySelectorAll(".account-sidebar-menu a[data-section]");
            const sections = document.querySelectorAll(".account-section");

            sidebarLinks.forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();

                    // Remove active class from all links
                    sidebarLinks.forEach(l => l.classList.remove("active"));
                    // Add active to current link
                    this.classList.add("active");

                    // Hide all sections
                    sections.forEach(s => s.classList.remove("active"));

                    // Show selected section
                    const sectionId = this.getAttribute("data-section");
                    const targetSection = document.getElementById(sectionId);
                    if (targetSection) {
                        targetSection.classList.add("active");
                    }
                });
            });
        });
    </script>
@endpush
