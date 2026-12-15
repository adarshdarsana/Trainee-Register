<section>
    <h2 class="h5 fw-semibold text-danger mb-1">Delete Account</h2>
    <p class="small text-muted mb-3">
        Once your account is deleted, all of its resources and data will be permanently deleted.
    </p>

    <button
        type="button"
        class="btn btn-danger"
        data-bs-toggle="modal"
        data-bs-target="#confirmUserDeletionModal"
    >
        Delete Account
    </button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmUserDeletionLabel">Are you sure you want to delete your account?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="small text-muted">
                            Please enter your password to confirm you would like to permanently delete your account.
                        </p>

                        <label for="delete_account_password" class="form-label">Password</label>
                        <input
                            id="delete_account_password"
                            name="password"
                            type="password"
                            class="form-control @if ($errors->userDeletion->has('password')) is-invalid @endif"
                            placeholder="Password"
                        >
                        @if ($errors->userDeletion->has('password'))
                            <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
