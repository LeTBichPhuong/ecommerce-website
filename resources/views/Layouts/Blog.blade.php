@extends('Base')

@section('title', 'Blog kiến thức nước hoa - LARANA PERFUME')

@section('content')
    <div style="background-color: var(--bg-light); padding: 60px 0;">
        <div class="product-detail container" style="max-width: 900px; margin: 0 auto; padding: 40px 24px; background: var(--bg-white); border-radius: 12px; box-shadow: var(--shadow-sm); text-align: center;">
            <div class="section-header-banner" style="margin-top: 0; margin-bottom: 40px;">
                <h2>Góc chia sẻ & Kiến thức</h2>
            </div>
            
            <div class="blog-placeholder" style="padding: 60px 20px;">
                <i class="fa-regular fa-newspaper" style="font-size: 64px; color: var(--text-muted); margin-bottom: 20px; display: block;"></i>
                <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Chưa có thông tin bài viết mới</h3>
                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Chúng tôi sẽ sớm cập nhật các bài viết review, kinh nghiệm chọn mùi hương và kiến thức hữu ích về nước hoa.</p>
                <a href="{{ route('home') }}" class="btn-premium" style="display: inline-flex; align-items: center; gap: 8px; border-radius: 24px; padding: 10px 28px; font-size: 13px; font-weight: 600; border: none; background-color: var(--primary-color); color: var(--bg-white); transition: var(--transition);">
                    <i class="fa fa-home"></i> TRỞ VỀ TRANG CHỦ
                </a>
            </div>
        </div>
    </div>
@endsection
