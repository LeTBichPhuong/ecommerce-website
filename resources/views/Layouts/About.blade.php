@extends('Base')

@section('title', 'Giới thiệu về chúng tôi - LARANA PERFUME')

@section('content')
    <div style="background-color: var(--bg-light); padding: 60px 0;">
        <div class="product-detail container" style="max-width: 800px; margin: 0 auto; padding: 40px 24px; background: var(--bg-white); border-radius: 12px; box-shadow: var(--shadow-sm); text-align: center;">
            <div class="section-header-banner" style="margin-top: 0; margin-bottom: 30px;">
                <h2>Giới thiệu về Larana</h2>
            </div>
            
            <img src="{{ asset('img/Logo.png') }}" alt="Larana Perfume" style="width: 120px; height: 120px; border-radius: 50%; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
            
            <h3 style="font-size: 20px; font-weight: 600; color: var(--primary-color); margin-bottom: 20px; line-height: 1.4;">
                Cảm ơn các bạn rất nhiều vì đã tin tưởng và lựa chọn Larana Perfume
            </h3>
            
            <p style="font-size: 15px; color: #444444; line-height: 1.8; margin-bottom: 24px; text-align: justify;">
                Các bạn có thể đến với LARANA, tâm sự với chúng mình, cùng chia sẻ cảm nhận của các bạn về các loại nước hoa bạn thích. Với các bạn đang đắn đo hay sử dụng lần đầu cũng đừng ngại nhé, mình sẽ cố gắng trả lời các bạn nhiều nhất, review sản phẩm tốt nhất để các bạn chọn được hương thơm ưng ý nhất.
            </p>
            
            <span style="font-size: 16px; font-weight: 700; color: var(--accent-color); letter-spacing: 1px; display: block; text-transform: uppercase;">
                LARANA love you!
            </span>
        </div>
    </div>
@endsection
