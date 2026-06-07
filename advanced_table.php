<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 
?>

<main id="roms-workspace-area">
  <div class="mb-4">
    <h2 class="mb-1">Data table with Modals</h2>
    <p>DataTables integrated with adaptive Bootstrap Modals for quick actions.</p>
  </div>

  <div class="content-data-card roms-dt-wrapper">
    
    <div class="roms-dt-top">
      <div class="d-flex align-items-center gap-2">
        <span>Show</span>
        <select class="roms-dt-input roms-dt-select">
          <option value="10">10</option>
          <option value="16" selected>16</option>
          <option value="25">25</option>
        </select>
        <span>entries</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span>Search:</span>
        <input type="text" class="roms-dt-input" id="roms-table-search">
      </div>
    </div>

    <div class="responsive-table-scroll">
      <table class="workspace-native-table" id="advancedDataTable">
        <thead>
          <tr>
            <th style="width: 40px;"><input class="form-check-input" type="checkbox" id="selectAllCheckbox"></th>
            <th class="roms-sortable"># <i class="fa-solid fa-sort roms-sort-icon"></i></th>
            <th class="roms-sortable">Name <i class="fa-solid fa-sort roms-sort-icon"></i></th>
            <th class="roms-sortable">Department <i class="fa-solid fa-sort roms-sort-icon"></i></th>
            <th class="roms-sortable">Company <i class="fa-solid fa-sort roms-sort-icon"></i></th>
            <th style="width: 80px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input class="form-check-input row-checkbox" type="checkbox"></td>
            <td>368</td>
            <td>Imani Lara</td>
            <td>Asset Management</td>
            <td>Borland</td>
            <td>
              <div class="dropdown">
                <button class="roms-action-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fa-solid fa-ellipsis"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end custom-roms-dropdown">
                  <li><a class="dropdown-item btn-edit-trigger" href="#" data-bs-toggle="modal" data-bs-target="#editModal" data-id="368" data-name="Imani Lara" data-dept="Asset Management">Edit</a></li>
                  <li><a class="dropdown-item btn-delete-trigger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="368" data-name="Imani Lara">Remove</a></li>
                </ul>
              </div>
            </td>
          </tr>
          <tr>
            <td><input class="form-check-input row-checkbox" type="checkbox"></td>
            <td>323</td>
            <td>Walter Sawyer</td>
            <td>Tech Support</td>
            <td>Macromedia</td>
            <td>
              <div class="dropdown">
                <button class="roms-action-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fa-solid fa-ellipsis"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end custom-roms-dropdown">
                  <li><a class="dropdown-item btn-edit-trigger" href="#" data-bs-toggle="modal" data-bs-target="#editModal" data-id="323" data-name="Walter Sawyer" data-dept="Tech Support">Edit</a></li>
                  <li><a class="dropdown-item btn-delete-trigger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="323" data-name="Walter Sawyer">Remove</a></li>
                </ul>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</main>

<div class="modal fade custom-roms-modal" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Employee Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST">
        <div class="modal-body">
          <input type="hidden" id="edit-id" name="id">
          
          <div class="mb-3">
            <label class="form-label text-muted small">Employee Name</label>
            <input type="text" class="roms-dt-input w-100 py-2" id="edit-name" name="name" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label text-muted small">Department</label>
            <input type="text" class="roms-dt-input w-100 py-2" id="edit-dept" name="department" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm btn-primary px-3">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade custom-roms-modal" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Are you sure you want to delete <strong id="delete-name-span"></strong> (ID: <span id="delete-id-span"></span>)?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">No</button>
        <a href="#" id="confirm-delete-btn" class="btn btn-sm btn-danger px-3">Yes, Delete</a>
      </div>
    </div>
  </div>
</div>

<?php 
include 'template/footer.php'; 
?>