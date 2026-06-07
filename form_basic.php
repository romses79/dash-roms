<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 
?>

<main id="roms-workspace-area">
  <div class="mb-4">
    <h2 class="mb-1">Form elements</h2>
    <p>Demo for form control styles, layout options, and custom components for creating a wide variety of forms.</p>
  </div>

  <div class="row g-4">
    <div class="col-12">
      <div class="content-data-card">
        <h6 class="mb-4 weight-bold">Form controls</h6>
        
        <div class="row g-5">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-sm">Text</label>
              <input type="text" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label text-sm">Email</label>
              <input type="email" class="form-control" placeholder="Email">
            </div>
            <div class="mb-3">
              <label class="form-label text-sm">Password</label>
              <input type="password" class="form-control" value="........">
            </div>
            <div class="mb-3">
              <label class="form-label text-sm">Placeholder</label>
              <input type="text" class="form-control" placeholder="placeholder">
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-sm">Helping text</label>
              <input type="text" class="form-control mb-1" placeholder="Input with helping text">
              <div class="form-text">A block of help text that breaks onto a new line.</div>
            </div>
            <div class="mb-3">
              <label class="form-label text-sm">Readonly</label>
              <input type="text" class="form-control" value="Readonly value" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label text-sm">Disabled</label>
              <input type="text" class="form-control" value="Disabled value" disabled>
            </div>
            <div class="mb-3 mt-4">
              <label class="form-label text-sm mb-0">Static control</label>
              <p class="form-control-plaintext">j@example.com</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="content-data-card h-100">
        <h6 class="mb-3 weight-bold">Text area</h6>
        <textarea class="form-control" rows="5"></textarea>
      </div>
    </div>

    <div class="col-md-6">
      <div class="content-data-card h-100">
        <div class="mb-4">
          <h6 class="mb-3 weight-bold">Default file input</h6>
          <input class="form-control" type="file">
        </div>
        <div>
          <h6 class="mb-3 weight-bold">Custom file input</h6>
          <div class="input-group">
            <input type="text" class="form-control" placeholder="Choose file" readonly>
            <button class="btn btn-primary" type="button">Browse</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php 
include 'template/footer.php'; 
?>