<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 
?>

<main id="roms-workspace-area">
  <div class="mb-4">
    <h2 class="mb-1">Basic table</h2>
    <p>Tables with built-in bootstrap styles</p>
  </div>

  <div class="row g-4">
    
    <div class="col-xl-6">
      <div class="content-data-card h-100">
        <h5 class="mb-2 weight-bold">Simple Table</h5>
        <p class="mb-4">With supporting text below as a natural lead-in to additional content.</p>
        
        <div class="responsive-table-scroll">
          <table class="workspace-native-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Company</th>
                <th>Address</th>
                <th>Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>3224</td>
                <td>Keith Baird</td>
                <td>Enim Limited</td>
                <td>901-6206 Cras Av.</td>
                <td>Apr 24, 2019</td>
                <td><span class="badge bg-warning text-dark px-2 py-1 rounded-1">Hold</span></td>
              </tr>
              <tr>
                <td>3218</td>
                <td>Graham Price</td>
                <td>Nunc Lectus Incorporated</td>
                <td>Ap #705-5389 Id St.</td>
                <td>May 23, 2020</td>
                <td><span class="badge bg-success px-2 py-1 rounded-1">Success</span></td>
              </tr>
              <tr>
                <td>2651</td>
                <td>Reuben Orr</td>
                <td>Nisi Aenean Eget Limited</td>
                <td>7425 Malesuada Rd.</td>
                <td>Nov 4, 2019</td>
                <td><span class="badge bg-warning text-dark px-2 py-1 rounded-1">Hold</span></td>
              </tr>
              <tr>
                <td>2636</td>
                <td>Akeem Holder</td>
                <td>Pellentesque Associates</td>
                <td>896 Sodales St.</td>
                <td>Mar 27, 2020</td>
                <td><span class="badge bg-danger px-2 py-1 rounded-1">Danger</span></td>
              </tr>
              <tr>
                <td>2757</td>
                <td>Beau Barrera</td>
                <td>Augue Incorporated</td>
                <td>4583 Id St.</td>
                <td>Jan 13, 2020</td>
                <td><span class="badge bg-success px-2 py-1 rounded-1">Success</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-xl-6">
      <div class="content-data-card h-100">
        <h5 class="mb-2 weight-bold">Bordered table</h5>
        <p class="mb-4">Add <code>.table-bordered</code> for borders on all sides of the table and cells.</p>
        
        <div class="responsive-table-scroll">
          <table class="workspace-bordered-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Company</th>
                <th>Address</th>
                <th>Date</th>
                <th>Activate</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>3224</td>
                <td>Keith Baird</td>
                <td>Enim Limited</td>
                <td>901-6206 Cras Av.</td>
                <td>Apr 24, 2019</td>
                <td>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </td>
              </tr>
              <tr>
                <td>3218</td>
                <td>Graham Price</td>
                <td>Nunc Lectus Incorporated</td>
                <td>Ap #705-5389 Id St.</td>
                <td>May 23, 2020</td>
                <td>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox">
                  </div>
                </td>
              </tr>
              <tr>
                <td>2651</td>
                <td>Reuben Orr</td>
                <td>Nisi Aenean Eget Limited</td>
                <td>7425 Malesuada Rd.</td>
                <td>Nov 4, 2019</td>
                <td>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </td>
              </tr>
              <tr>
                <td>2636</td>
                <td>Akeem Holder</td>
                <td>Pellentesque Associates</td>
                <td>896 Sodales St.</td>
                <td>Mar 27, 2020</td>
                <td>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox">
                  </div>
                </td>
              </tr>
              <tr>
                <td>2757</td>
                <td>Beau Barrera</td>
                <td>Augue Incorporated</td>
                <td>4583 Id St.</td>
                <td>Jan 13, 2020</td>
                <td>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox">
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>

<?php 
include 'template/footer.php'; 
?>