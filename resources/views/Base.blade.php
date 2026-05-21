<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LARANA PERFUME - Thế giới nước hoa chính hãng')</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="icon" type="image/png" href="{{ asset('img/Logo.png') }}">
    <link rel="stylesheet" href="{{ asset('parfumerie.css') }}?v={{ time() }}">

    @stack('styles')
</head>

<body>
    <!-- Header -->
    <header>
        <!-- Top bar -->
        <div class="top-bar">
            <div class="top-bar-container">
                <!-- Left -->
                <div class="top-search-container">
                    <form id="searchForm" class="top-search-box" action="{{ route('search') }}" method="get"
                        onsubmit="return true;">
                        <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm hoặc thương hiệu..."
                            autocomplete="off" />
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                    <div id="searchResults" class="search-results" aria-live="polite"></div>
                </div>

                <!-- Cente -->
                <a href="{{ route('home') }}" class="header-logo">
                    <span class="header-logo-text">LARANA PERFUME</span>
                </a>

                <!-- Right -->
                <div class="header-utils">
                    <div class="user-greeting" style="position: relative;">
                        @if (auth()->check())
                            <div class="user-dropdown-trigger"
                                style="cursor: pointer; display: flex; align-items: center; gap: 5px; font-weight: 600;">
                                Xin chào, {{ auth()->user()->name }} <i class="fa fa-caret-down"></i>
                            </div>
                            <div class="user-dropdown-menu">
                                <a href="{{ route('account') }}"><i class="fa fa-user"></i> Hồ sơ tài khoản</a>
                                @if (auth()->user()->role == 'admin')
                                    <a href="{{ route('admin.dashboard') }}"><i class="fa fa-cogs"></i> Quản lý
                                        Admin</a>
                                @endif
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                        class="fa fa-sign-out-alt"></i> Đăng xuất</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        @else
                            Xin chào, Khách / <a href="{{ route('login') }}"
                                style="font-weight: 600; text-decoration: underline;">Đăng nhập</a>
                        @endif
                    </div>

                    <!-- Wishlist icon link -->
                    <a href="{{ route('account') }}" class="util-icon" title="Sản phẩm yêu thích">
                        <i class="fa-regular fa-heart"></i>
                    </a>

                    <!-- Cart icon with glowing badge -->
                    <a href="{{ route('cart') }}" class="util-icon" title="Giỏ hàng">
                        <i class="fa fa-shopping-cart"></i>
                        @php
                            $cartCount = 0;
                            if (auth()->check()) {
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                            }
                        @endphp
                        @if ($cartCount > 0)
                            <span class="badge" id="global-cart-badge">{{ $cartCount }}</span>
                        @else
                            <span class="badge" id="global-cart-badge" style="display: none;">0</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        <!-- Sub navigation menu -->
        <nav class="nav-menu">
            <ul class="menu">
                <li><a href="{{ route('home') }}">Trang chủ</a></li>
                <li><a href="{{ route('about') }}">Giới thiệu</a></li>
                <li><a href="{{ route('brand') }}">Thương hiệu</a></li>
                <li style="position: relative;">
                    <a href="{{ route('products.list') }}">Sản phẩm <i class="fa-solid fa-angle-down"
                            style="font-size: 10px; margin-left: 2px;"></i></a>
                    <ul class="submenu">
                        <li><a href="{{ route('products.gender', ['gender' => 'nam']) }}">Nước hoa nam</a></li>
                        <li><a href="{{ route('products.gender', ['gender' => 'khac']) }}">Nước hoa nữ</a></li>
                        <li><a href="{{ route('products.gender', ['gender' => 'unisex']) }}">Nước hoa unisex</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('blog') }}">Blog nước hoa</a></li>
                <li><a href="#contact">Liên hệ</a></li>
            </ul>
        </nav>
    </header>

    <!-- Header Spacer for fixed positioning -->
    <div class="header-spacer"></div>

    <!-- Main Content Area -->
    <main>
        @yield('content')
    </main>

    <!-- Chatbot Widget -->
    <div id="chatbot-container">
        <button id="chatbot-toggle-btn" onclick="toggleChatbot()">
            <i class='bx bx-message-alt-dots'></i>
        </button>
        <div id="chatbot-box">
            <div id="chatbot-header">
                <span><i class='bx bx-message-alt-dots'></i> Larana trợ lý ảo</span>
                <button id="chatbot-close" onclick="toggleChatbot()"
                    style="background:none; border:none; color:white; font-size:20px; cursor:pointer;">×</button>
            </div>
            <div id="chatbot-messages"></div>
            <div id="chatbot-input-area">
                <input type="text" id="chatbot-input" placeholder="Nhập tin nhắn..."
                    onkeydown="handleKey(event)" />
                <button onclick="sendMessage()">Gửi</button>
            </div>
        </div>
    </div>

    <!-- Newsletter subscription band -->
    <section class="newsletter-bar">
        <div class="newsletter-container">
            <div class="newsletter-text">
                <h3>Đăng ký nhận ưu đãi đặc biệt</h3>
                <p>Theo dõi Larana để cập nhật những bộ sưu tập nước hoa độc quyền và khuyến mãi lớn.</p>
            </div>
            <form class="newsletter-form" onsubmit="alert('Đăng ký nhận tin thành công! Cảm ơn bạn.'); return false;">
                <input type="email" placeholder="Nhập địa chỉ Email của bạn..." required>
                <button type="submit">ĐĂNG KÝ</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- Col 1: Brand Info -->
            <div class="footer-section">
                <h3>VỀ LARANA PERFUME</h3>
                <p style="margin-top: 15px;">Larana Perfume là đơn vị cung cấp các sản phẩm nước hoa cao cấp chính hãng
                    từ các thương hiệu lớn trên toàn thế giới, cam kết chất lượng chuẩn Authentic 100%.</p>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://pinterest.com" target="_blank"><i class="fab fa-pinterest"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-x-twitter"></i></a>
                </div>
            </div>

            <!-- Col 2: Policy links -->
            <div class="footer-section">
                <h3>CHÍNH SÁCH BÁN HÀNG</h3>
                <ul>
                    <li><a href="#">Chính sách và quy định chung</a></li>
                    <li><a href="#">Chính sách bảo mật thông tin</a></li>
                    <li><a href="#">Chính sách vận chuyển giao nhận</a></li>
                    <li><a href="#">Hình thức mua hàng & thanh toán</a></li>
                </ul>
            </div>

            <!-- Col 3: General links -->
            <div class="footer-section">
                <h3>THÔNG TIN CHUNG</h3>
                <ul>
                    <li><a href="{{ route('about') }}">Giới thiệu về chúng tôi</a></li>
                    <li><a href="{{ route('blog') }}">Blog & Kiến thức nước hoa</a></li>
                    <li><a href="{{ route('products.list') }}">Sản phẩm bán chạy</a></li>
                    <li><a href="{{ route('brand') }}">Các thương hiệu lớn</a></li>
                </ul>
            </div>

            <!-- Col 4: Stores & Addresses -->
            <div class="footer-section" id="contact">
                <h3>HỆ THỐNG CỬA HÀNG</h3>
                <p><i class="fas fa-map-marker-alt" style="color: var(--accent-color); margin-right: 8px;"></i> CS1:
                    Hào Nam, Ô Chợ Dừa, Đống Đa, TP. Hà Nội</p>
                <p><i class="fas fa-phone-alt" style="color: var(--accent-color); margin-right: 8px;"></i> Hotline:
                    0386759355</p>
                <p><i class="fas fa-envelope" style="color: var(--accent-color); margin-right: 8px;"></i> Email:
                    support@laranaperfume.vn</p>
                <p><i class="fas fa-clock" style="color: var(--accent-color); margin-right: 8px;"></i> Mở cửa: 8h30 -
                    21h30 (Hằng ngày)</p>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                <p>© Larana Perfume 2026 | All Rights Reserved. Designed in premium Parfumerie theme.</p>
                <!-- Government badge placeholder -->
                <div style="margin-top: 10px; display: flex; align-items: center; gap: 10px;">
                    <img src="https://web.archive.org/web/20211027170138im_/https://tinnhiemmang.vn/handle_file.php?file_id=tinnhiemmang.vn&type=logo"
                        alt="Đã Đăng Ký Bộ Công Thương"
                        style="height: 36px; border-radius: 4px; background: transparent; filter: brightness(100%);">
                    <span style="font-size: 11px; opacity: 0.6;">Đã thông báo với Bộ Công Thương</span>
                </div>
            </div>
            <div class="payment-logos">
                <i class="fab fa-cc-visa" style="font-size: 28px; opacity: 0.8;"></i>
                <i class="fab fa-cc-mastercard" style="font-size: 28px; opacity: 0.8;"></i>
                <i class="fab fa-cc-jcb" style="font-size: 28px; opacity: 0.8;"></i>
                <i class="fa-solid fa-qrcode" style="font-size: 28px; opacity: 0.8;" title="Chuyển khoản QR"></i>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Main JS logic -->
    <script src="{{ asset('JS/script.js') }}"></script>
    <script src="{{ asset('JS/Product.js') }}"></script>

    @stack('scripts')
</body>

</html>
