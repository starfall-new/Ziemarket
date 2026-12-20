<!-- Modal Create User (Bootstrap 5) -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createUserModalLabel">Tambah User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3 row">
            <label for="create-user-name" class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="create-user-name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-user-email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="create-user-email" name="email" value="{{ old('email') }}" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-user-role" class="col-sm-3 col-form-label">Role</label>
            <div class="col-sm-9">
              <select class="form-select" id="create-user-role" name="role" required>
                <option value="Admin" @selected(old('role') === 'Admin')>Admin</option>
                <option value="Cashier" @selected(old('role') === 'Cashier')>Cashier</option>
                <option value="Staff" @selected(old('role', 'Staff') === 'Staff')>Staff</option>
              </select>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-user-password" class="col-sm-3 col-form-label">Password</label>
            <div class="col-sm-9">
              <input type="password" class="form-control" id="create-user-password" name="password" minlength="6" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-user-password-confirmation" class="col-sm-3 col-form-label">Konfirmasi</label>
            <div class="col-sm-9">
              <input type="password" class="form-control" id="create-user-password-confirmation" name="password_confirmation" minlength="6" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit User (Bootstrap 5) -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editUserForm" method="POST" action="">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3 row">
            <label for="edit-user-name" class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit-user-name" name="name" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-user-email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="edit-user-email" name="email" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-user-role" class="col-sm-3 col-form-label">Role</label>
            <div class="col-sm-9">
              <select class="form-select" id="edit-user-role" name="role" required>
                <option value="Admin">Admin</option>
                <option value="Cashier">Cashier</option>
                <option value="Staff">Staff</option>
              </select>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-user-password" class="col-sm-3 col-form-label">Password Baru</label>
            <div class="col-sm-9">
              <input type="password" class="form-control" id="edit-user-password" name="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-user-password-confirmation" class="col-sm-3 col-form-label">Konfirmasi</label>
            <div class="col-sm-9">
              <input type="password" class="form-control" id="edit-user-password-confirmation" name="password_confirmation" minlength="6" placeholder="Ulangi password baru">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
