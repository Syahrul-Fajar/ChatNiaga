@extends($theme.'layouts.deliveryman')
@section('title',trans('Profile'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('deliveryman.dashboard') }}">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Profile & Account")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Profile & Account")</h1>
                </div>
            </div>
        </div>
        <div class="row d-flex justify-content-center">
            <div class="col-lg-9">
                <div class="d-grid gap-3 gap-lg-5">
                    <form method="post" action="{{ route('deliveryman.profile.update.image') }}" enctype="multipart/form-data" id="updateImgRoute">
                        @csrf
                        <div>
                            <div class="profile-cover">
                                <div class="profile-cover-img-wrapper">
                                    <img id="profileCoverImg" class="profile-cover-img"
                                         src="{{ asset('assets/admin/img/img1.jpg') }}"
                                         alt="Image Description">
                                </div>
                            </div>

                            <label class="avatar avatar-xxl avatar-circle avatar-uploader profile-cover-avatar"
                                   for="editAvatarUploaderModal">
                                <img id="editAvatarImgModal" class="avatar-img"
                                     src="{{ getFile($deliveryman->image_driver, $deliveryman->image) }}"
                                     alt="Image Description">
                                <input type="file" class="js-file-attach avatar-uploader-input"
                                       id="editAvatarUploaderModal"
                                       name="image"
                                       data-hs-file-attach-options='{
                                       "textTarget": "#editAvatarImgModal",
                                       "mode": "image",
                                       "targetAttr": "src",
                                       "allowTypes": [".png", ".jpeg", ".jpg"]
                                   }'>
                                <span class="avatar-uploader-trigger">
                                    <i class="bi-pencil-fill avatar-uploader-icon shadow-sm"></i>
                                </span>
                            </label>
                        </div>
                    </form>

                    <form action="{{ route('deliveryman.profile.update')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title h4">@lang("User Information")</h2>
                            </div>
                            <div class="card-body">
                                <div class="row mb-4">
                                    <label for="nameLabel"
                                           class="col-sm-3 col-form-label form-label">@lang("Full Name")</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="name" id="nameLabel"
                                               placeholder="@lang("Enter Your Name")" aria-label="@lang("Enter Your Name")"
                                               value="{{ old("name", $deliveryman->name) }}"
                                               autocomplete="off">
                                        @error('name')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <label for="userNameLabel"
                                           class="col-sm-3 col-form-label form-label">@lang("Username")</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="username" id="userNameLabel"
                                               placeholder="@lang("Username")" aria-label="@lang("Username")"
                                               value="{{ old("username", $deliveryman->username) }}" autocomplete="off">
                                        @error('username')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label for="emailLabel"
                                           class="col-sm-3 col-form-label form-label">@lang("Email")</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control" name="email" id="emailLabel"
                                               placeholder="@lang("Email")" aria-label="@lang("Email")"
                                               value="{{ old("email", $deliveryman->email) }}">
                                        @error('email')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label for="phoneLabel"
                                           class="col-sm-3 col-form-label form-label">@lang("Phone")</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="phone" id="phoneLabel"
                                               placeholder="@lang("Phone")" aria-label="@lang("Phone")"
                                               value="{{ old("phone", $deliveryman->phone) }}" autocomplete="off">
                                        @error('phone')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <label for="addressLineLabel"
                                           class="col-sm-3 col-form-label form-label">@lang("Address")</label>
                                    <div class="col-sm-9">
                                    <textarea class="form-control" cols="30" rows="3" name="address"
                                              placeholder="@lang('Address')">{{ old('address', $deliveryman->address) }}</textarea>
                                        @error('address')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">@lang("Save changes")</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div id="passwordSection" class="card">
                        <div class="card-header">
                            <h4 class="card-title">@lang("Change your password")</h4>
                        </div>
                        <div class="card-body">
                            <form id="changePasswordForm" action="{{ route("deliveryman.profile.update.password") }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-4">
                                    <label for="currentPasswordLabel" class="col-sm-3 col-form-label form-label">
                                        @lang("Current password")</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" name="current_password"
                                               id="currentPasswordLabel" placeholder="@lang("Enter current password")"
                                               aria-label="@lang("Enter current password")">
                                        @error('current_password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <label for="newPassword" class="col-sm-3 col-form-label form-label">
                                        @lang("New password")</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" name="password"
                                               id="newPassword" placeholder="@lang("Enter new password")"
                                               aria-label="@lang("Enter new password")">
                                        @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <label for="confirmNewPassword" class="col-sm-3 col-form-label form-label">
                                        @lang("Confirm new password")</label>

                                    <div class="col-sm-9">
                                        <div class="mb-3">
                                            <input type="password" class="form-control" name="password_confirmation"
                                                   id="confirmNewPassword"
                                                   placeholder="@lang("Confirm your new password")"
                                                   aria-label="@lang("Confirm your new password")">
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">@lang("Save Changes")</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js-lib')
    <script src="{{ asset("assets/admin/js/hs-file-attach.min.js") }}"></script>
@endpush

@push('script')
    <script>
        $(document).ready(function () {
            new HSFileAttach('.js-file-attach')

            $('#editAvatarUploaderModal').change(function() {
                updateImage('editAvatarUploaderModal');
            });
        })


        function getCsrfToken() {
            return $('meta[name="csrf-token"]').attr('content');
        }
        function updateImage(input) {
            var fileInput = document.getElementById(input);
            var file = fileInput.files[0];
            var formData = new FormData();
            formData.append('image', file);

            // AJAX request
            $.ajax({
                url: "{{ route('deliveryman.profile.update.image') }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var imageUrl = response.imageUrl;
                    $('#editAvatarImgModal').attr('src', imageUrl);
                    $('.avatar-img').attr('src', imageUrl);
                    Notiflix.Notify.success(response.message);
                },
            });
        }
    </script>
@endpush


