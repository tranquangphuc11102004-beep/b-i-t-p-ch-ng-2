@extends('layouts.master')

@section('content')
    {{-- Phần Hero (Giới thiệu chính) --}}
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm border mt-4">
        <div class="container-fluid py-5 text-center">
            {{-- Tiêu đề lớn và đậm --}}
            <h1 class="display-4 fw-bold text-primary">Xin chào, tôi là Trần Quang Phúc 👋</h1>
            
            {{-- Dòng mô tả ngắn gọn --}}
            <p class="col-md-8 fs-4 mx-auto text-secondary">
                Sinh viên Công nghệ Thông tin | Đam mê Laravel & AI Integration
            </p>
            
            <hr class="my-4 mx-auto" style="width: 50%;">
            
            <p class="mb-4">Chào mừng bạn đến với không gian sáng tạo của tôi. Nơi tôi lưu trữ các bài tập và dự án thực tế.</p>
            
            {{-- Nút bấm kêu gọi hành động (Call to Action) --}}
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('projects') }}" class="btn btn-primary btn-lg px-4 gap-3 shadow">
                    🚀 Xem dự án của tôi
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-dark btn-lg px-4">
                    📩 Liên hệ ngay
                </a>
            </div>
        </div>
    </div>

    {{-- Phần Kỹ năng / Điểm nổi bật (3 cột) --}}
    <div class="row align-items-md-stretch mb-5">
        <div class="col-md-4 mb-3">
            <div class="h-100 p-4 text-white bg-primary rounded-3 shadow-sm">
                <h2>💻 Lập trình Web</h2>
                <p>Xây dựng các ứng dụng web mạnh mẽ với PHP và Laravel Framework theo mô hình MVC chuẩn chỉnh.</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="h-100 p-4 bg-light border rounded-3 shadow-sm">
                <h2>🤖 Tích hợp AI</h2>
                <p>Nghiên cứu cách kết hợp Google Gemini API vào website để tạo ra các tính năng thông minh.</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="h-100 p-4 text-white bg-dark rounded-3 shadow-sm">
                <h2>🎨 Giao diện UI/UX</h2>
                <p>Sử dụng Bootstrap và tư duy thiết kế để tạo ra trải nghiệm người dùng thân thiện và hiện đại.</p>
            </div>
        </div>
    </div>
@endsection