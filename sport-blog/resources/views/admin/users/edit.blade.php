@extends('layouts.admin')
@section('title', 'Sửa người dùng: ' . $user->name)

@section('content')
<h4 class="text-info mb-4">Sửa người dùng: {{ $user->name }}</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.users._form', ['user' => $user])
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection