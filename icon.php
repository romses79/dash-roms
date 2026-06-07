<?php 
include 'template/header.php'; 
include 'template/sidebar.php'; 

// Data Array untuk daftar Icon
$solid_icons = [
    'gauge', 'house', 'user', 'users', 'user-tie', 'user-gear', 'gear', 'gears', 'wrench', 'screwdriver-wrench',
    'pen', 'pen-to-square', 'trash', 'trash-can', 'magnifying-glass', 'bell', 'envelope', 'paper-plane',
    'chart-pie', 'chart-line', 'chart-bar', 'chart-area', 'table', 'table-cells', 'table-list', 'layer-group', 
    'puzzle-piece', 'shapes', 'folder', 'folder-open', 'folder-plus', 'file', 'file-lines', 'file-pdf', 'file-excel',
    'check', 'check-double', 'xmark', 'plus', 'minus', 'arrow-right', 'arrow-left', 'arrow-up', 'arrow-down', 
    'arrows-rotate', 'rotate-right', 'circle-info', 'circle-exclamation', 'triangle-exclamation', 'right-from-bracket', 
    'right-to-bracket', 'lock', 'lock-open', 'key', 'shield-halved', 'cart-shopping', 'credit-card', 'bag-shopping', 
    'box', 'box-open', 'truck', 'shop', 'store', 'globe', 'location-dot', 'map-pin', 'camera', 'video', 'microphone',
    'headphones', 'headset', 'music', 'play', 'pause', 'stop', 'forward', 'backward', 'volume-high', 'volume-xmark',
    'battery-full', 'battery-half', 'wifi', 'signal', 'link', 'paperclip', 'tag', 'tags', 'bookmark', 'star'
];

$regular_icons = [
    'user', 'calendar', 'calendar-days', 'calendar-check', 'address-book', 'address-card', 'comment', 'comments', 
    'comment-dots', 'image', 'images', 'heart', 'star', 'bell', 'envelope', 'envelope-open', 'folder', 'folder-open', 
    'file', 'file-lines', 'clipboard', 'map', 'face-smile', 'face-frown', 'face-meh', 'circle-check', 'circle-xmark',
    'circle-play', 'circle-stop', 'circle-pause', 'clock', 'compass', 'copy', 'copyright', 'registered', 'hand', 
    'hand-point-up', 'hand-point-down', 'hand-point-left', 'hand-point-right', 'keyboard', 'lightbulb', 'newspaper', 
    'object-group', 'object-ungroup', 'paper-plane', 'rectangle-list', 'rectangle-xmark', 'snowflake', 'sun', 'moon'
];

$brand_icons = [
    'github', 'facebook', 'twitter', 'instagram', 'linkedin', 'google', 'google-play', 'youtube', 'whatsapp', 
    'telegram', 'tiktok', 'discord', 'slack', 'apple', 'windows', 'android', 'linux', 'bootstrap', 'html5', 'css3-alt', 
    'js', 'php', 'python', 'java', 'aws', 'docker', 'figma', 'sass', 'npm', 'react', 'vuejs', 'angular', 'wordpress', 
    'shopify', 'stripe', 'paypal', 'cc-visa', 'cc-mastercard', 'bluetooth', 'wifi'
];
?>

<main id="roms-workspace-area">
  <div class="mb-4">
    <h2 class="roms-page-title mb-1">FontAwesome Icons</h2>
    <p class="roms-page-subtitle">Kumpulan icon dari FontAwesome 6 yang terintegrasi di tema ROMS-DASH.</p>
  </div>

  <div class="row g-4">
    
    <div class="col-12">
      <div class="content-data-card">
        <div class="card-title-flex mb-4">
            <h3><i class="fa-solid fa-shapes me-2"></i> Solid Icons (fa-solid)</h3>
        </div>
        
        <div class="row g-3">
          <?php foreach($solid_icons as $icon): ?>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="roms-icon-box">
              <i class="fa-solid fa-<?= $icon ?>"></i>
              <div class="icon-name">fa-<?= $icon ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="content-data-card">
        <div class="card-title-flex mb-4">
            <h3><i class="fa-regular fa-image me-2"></i> Regular Icons (fa-regular)</h3>
        </div>
        
        <div class="row g-3">
          <?php foreach($regular_icons as $icon): ?>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="roms-icon-box">
              <i class="fa-regular fa-<?= $icon ?>"></i>
              <div class="icon-name">fa-<?= $icon ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="content-data-card">
        <div class="card-title-flex mb-4">
            <h3><i class="fa-brands fa-github me-2"></i> Brand / Logo Icons (fa-brands)</h3>
        </div>
        
        <div class="row g-3">
          <?php foreach($brand_icons as $icon): ?>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="roms-icon-box">
              <i class="fa-brands fa-<?= $icon ?>"></i>
              <div class="icon-name">fa-<?= $icon ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</main>

<?php 
include 'template/footer.php'; 
?>