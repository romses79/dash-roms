<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 
?>

<script src="js/chart.js"></script>

<main id="roms-workspace-area">
  <div class="mb-4">
    <h2 class="mb-1">Chartjs</h2>
    
    <p> Simple yet flexible JavaScript charting for designers & developers</p>
  </div>

  <div class="row g-4">
    
    <div class="col-lg-6">
      <div class="content-data-card">
        <div class="chart-card-header">
          <h5>Bar Chart</h5>
          <select class="chart-btn-sm">
            <option>7 days</option>
            <option>30 days</option>
          </select>
        </div>
        <div class="chart-container-wrapper">
          <canvas id="romsBarChart"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="content-data-card">
        <div class="chart-card-header">
          <h5>Line Chart</h5>
          <div class="chart-controls">
            <button class="chart-btn-sm active">Today</button>
            <button class="chart-btn-sm">7 days</button>
            <button class="chart-btn-sm">30 days</button>
          </div>
        </div>
        <div class="chart-container-wrapper">
          <canvas id="romsLineChart"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="content-data-card">
        <div class="chart-card-header">
          <h5>Pie Chart</h5>
        </div>
        <div class="chart-container-wrapper">
          <canvas id="romsPieChart"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="content-data-card">
        <div class="chart-card-header">
          <h5>Area Chart</h5>
        </div>
        <div class="chart-container-wrapper">
          <canvas id="romsAreaChart"></canvas>
        </div>
      </div>
    </div>

  </div>
</main>

<?php 
include 'template/footer.php'; 
?>