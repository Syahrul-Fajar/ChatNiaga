@extends($theme.'layouts.user')
@section('title',trans('Profile'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.dashboard') }}">@lang("Dashboard")</a>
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
                    <form method="post" action="{{ route('user.profile.update.image') }}" enctype="multipart/form-data" id="updateImgRoute">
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
                                     src="{{ getFile($user->image_driver, $user->image) }}"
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

                    <form action="{{ route('user.profile.update')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">@lang("User Information")</h2>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <label for="nameLabel"
                                       class="col-sm-3 col-form-label form-label">@lang("First Name")</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="first_name" id="nameLabel"
                                           placeholder="@lang("Enter First Name")" aria-label="@lang("Enter First Name")"
                                           value="{{ old("first_name", $user->firstname) }}"
                                           autocomplete="off">
                                    @error('first_name')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-4">
                                <label for="nameLabel"
                                       class="col-sm-3 col-form-label form-label">@lang("Last Name")</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="last_name" id="nameLabel"
                                           placeholder="@lang("Enter Last Name")" aria-label="@lang("Enter Last Name")"
                                           value="{{ old("last_name", $user->lastname) }}"
                                           autocomplete="off">
                                    @error('last_name')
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
                                           value="{{ old("username", $user->username) }}" autocomplete="off">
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
                                           value="{{ old("email", $user->email) }}">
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
                                           value="{{ old("phone", $user->phone) }}" autocomplete="off">
                                    @error('phone')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="languageLabel"
                                       class="col-sm-3 col-form-label form-label">@lang("preferred language")</label>
                                <div class="col-sm-9">
                                    <select class="js-example-basic-single form-control" name="language_id">
                                        <option value="" disabled>@lang('Select Language')</option>
                                        @foreach($languages as $la)
                                            <option value="{{$la->id}}"
                                                {{ old('language_id', $user->language_id) == $la->id ? 'selected' : '' }}>@lang($la->name)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="addressLineLabel"
                                       class="col-sm-3 col-form-label form-label">@lang("Address")</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" cols="30" rows="3" name="address"
                                              placeholder="@lang('Address')">{{ old('address', $user->address_one) }}</textarea>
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
                            <form id="changePasswordForm" action="{{ route("user.updatePassword") }}" method="post" enctype="multipart/form-data">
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

                                        @if($basicControl->strong_password)
                                            <h5>@lang("Password requirements:")</h5>

                                            <p class="fs-6 mb-2">@lang("Ensure that these requirements are met:")</p>

                                            <ul class="fs-6">
                                                <li>@lang("Minimum 8 characters long - the more, the better")</li>
                                                <li>@lang("At least one lowercase character")</li>
                                                <li>@lang("At least one uppercase character")</li>
                                                <li>@lang("At least one number, symbol, or whitespace character")</li>
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">@lang("Save Changes")</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @forelse($allKyc as $key => $item)
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">@lang($item->name)</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('user.kyc.verification.submit') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <input type="hidden" name="type" value="{{ $item->id }}">
                                        @foreach($item->input_form as $k => $value)

                                            @if($value->type == "text")
                                                <label for="" class="col-sm-3 col-form-label form-label mb-4">{{ $value->field_label }}</label>
                                                <div class="col-sm-9 mb-4">
                                                    <input type="text" class="form-control"
                                                           name="{{ $value->field_name }}"
                                                           placeholder="{{ $value->field_label }}"/>
                                                    @if($errors->has($value->field_name))
                                                        <div
                                                            class="error text-danger">@lang($errors->first($value->field_name)) </div>
                                                    @endif
                                                </div>
                                            @endif
                                            @if($value->type == "number")
                                                <label for="" class="col-sm-3 col-form-label form-label mb-4">{{ $value->field_label }}</label>
                                                <div class="col-sm-9 mb-4">
                                                    <input type="text" class="form-control"
                                                           name="{{ $value->field_name }}"
                                                           placeholder="{{ $value->field_label }}"/>
                                                    @if($errors->has($value->field_name))
                                                        <div
                                                            class="error text-danger">@lang($errors->first($value->field_name)) </div>
                                                    @endif
                                                </div>
                                            @endif
                                            @if($value->type == "date")
                                                <label for="" class="col-sm-3 col-form-label form-label mb-4">{{ $value->field_label }}</label>
                                                <div class="col-sm-9 mb-4">
                                                    <input type="date" class="form-control"
                                                           name="{{ $value->field_name }}"
                                                           placeholder="{{ $value->field_label }}"/>
                                                    @if($errors->has($value->field_name))
                                                        <div
                                                            class="error text-danger">@lang($errors->first($value->field_name)) </div>
                                                    @endif
                                                </div>
                                            @endif

                                            @if($value->type == "textarea")
                                                <label for="" class="col-sm-3 col-form-label form-label mb-4">{{ $value->field_label }}</label>
                                                <div class="col-sm-9 mb-4">
                                                    <textarea class="form-control" id="" cols="30" rows="3"
                                                              name="{{ $value->field_name }}"></textarea>
                                                    @if($errors->has($value->field_name))
                                                        <div
                                                            class="error text-danger">@lang($errors->first($value->field_name)) </div>
                                                    @endif
                                                </div>
                                            @endif

                                            @if($value->type == "file")
                                                <label for="" class="col-sm-3 col-form-label form-label mb-4">{{ $value->field_label }}</label>
                                                <div class="col-sm-9 mb-4">
                                                    <div class="attach-file">
                                                        <input class="form-control" accept="image/*"
                                                               name="{{ $value->field_name }}" type="file"/>
                                                        @if($errors->has($value->field_name))
                                                            <div
                                                                class="error text-danger">@lang($errors->first($value->field_name)) </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary">@lang('Save Changes')</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                    @endforelse

                    <div id="deleteAccountSection" class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">@lang("Delete your account")</h2>
                        </div>
                        <div class="card-body">
                            <p class="card-text">@lang("When you delete your account, you lose access to Front account services, and we permanently delete your personal data. You can cancel the deletion for 14 days.")</p>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input delete-checkbox" type="checkbox" id="deleteAccountCheckbox">
                                    <label class="form-check-label" for="deleteAccountCheckbox">
                                        @lang("Confirm that I want to delete my account.")
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-start gap-3">
                                <button type="submit" class="btn btn-danger delete-btn" data-bs-toggle="modal" data-bs-target="#deleteModal">@lang("Delete")
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="deleteModalLabel"><i
                            class="fa-light fa-square-check"></i> @lang('Confirmation')</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.delete.account', $user->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <div class="modal-body">
                        @lang('Are you sure delete your account ?')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('Confirm')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Modal -->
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


            $('.delete-btn').prop('disabled', true);
            $('#deleteAccountCheckbox').on('change', function() {
                let checkboxValue = $(this).prop('checked');
                $('.delete-btn').prop('disabled', !checkboxValue);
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
                url: "{{ route('user.profile.update.image') }}",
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


