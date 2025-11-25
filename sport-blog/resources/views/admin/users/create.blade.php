@extends('layouts.admin')
@section('title', 'Thêm người dùng mới')

@section('content')
<h4 class="text-info mb-4">Thêm người dùng mới</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.users._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="fas fa-user-plus"></i> Tạo người dùng
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection