<!-- Modal Create Member (Bootstrap 5) -->
<div class="modal fade" id="createMemberModal" tabindex="-1" aria-labelledby="createMemberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createMemberModalLabel">Tambah Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('members.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3 row">
            <label for="create-member-code" class="col-sm-3 col-form-label">Code</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="create-member-code" name="code" value="{{ old('code') }}" placeholder="Kosongkan untuk otomatis (MBR-00001)">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-member-name" class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="create-member-name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-member-email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="create-member-email" name="email" value="{{ old('email') }}">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-member-phone" class="col-sm-3 col-form-label">Phone</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="create-member-phone" name="phone" value="{{ old('phone') }}">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-member-address" class="col-sm-3 col-form-label">Address</label>
            <div class="col-sm-9">
              <textarea class="form-control" id="create-member-address" name="address" rows="2">{{ old('address') }}</textarea>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="create-member-status" class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
              <select class="form-select" id="create-member-status" name="status" required>
                <option value="Active" @selected(old('status', 'Active') === 'Active')>Active</option>
                <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
              </select>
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

<!-- Modal Edit Member (Bootstrap 5) -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editMemberModalLabel">Edit Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editMemberForm" method="POST" action="">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3 row">
            <label for="edit-member-code" class="col-sm-3 col-form-label">Code</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit-member-code" name="code" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-member-name" class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit-member-name" name="name" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-member-email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="edit-member-email" name="email">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-member-phone" class="col-sm-3 col-form-label">Phone</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit-member-phone" name="phone">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-member-address" class="col-sm-3 col-form-label">Address</label>
            <div class="col-sm-9">
              <textarea class="form-control" id="edit-member-address" name="address" rows="2"></textarea>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit-member-status" class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
              <select class="form-select" id="edit-member-status" name="status" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
              </select>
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
