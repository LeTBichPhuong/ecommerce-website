@extends('Base')

@section('title', 'Đăng nhập tài khoản - LARANA PERFUME')

@section('content')
    <div style="background-color: var(--bg-light); padding: 60px 0; min-height: 60vh; display: flex; align-items: center; justify-content: center;">
        <div class="auth-container" style="max-width: 450px; width: 100%; padding: 40px 30px; border: 1px solid var(--border-color); border-radius: 12px; box-shadow: var(--shadow-md); background: var(--bg-white); margin: 0 auto;">
            
            <div class="auth-header" style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-size: 22px; font-weight: 600; color: var(--primary-color); text-transform: uppercase; letter-spacing: 1px;">Đăng nhập</h2>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 6px;">Chào mừng bạn trở lại với Larana Perfume</p>
            </div>

            <!-- Hiển thị thông báo từ Session -->
            @if(session('success'))
                <div class="alert alert-success" style="padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; background-color: #E6F3EE; color: var(--primary-color); border: 1px solid #C2F0DD;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; background-color: #FFE6E6; color: #D40000; border: 1px solid #FFC2C2;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; background-color: #FFE6E6; color: #D40000; border: 1px solid #FFC2C2;">
                    <ul style="margin: 0; padding-left: 16px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 1px;">Tên đăng nhập</label>
                    <input id="username" name="username" type="text" class="form-control" placeholder="Nhập tên tài khoản..." value="{{ old('username') }}" required style="width: 100%; padding: 12px 16px; border: 1.5px solid #D5D5D5; border-radius: 8px; outline: none; font-size: 14px; transition: var(--transition);" />
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 1px;">Mật khẩu</label>
                    <input id="password" name="password" type="password" class="form-control" placeholder="Nhập mật khẩu..." required style="width: 100%; padding: 12px 16px; border: 1.5px solid #D5D5D5; border-radius: 8px; outline: none; font-size: 14px; transition: var(--transition);" />
                </div>
                
                <div style="text-align: right; margin-bottom: 24px;">
                    <a href="{{ route('password.request') }}" style="font-size: 13px; color: var(--text-muted); text-decoration: underline;">Quên mật khẩu?</a>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn-premium" style="width: 100%; border-radius: 24px; padding: 12px; font-size: 13px; font-weight: 600; text-transform: uppercase; border: none; cursor: pointer; background-color: var(--primary-color); color: var(--bg-white); transition: var(--transition);">
                        ĐĂNG NHẬP <i class="fa-solid fa-right-to-bracket" style="margin-left: 5px;"></i>
                    </button>
                </div>
            </form>

            <div style="text-align: center; margin-top: 24px; font-size: 14px; color: var(--text-muted);">
                <span>Bạn chưa có tài khoản? <a href="{{ route('signup') }}" style="color: var(--primary-color); font-weight: 600; text-decoration: underline;">Đăng ký ngay</a></span>
            </div>
        </div>
    </div>
@endsection
