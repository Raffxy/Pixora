<?php
$page_title = "Photobooth Editor";
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<!-- Load Fabric.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  body { background: var(--bg, #FFF8FC); }
  .dark body { --bg: #0F172A; }
  #mainCanvas { border-radius: 1.25rem; box-shadow: 0 8px 40px 0 rgba(192,132,252,0.18); }
  .sidebar { min-width: 240px; max-width: 270px; }
  .tab-btn.active { background: linear-gradient(135deg,#FF9BD2,#C084FC); color:#fff; }
  .filter-btn--active { border-color:#C084FC !important; background:#f3e8ff !important; }
  .dark .filter-btn--active { background:#3b2060 !important; }
  .font-pacifico { font-family:'Pacifico',cursive; }
  .font-dancing  { font-family:'Dancing Script',cursive; }
  .font-bebas    { font-family:'Bebas Neue',cursive; }
  .font-playfair { font-family:'Playfair Display',serif; }
  @keyframes blob { 0%,100%{transform:translate(0,0) scale(1)} 33%{transform:translate(20px,-30px) scale(1.07)} 66%{transform:translate(-15px,15px) scale(0.95)} }
  .animate-blob { animation: blob 8s infinite; }
  .delay-2 { animation-delay:2s; } .delay-4 { animation-delay:4s; }
  #countdownOverlay { position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.45);border-radius:1rem;z-index:20; }
</style>

<!-- Extra fonts for editor -->
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Dancing+Script:wght@700&family=Bebas+Neue&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<div class="flex flex-col lg:flex-row min-h-screen gap-0 relative">

  <!-- ══ SIDEBAR (Desktop Left) ══ -->
  <aside class="sidebar hidden lg:flex flex-col gap-4 p-5 border-r border-gray-100 dark:border-slate-800 bg-white/70 dark:bg-slate-900/70 backdrop-blur-md overflow-y-auto max-h-screen">
    
    <!-- Logo -->
    <div class="text-2xl font-bold font-fredoka gradient-text mb-2">✨ Pixora</div>

    <!-- Tab Buttons -->
    <div class="flex flex-col gap-2" id="sidebarTabs">
      <?php
      $tabs = [['id'=>'tab-frame','icon'=>'🖼️','label'=>'Frame'],['id'=>'tab-camera','icon'=>'📸','label'=>'Camera'],['id'=>'tab-sticker','icon'=>'🧸','label'=>'Sticker'],['id'=>'tab-text','icon'=>'✏️','label'=>'Text'],['id'=>'tab-filter','icon'=>'🎨','label'=>'Filter']];
      foreach($tabs as $t): ?>
        <button onclick="switchTab('<?= $t['id'] ?>')" id="<?= $t['id'] ?>" class="tab-btn flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all duration-200 hover:bg-purple-50 dark:hover:bg-slate-800 text-left">
          <span class="text-xl"><?= $t['icon'] ?></span> <?= $t['label'] ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="border-t border-gray-100 dark:border-slate-800 pt-4">
      <!-- Download Button -->
      <button onclick="handleDownload()" class="w-full btn-primary flex items-center justify-center gap-2 py-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download PNG
      </button>
      <!-- Undo -->
      <button onclick="Editor.undo()" class="w-full mt-2 btn-secondary flex items-center justify-center gap-2 py-2 text-sm">
        ↩ Undo
      </button>
    </div>
  </aside>

  <!-- ══ PANEL CONTENT (beside sidebar) ══ -->
  <div class="flex flex-col flex-1 overflow-hidden">

    <!-- ══ PANEL TABS CONTENT ══ -->
    <div class="bg-white/60 dark:bg-slate-900/60 backdrop-blur-md border-b border-gray-100 dark:border-slate-800 p-4 overflow-y-auto" style="max-height:320px" id="panelArea">

      <!-- FRAME TAB -->
      <div id="panel-tab-frame" class="panel-content">
        <h3 class="font-bold text-lg mb-3">Choose Frame 🖼️</h3>
        <div class="flex gap-3 mb-4">
          <?php foreach([2,3,4] as $n): ?>
            <button onclick="setPhotoCount(<?= $n ?>)" id="count-<?= $n ?>"
              class="px-4 py-2 rounded-full border-2 border-gray-200 dark:border-slate-700 font-semibold text-sm hover:border-pixora-purple transition-all">
              <?= $n ?> Photos
            </button>
          <?php endforeach; ?>
        </div>
        <div class="grid grid-cols-3 gap-3" id="templateGrid">
          <!-- Populated by JS -->
          <div class="col-span-3 text-sm text-gray-400 text-center py-4">Select a photo count above to see templates.</div>
        </div>
      </div>

      <!-- CAMERA TAB -->
      <div id="panel-tab-camera" class="panel-content hidden">
        <h3 class="font-bold text-lg mb-3">Camera 📸</h3>
        <div class="relative rounded-2xl overflow-hidden bg-black aspect-video w-full max-w-sm mx-auto mb-3">
          <video id="cameraVideo" autoplay playsinline muted class="w-full h-full object-cover"></video>
          <div id="countdownOverlay" class="hidden">
            <span id="countdownNum" class="text-white text-8xl font-bold font-fredoka drop-shadow-lg">3</span>
          </div>
        </div>
        <p id="cameraStatus" class="text-center text-sm text-gray-500 mb-3">Camera not started</p>
        <div class="flex flex-wrap gap-2 justify-center">
          <button onclick="Camera.startCamera()" class="btn-primary text-sm py-2 px-4">Start Camera</button>
          <button onclick="Camera.captureWithCountdown(3)" class="btn-secondary text-sm py-2 px-4">📸 Capture (3s)</button>
          <label class="btn-secondary text-sm py-2 px-4 cursor-pointer">
            📁 Upload <input type="file" accept="image/*" class="hidden" onchange="handleUpload(event)">
          </label>
          <button onclick="Camera.stopCamera()" class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold hover:bg-red-200 transition-colors">Stop</button>
        </div>
        <div class="mt-4">
          <div class="flex justify-between text-sm font-medium mb-2">
            <span>Photos captured:</span>
            <span id="photoCount" class="gradient-text font-bold">0 / 4</span>
          </div>
          <div class="grid grid-cols-4 gap-2" id="photoStrip"></div>
          <button id="proceedToEditor" onclick="applyPhotosToCanvas()" disabled
            class="w-full mt-3 btn-primary opacity-50 text-sm py-2">
            Apply to Canvas ✨
          </button>
        </div>
      </div>

      <!-- STICKER TAB -->
      <div id="panel-tab-sticker" class="panel-content hidden">
        <h3 class="font-bold text-lg mb-3">Stickers 🧸</h3>
        <div class="flex gap-2 flex-wrap mb-3" id="stickerCats">
          <?php foreach(['All','heart','ribbon','star','flower','doodle','sparkle','retro','cyber'] as $cat): ?>
            <button onclick="filterStickers('<?= $cat ?>')" class="sticker-cat-btn px-3 py-1 rounded-full text-xs font-semibold border border-gray-200 dark:border-slate-700 hover:border-pixora-purple transition-all">
              <?= ucfirst($cat) ?>
            </button>
          <?php endforeach; ?>
        </div>
        <div class="grid grid-cols-5 gap-2" id="stickerGrid">
          <!-- Populated by JS from API -->
        </div>
      </div>

      <!-- TEXT TAB -->
      <div id="panel-tab-text" class="panel-content hidden">
        <h3 class="font-bold text-lg mb-3">Text ✏️</h3>
        <button onclick="Editor.addText()" class="btn-primary w-full mb-4 py-2 text-sm">+ Add Text</button>
        <div class="space-y-3">
          <div>
            <label class="block text-xs font-semibold mb-1 text-gray-500">Font Family</label>
            <select onchange="Editor.updateTextFont(this.value)" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple text-sm">
              <?php foreach(['Poppins','Pacifico','Fredoka','Bebas Neue','Playfair Display','Outfit','Nunito','Dancing Script'] as $f): ?>
                <option value="<?= $f ?>"><?= $f ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1 text-gray-500">Color</label>
            <input type="color" value="#1E293B" oninput="Editor.updateTextColor(this.value)" class="w-full h-10 rounded-xl border border-gray-200 dark:border-slate-700 cursor-pointer">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1 text-gray-500">Size: <span id="fontSizeVal">36</span>px</label>
            <input type="range" min="12" max="120" value="36" oninput="document.getElementById('fontSizeVal').textContent=this.value; Editor.updateTextSize(this.value)" class="w-full accent-purple-500">
          </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-800">
          <button onclick="Editor.deleteActiveObject()" class="w-full bg-red-100 dark:bg-red-900/30 text-red-600 py-2 rounded-xl text-sm font-semibold hover:bg-red-200 transition-colors">
            🗑 Delete Selected
          </button>
        </div>
      </div>

      <!-- FILTER TAB -->
      <div id="panel-tab-filter" class="panel-content hidden">
        <h3 class="font-bold text-lg mb-3">Live Filters 🎨</h3>
        <p class="text-xs text-gray-400 mb-3">Filters apply to camera preview in real-time before capture.</p>
        <div class="grid grid-cols-5 gap-2" id="filterList"></div>
      </div>

    </div><!-- /panelArea -->

    <!-- ══ CANVAS AREA ══ -->
    <div class="flex-1 flex items-start justify-center p-6 overflow-auto">
      <div class="relative" id="canvasWrapper">
        <canvas id="mainCanvas"></canvas>
      </div>
    </div>

  </div><!-- /flex-col -->
</div><!-- /flex main -->

<!-- ══ MOBILE BOTTOM NAV ══ -->
<nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-t border-gray-100 dark:border-slate-800 flex justify-around py-3 px-2">
  <?php
  $mTabs = [['id'=>'tab-frame','icon'=>'🖼️','label'=>'Frame'],['id'=>'tab-camera','icon'=>'📸','label'=>'Camera'],['id'=>'tab-sticker','icon'=>'🧸','label'=>'Sticker'],['id'=>'tab-text','icon'=>'✏️','label'=>'Text'],['id'=>'tab-filter','icon'=>'🎨','label'=>'Filter']];
  foreach($mTabs as $t): ?>
    <button onclick="switchTab('<?= $t['id'] ?>')" class="mobile-tab flex flex-col items-center gap-1 text-xs font-semibold text-gray-500 dark:text-gray-400 hover:text-pixora-purple transition-colors">
      <span class="text-xl"><?= $t['icon'] ?></span><?= $t['label'] ?>
    </button>
  <?php endforeach; ?>
  <button onclick="handleDownload()" class="flex flex-col items-center gap-1 text-xs font-semibold text-pixora-purple">
    <span class="text-xl">⬇️</span>Save
  </button>
</nav>
<div class="lg:hidden h-20"></div><!-- spacer for mobile nav -->

<script src="assets/js/camera.js"></script>
<script src="assets/js/editor.js"></script>
<script src="assets/js/theme.js"></script>
<script>
// ── Editor Init ──
Editor.init('mainCanvas');
Camera.init('#cameraVideo', 4);

// ── Tab Switcher ──
function switchTab(id) {
  document.querySelectorAll('.panel-content').forEach(p => p.classList.add('hidden'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  const panel = document.getElementById('panel-' + id);
  if(panel) panel.classList.remove('hidden');
  const btn = document.getElementById(id);
  if(btn) btn.classList.add('active');
}
switchTab('tab-frame');

// ── Template System ──
let currentPhotoCount = 4;
let activeTemplate = null;

function setPhotoCount(n) {
  currentPhotoCount = n;
  Camera.setRequiredCount(n);
  document.querySelectorAll('[id^="count-"]').forEach(b => b.classList.remove('border-pixora-purple','bg-purple-50'));
  document.getElementById('count-' + n).classList.add('border-pixora-purple','bg-purple-50','dark:bg-slate-800');
  loadTemplates(n);
}

async function loadTemplates(photoCount) {
  const grid = document.getElementById('templateGrid');
  grid.innerHTML = '<div class="col-span-3 text-center py-4 text-sm text-gray-400">Loading templates...</div>';
  try {
    const res = await fetch(`backend/api/templates.php?count=${photoCount}`);
    const data = await res.json();
    if(!data.templates || data.templates.length === 0) {
      grid.innerHTML = `<div class="col-span-3 text-center py-4 text-sm text-gray-400">No templates yet. Check back soon! ✨</div>`;
      return;
    }
    grid.innerHTML = '';
    data.templates.forEach(tpl => {
      const card = document.createElement('div');
      card.className = 'cursor-pointer rounded-2xl overflow-hidden border-2 border-transparent hover:border-pixora-purple transition-all hover:scale-105 duration-200';
      card.innerHTML = `<img src="${tpl.preview_image || 'assets/images/default_preview.png'}" alt="${tpl.name}" class="w-full aspect-[1/2] object-cover"><p class="text-xs text-center font-semibold py-1 px-1 truncate">${tpl.name}</p>`;
      card.onclick = () => selectTemplate(tpl);
      grid.appendChild(card);
    });
  } catch(e) {
    grid.innerHTML = '<div class="col-span-3 text-center py-4 text-sm text-red-400">Failed to load templates.</div>';
  }
}

async function selectTemplate(tpl) {
  activeTemplate = tpl;
  const config = typeof tpl.config_json === 'string' ? JSON.parse(tpl.config_json) : tpl.config_json;
  config.frameImage = tpl.frame_image || null;
  Editor.loadTemplate(config, []);
  Camera.setRequiredCount(config.photoCount || currentPhotoCount);
  Swal.fire({ icon:'success', title:'Template loaded! 🎉', text: tpl.name, timer:1200, showConfirmButton:false, toast:true, position:'top-end' });
  switchTab('tab-camera');
}

function applyPhotosToCanvas() {
  const photos = Camera.getPhotos();
  if(!activeTemplate) { Swal.fire({icon:'warning', title:'Choose a frame first!', timer:1500, showConfirmButton:false, toast:true, position:'top-end'}); return; }
  const config = typeof activeTemplate.config_json === 'string' ? JSON.parse(activeTemplate.config_json) : activeTemplate.config_json;
  config.frameImage = activeTemplate.frame_image || null;
  Editor.loadTemplate(config, photos);
  switchTab('tab-text');
}

// ── Upload from gallery ──
async function handleUpload(event) {
  const file = event.target.files[0];
  if(!file) return;
  await Camera.uploadFromGallery(file);
}

// ── Load stickers from API ──
async function loadStickers(category = 'All') {
  const grid = document.getElementById('stickerGrid');
  grid.innerHTML = '<div class="col-span-5 text-center text-xs text-gray-400 py-4">Loading stickers...</div>';
  try {
    const url = category === 'All' ? 'backend/api/stickers.php' : `backend/api/stickers.php?category=${category}`;
    const res = await fetch(url);
    const data = await res.json();
    grid.innerHTML = '';
    if(!data.stickers || data.stickers.length === 0) {
      grid.innerHTML = '<div class="col-span-5 text-xs text-gray-400 text-center py-4">No stickers yet!</div>';
      return;
    }
    data.stickers.forEach(s => {
      const btn = document.createElement('button');
      btn.className = 'aspect-square rounded-xl overflow-hidden hover:scale-110 transition-transform duration-200 bg-gray-50 dark:bg-slate-800 p-1';
      btn.innerHTML = `<img src="${s.image_path}" alt="${s.name}" class="w-full h-full object-contain">`;
      btn.onclick = () => Editor.addSticker(s.image_path);
      grid.appendChild(btn);
    });
  } catch(e) {}
}

function filterStickers(cat) {
  document.querySelectorAll('.sticker-cat-btn').forEach(b => b.classList.remove('border-pixora-purple','bg-purple-50'));
  event.target.classList.add('border-pixora-purple','bg-purple-50','dark:bg-slate-800');
  loadStickers(cat);
}

loadStickers();

// ── Download ──
async function handleDownload() {
  const { isConfirmed } = await Swal.fire({
    title: 'Download Photostrip',
    text: 'Your photo will be exported as high-resolution PNG (3x quality).',
    icon: 'info',
    confirmButtonText: 'Download 📸',
    cancelButtonText: 'Cancel',
    showCancelButton: true,
    confirmButtonColor: '#C084FC',
  });
  if(isConfirmed) {
    Editor.downloadPhoto('pixora-' + Date.now() + '.png');
    // Log download to backend
    fetch('backend/api/log_download.php', { method:'POST' });
  }
}
</script>

<?php require_once 'includes/footer.php'; ?>
