<div id="changeAccountTypeSection" class="card">
    <div class="card-header">
        <h2 class="card-title h4">@lang("Change account type")</h2>
    </div>
    <div class="card-body">
        <p class="card-text">@lang("If you want to switch your account from seller to customer or customer to seller.")</p>

        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="changeAccountTypeCheckbox">
                <label class="form-check-label" for="changeAccountTypeCheckbox">
                    @lang("Confirm that I want to change my account type.")
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-start gap-3">
            <button type="submit" class="btn btn-danger account-type-change-btn" data-bs-toggle="modal" data-bs-target="#changeAccountTypeModal">@lang("Change")
            </button>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="changeAccountTypeModal" tabindex="-1" role="dialog" aria-labelledby="changeAccountTypeModalLabel" data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="changeAccountTypeModalLabel"><i
                        class="fa-light fa-square-check"></i> @lang('Confirmation')</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.user.change.account.type', $user->id) }}" method="post">
                @csrf
                @php
                    $oldType = $user->customer_type == 0 ? 'Customer' : 'Seller';
                    $newType = $user->customer_type == 0 ? 'Seller' : 'Customer';
                @endphp
                <div class="modal-body">
                    @lang('Are you sure change user type from '.$oldType.' to '.$newType)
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
