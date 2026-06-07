<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 
?>

<main id="roms-workspace-area">
  <div class="mb-4">
    <h2 class="mb-1">Form advanced elements</h2>
    <p>Demo for form control styles, layout options, and custom components for creating a wide variety of forms.</p>
  </div>

  <div class="row g-4">
    <div class="col-md-6 d-flex flex-column gap-4">
      
      <div class="content-data-card">
        <h6 class="mb-4 weight-bold">Input group</h6>
        
        <div class="input-group mb-4">
          <span class="input-group-text">@</span>
          <input type="text" class="form-control" placeholder="Username">
        </div>
        
        <div class="input-group mb-4">
          <input type="text" class="form-control" placeholder="Recipient's username">
          <span class="input-group-text">@example.com</span>
        </div>
        
        <label class="form-label text-sm">Your vanity URL</label>
        <div class="input-group mb-4">
          <span class="input-group-text">https://example.com/users/</span>
          <input type="text" class="form-control">
        </div>
        
        <div class="input-group mb-4">
          <span class="input-group-text">$</span>
          <input type="text" class="form-control">
          <span class="input-group-text">.00</span>
        </div>

        <div class="input-group">
          <input type="text" class="form-control" placeholder="Button addons" readonly>
          <button class="btn btn-primary" type="button">Button</button>
        </div>
        
        <div class="input-group mt-3">
          <button class="btn btn-secondary" type="button">Button</button>
          <select class="form-select">
            <option selected>Choose...</option>
            <option value="1">One</option>
          </select>
        </div>
      </div>

      <div class="content-data-card">
        <h6 class="mb-4 weight-bold">Switches</h6>
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" role="switch" id="switch1" checked>
          <label class="form-check-label" for="switch1">Toggle this switch element</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="switch2" disabled>
          <label class="form-check-label" for="switch2">Disabled switch element</label>
        </div>
      </div>

    </div>

    <div class="col-md-6 d-flex flex-column gap-4">
      
      <div class="content-data-card">
        <h6 class="mb-3 weight-bold">Select2</h6>
        <div class="row">
          <div class="col-md-6">
            <label class="form-label text-sm">Simple Select</label>
            <select class="form-select">
              <option selected>Alaska</option>
              <option value="1">Hawaii</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label text-sm">Multiple Select</label>
            <div class="form-control d-flex gap-2 align-items-center">
              <span class="badge fw-normal py-1 px-2" style="background-color: var(--bg-empty-grey); color: var(--text-primary);">
                <i class="fa-solid fa-xmark me-1"></i> Arizona
              </span>
            </div>
          </div>
        </div>
      </div>

      <div class="content-data-card">
        <h6 class="mb-3 weight-bold">Date & Time Pickers</h6>
        <div class="row">
          <div class="col-md-8">
            <label class="form-label text-sm">Date Picker</label>
            <div class="input-group">
              <input type="text" class="form-control" value="04/24/2020">
              <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
            </div>
          </div>
          <div class="col-md-4">
            <label class="form-label text-sm">Time Picker</label>
            <input type="time" class="form-control">
          </div>
        </div>
      </div>

      <div class="content-data-card">
        <h6 class="mb-3 weight-bold">Date Range Picker</h6>
        <div class="mb-3">
          <label class="form-label text-sm">Date Range</label>
          <input type="text" class="form-control" value="5/23 07:00 PM - 5/25 03:00 AM">
        </div>
        <div>
          <label class="form-label text-sm">Predefined Date Ranges</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
            <input type="text" class="form-control" value="April 24, 2026 - May 23, 2026" readonly>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<?php 
include 'template/footer.php'; 
?>