<div class="row">
    <div class="col-md-8">
        <div class="mb-3">
            <label class="form-label fw-bold">Họ tên</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name ?? '') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email ?? '') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Mật khẩu @if(!isset($user)) <span class="text-danger">*</span>@endif</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ isset($user) ? 'Để trống nếu không đổi' : '' }}" 
                   {{ !isset($user) ? 'required' : '' }}>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
    </div>

    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Avatar</label>
            <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*">
            @if(isset($user) && $user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" class="mt-2 img-thumbnail" style="max-height: 120px;">
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Quyền hạn</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="1" {{ old('role', $user->role ?? '') == 1 ? 'selected' : '' }}>Admin</option>
                <option value="2" {{ old('role', $user->role ?? '') == 2 ? 'selected' : '' }}>Tác giả</option>
                <option value="3" {{ old('role', $user->role ?? '') == 3 ? 'selected' : '' }}>Người dùng</option>
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>