<section>
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Profile Information</h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update your account's profile information.</p>
    </header>

    <form action="{{ route('profile.update') }}" method="POST" class="py-4" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="row g-5">
            <div class="col-lg-4">
                <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                    aria-labelledby="html-label-input-required-tab" tabindex="0">
                    <label for="name" class="form-label">Nama<span class="text-danger ms-1">*</span></label>
                    <input type="text" placeholder="Nama" class="form-control" id="name" required name="name"
                        value="{{ $employee->user->name }}">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                    aria-labelledby="html-label-input-required-tab" tabindex="0">
                    <label for="email" class="form-label">Email<span class="text-danger ms-1">*</span></label>
                    <input type="text" placeholder="Email" class="form-control" id="email" required
                        name="email" value="{{ $employee->user->email }}">
                </div>
            </div>

            <div class="col-lg-4">
                <label for="avatar" class="form-label">Avatar<span class="text-danger ms-1">*</span></label>
                <div class="form-group">
                    <input type="file" id="avatar" name="avatar"
                        class="form-control form-control-icon @error('avatar') is-invalid @enderror" accept="image/*">

                    @error('avatar')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-primary">
                    Save
                </button>
            </div>
        </div>
    </form>
</section>
