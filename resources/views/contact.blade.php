@extends('layouts.master')

@section('content')
    <h2>Liên hệ với tôi</h2>
    <form>
        <div class="mb-3">
            <label class="form-label">Email của bạn</label>
            <input type="email" class="form-control" placeholder="name@example.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Nội dung</label>
            <textarea class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Gửi đi</button>
    </form>
@endsection