<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 
?>

   <main id="roms-workspace-area">
        <div class="roms-grey-blocks-row">
          <div class="block-item block-users">
            <i class="fa-solid fa-users block-bg-icon"></i>
            <small class="text-uppercase weight-bold block-subtitle">
              NEW USERS
            </small>
            <h2 class="block-value">125</h2>
          </div>

          <div class="block-item block-orders">
            <i class="fa-solid fa-cart-shopping block-bg-icon"></i>
            <small class="text-uppercase weight-bold block-subtitle">
              NEW ORDERS
            </small>
            <h2 class="block-value">45</h2>
          </div>

          <div class="block-item block-reviews">
            <i class="fa-solid fa-star block-bg-icon"></i>
            <small class="text-uppercase weight-bold block-subtitle">
              PRODUCT REVIEWS
            </small>
            <h2 class="block-value">89</h2>
          </div>

          <div class="block-item block-visits">
            <i class="fa-solid fa-eye block-bg-icon"></i>
            <small class="text-uppercase weight-bold block-subtitle">
              TODAY VISITS
            </small>
            <h2 class="block-value">1,234</h2>
          </div>
        </div>

        <div class="roms-workspace-row-1">
          <div class="content-data-card setup-earning">
            <div class="split-card-top">
              <div class="text-info">
                <h6>EARNING</h6>
                <h3>$2,562</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
              </div>
              <div class="radial-ring-container sizing-small">
                <div class="radial-ring-border">
                  <span class="ring-percentage">86</span>
                </div>
              </div>
            </div>
            <div class="split-card-footer">
              <div>
                <small>Cost</small>
                <h4>108</h4>
                <span class="accent-teal">37.7% Last week</span>
              </div>
              <div>
                <small>Revenue</small>
                <h4>1168</h4>
                <span class="accent-red">-18.9% Last week</span>
              </div>
            </div>
          </div>

          <div class="content-data-card setup-percent">
            <div class="center-large-ring-box">
              <div class="large-radial-ring">
                <div class="inner-ring-labels">
                  <small>Percent</small>
                  <h4>70%</h4>
                </div>
              </div>
            </div>
            <div class="three-columns-footer">
              <div>
                <small>Cost</small>
                <h4>$1,823</h4>
                <span class="accent-teal">+12%</span>
              </div>
              <div>
                <small>Revenue</small>
                <h4>$6,830</h4>
                <span class="accent-teal">+8%</span>
              </div>
              <div>
                <small>Earning</small>
                <h4>$4,830</h4>
                <span class="accent-teal">+8%</span>
              </div>
            </div>
          </div>

          <div class="content-data-card setup-total">
            <div class="total-row-header">
              <div>
                <h6>Total</h6>
                <h3>108</h3>
              </div>
              <span class="accent-teal weight-bold">+37.7%</span>
            </div>
            <div class="horizontal-bars-stack">
              <div class="bar-track">
                <div class="bar-fill-progress" style="width: 80%"></div>
              </div>
              <div class="bar-track">
                <div class="bar-fill-progress" style="width: 55%"></div>
              </div>
              <div class="bar-track">
                <div class="bar-fill-progress" style="width: 40%"></div>
              </div>
            </div>
            <div class="split-card-footer">
              <div>
                <h4>108 <span class="accent-teal">+37.7%</span></h4>
                <small>Cost</small>
              </div>
              <div>
                <h4>1168 <span class="accent-red">-18.9%</span></h4>
                <small>Revenue</small>
              </div>
            </div>
          </div>
        </div>

        <div class="roms-workspace-row-2">
          <div class="content-data-card">
            <div class="card-title-flex">
              <h3>Recent Activity</h3>
              <a href="#" class="view-all-trigger">View all</a>
            </div>
            <div class="activity-timeline-wrapper">
              <div class="timeline-row">
                <div class="timeline-indicator blue-node"></div>
                <div class="timeline-body">
                  <strong>@Brown Asher</strong>
                  <span class="text-dim"
                    >Just created new layout Index, form, table</span
                  >
                  <a href="#" class="accent-teal">Tiny Admin</a>
                  <p class="timeline-meta-tag">
                    Creative Design <span class="stamp-time">3h ago</span>
                  </p>
                </div>
              </div>
              <div class="timeline-row">
                <div class="timeline-indicator teal-node"></div>
                <div class="timeline-body">
                  <strong>@Hester Nissim</strong>
                  <span class="text-dim">has upload new files to</span>
                  <a href="#" class="accent-teal">Tiny Admin</a>
                  <div class="timeline-attachments">
                    <div class="attach-box"></div>
                    <div class="attach-box"></div>
                    <div class="attach-box"></div>
                  </div>
                  <p class="timeline-meta-tag">
                    Front-End Development
                    <span class="stamp-time">10h ago</span>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <div class="content-data-card">
            <div class="card-title-flex">
              <h3>Recent Data</h3>
              <a href="#" class="view-all-trigger">View all</a>
            </div>
            <div class="responsive-table-scroll">
              <table class="workspace-native-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>2474</td>
                    <td>
                      <span class="table-user-dot"></span> Brown, Asher D.
                    </td>
                    <td>Ap #331-7123 Lobortis Avenue</td>
                    <td>13/09/2020</td>
                    <td>
                      <button class="table-row-opt">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>2786</td>
                    <td>
                      <span class="table-user-dot"></span> Leblanc, Yoshio V.
                    </td>
                    <td>287-8300 Nisl St.</td>
                    <td>04/05/2019</td>
                    <td>
                      <button class="table-row-opt">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>2747</td>
                    <td>
                      <span class="table-user-dot"></span> Hester, Nissim L.
                    </td>
                    <td>4577 Cras St.</td>
                    <td>04/06/2019</td>
                    <td>
                      <button class="table-row-opt">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="roms-bottom-full-block">
          <div class="grey-block-footer-helper"></div>
        </div>
      </main>
    </div>

<?php 
include 'template/footer.php'; 
?>