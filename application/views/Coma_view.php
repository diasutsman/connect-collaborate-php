<?php
$board = isset($board) && is_array($board) ? $board : array();
$categories = isset($board['categories']) && is_array($board['categories']) ? $board['categories'] : array();
$periods = isset($board['periods']) && is_array($board['periods']) ? $board['periods'] : array();
$selectedPeriod = isset($board['selected_period']) && is_array($board['selected_period']) ? $board['selected_period'] : null;
$selectedYm = $selectedPeriod ? (string) $selectedPeriod['ym'] : '';
$prevPeriod = isset($board['prev_period']) && is_array($board['prev_period']) ? $board['prev_period'] : null;
$nextPeriod = isset($board['next_period']) && is_array($board['next_period']) ? $board['next_period'] : null;
$dateLabel = (string) ($board['date_label'] ?? date('d M Y'));

$cmCssVer = (int) @filemtime(FCPATH . 'dist/css/cc-coma-figma.css');
$crownSvg = '<svg width="10" height="9" viewBox="0 0 24 20" fill="currentColor" aria-hidden="true"><path d="M2 16L4 5l5.5 4.5L12 3l2.5 6.5L20 5l2 11H2Zm1 2h18v2H3v-2Z"/></svg>';

$cc_has_custom_figma_nav = true;
$cc_active_nav = 'home';

// Lightweight client payload for instant modal detail view without extra HTTP round-trips
$modalPayload = array();
foreach ($categories as $cat) {
    $modalPayload[$cat['key']] = array(
        'title'       => $cat['title'],
        'subtitle'    => $cat['subtitle'],
        'description' => $cat['description'],
        'icon_svg'    => cc_coma_icon_svg($cat['icon']),
        'top3'        => $cat['top3'],
    );
}
?>
<!DOCTYPE html>
<html lang="id" class="cc-figma-html">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | COMA</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php include APPPATH . 'views/includes/cc_figma_head.php'; ?>
  <link rel="stylesheet" href="<?php echo base_url('dist/css/cc-coma-figma.css?v=' . $cmCssVer); ?>">
</head>
<body class="hold-transition sidebar-mini cc-figma-body cc-coma-body">
<?php include APPPATH . 'views/includes/cc_desktop_shell_start.php'; ?>

<main class="cc-cm-shell" id="comaRoot">
  <!-- Curved Crimson Wave Hero (Matches Figma COMA 1:1) -->
  <header class="cc-cm-hero">
    <div class="cc-cm-hero-inner">
      <div class="cc-cm-hero-top">
        <a href="<?php echo base_url('home'); ?>" class="cc-cm-hero-back" aria-label="Kembali ke Beranda">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <a href="<?php echo base_url('leaderboard'); ?>" class="cc-cm-podium-btn" aria-label="Buka Leaderboard">
          <svg width="28" height="24" viewBox="0 0 28 24" fill="currentColor" aria-hidden="true">
            <rect x="16" y="2" width="10" height="4.2" rx="2.1"/>
            <rect x="9" y="9.5" width="17" height="4.2" rx="2.1"/>
            <rect x="2" y="17" width="24" height="4.2" rx="2.1"/>
          </svg>
        </a>
      </div>

      <div class="cc-cm-brand-row">
        <svg class="cc-cm-trophy-hero" viewBox="0 0 48 48" fill="none" aria-hidden="true">
          <path d="M13 7h22v5h6v6.5c0 4.5-3.2 8.2-7.5 8.9-1.5 3.6-4.5 6.3-8.5 7.1V39h7v4H16v-4h7v-4.5c-4-.8-7-3.5-8.5-7.1C10.2 26.7 7 23 7 18.5V12h6V7Zm-2 9v2.5c0 2.2 1.2 4 3 4.8-.6-1.9-1-3.9-1-6V16h-2Zm26 0h-2v1.3c0 2.1-.4 4.1-1 6 1.8-.8 3-2.6 3-4.8V16Z" fill="#FFFFFF"/>
          <path d="M24 12.2l1.85 3.75 4.15.6-3 2.92.71 4.13L24 21.65l-3.71 1.95.71-4.13-3-2.92 4.15-.6L24 12.2Z" fill="#A60003"/>
        </svg>
        <div class="cc-cm-word-badge"><span>COMA</span></div>
      </div>

      <p class="cc-cm-subtitle">Connect Monthly Award</p>
    </div>
  </header>

  <section class="cc-cm-content">
    <!-- Month/Period Switcher Bar (< [cal] Date >) -->
    <div class="cc-cm-date-bar" aria-label="Pilih Periode COMA">
      <?php if ($prevPeriod): ?>
        <a id="comaPrevPeriod" class="cc-cm-date-nav" href="<?php echo base_url('coma?month=' . urlencode($prevPeriod['ym'])); ?>" aria-label="Periode Sebelumnya">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
      <?php else: ?>
        <span class="cc-cm-date-nav is-disabled" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        </span>
      <?php endif; ?>

      <label class="cc-cm-date-center" aria-label="Pilih Bulan COMA">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2.5"/><path d="M8 2v4M16 2v4M3 10h18"/><circle cx="8" cy="14" r="1" fill="currentColor"/><circle cx="12" cy="14" r="1" fill="currentColor"/><circle cx="16" cy="14" r="1" fill="currentColor"/></svg>
        <span id="comaDateLabel"><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php if (count($periods) > 1): ?>
          <select id="comaPeriodSelect" class="cc-cm-date-select" aria-label="Daftar Periode COMA">
            <?php foreach ($periods as $p): ?>
              <option value="<?php echo htmlspecialchars($p['ym'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($p['ym'] === $selectedYm) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($p['date_label'] . ' (' . $p['month_label'] . ')', ENT_QUOTES, 'UTF-8'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </label>

      <?php if ($nextPeriod): ?>
        <a id="comaNextPeriod" class="cc-cm-date-nav" href="<?php echo base_url('coma?month=' . urlencode($nextPeriod['ym'])); ?>" aria-label="Periode Berikutnya">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </a>
      <?php else: ?>
        <span class="cc-cm-date-nav is-disabled" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
        </span>
      <?php endif; ?>
    </div>

    <!-- 12 COMA Award Cards (3 Columns x 4 Rows Mobile, 4 Columns Desktop) -->
    <div class="cc-cm-grid" id="comaGrid">
      <?php foreach ($categories as $cat):
        $w = $cat['winner'];
        $shortName = $w ? $w['short_name'] : 'Belum Ada';
        $fullName = $w ? $w['full_name'] : 'Belum ada pemenang';
        $photoUrl = $w ? $w['photo_url'] : '';
        $initials = $w ? $w['initials'] : '-';
      ?>
      <button type="button"
              class="cc-cm-card js-coma-card"
              data-category="<?php echo htmlspecialchars($cat['key'], ENT_QUOTES, 'UTF-8'); ?>"
              aria-label="<?php echo htmlspecialchars($cat['title'] . ' ' . $cat['subtitle'] . ': ' . $fullName, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="cc-cm-card-head">
          <span class="cc-cm-card-ico"><?php echo cc_coma_icon_svg($cat['icon']); ?></span>
          <div class="cc-cm-card-titles">
            <div class="cc-cm-card-title"><?php echo htmlspecialchars($cat['title'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php if ($cat['subtitle'] !== ''): ?>
              <div class="cc-cm-card-sub"><?php echo htmlspecialchars($cat['subtitle'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="cc-cm-avatar-block">
          <div class="cc-cm-photo-circle">
            <?php if ($photoUrl !== ''): ?>
              <img src="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
            <?php else: ?>
              <span class="cc-cm-initials"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
          </div>
          <span class="cc-cm-top1-pill <?php echo $w ? '' : 'is-empty'; ?>">
            <?php echo $crownSvg; ?>
            <span>TOP 1</span>
          </span>
        </div>

        <div class="cc-cm-name-pill"><?php echo htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8'); ?></div>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Tentang COMA Info Card -->
    <button type="button" class="cc-cm-about-btn" id="comaAboutBtn" aria-label="Tentang COMA">
      <span class="cc-cm-about-ico">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/>
          <path d="M12 7.5v5.5"/>
          <circle cx="12" cy="16.4" r="0.9" fill="currentColor" stroke="none"/>
        </svg>
      </span>
      <span class="cc-cm-about-copy">
        <span class="cc-cm-about-title">Tentang COMA</span>
        <span class="cc-cm-about-sub">Program apresiasi bulanan Connect Agency</span>
      </span>
      <svg class="cc-cm-about-chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
    </button>
  </section>
</main>

<!-- Category Top-3 Detail Modal -->
<div class="cc-cm-modal-backdrop" id="comaDetailModal" role="dialog" aria-modal="true" aria-labelledby="comaModalTitle">
  <div class="cc-cm-modal-sheet">
    <div class="cc-cm-modal-head">
      <div class="cc-cm-modal-title-row">
        <span class="cc-cm-modal-ico" id="comaModalIco"></span>
        <div>
          <div class="cc-cm-modal-title" id="comaModalTitle">Top Producer</div>
          <div class="cc-cm-modal-sub" id="comaModalSub"></div>
        </div>
      </div>
      <button type="button" class="cc-cm-modal-close js-coma-modal-close" aria-label="Tutup">&times;</button>
    </div>
    <p class="cc-cm-modal-desc" id="comaModalDesc"></p>
    <div class="cc-cm-podium-list" id="comaModalList"></div>
  </div>
</div>

<!-- Tentang COMA Info Modal -->
<div class="cc-cm-modal-backdrop" id="comaAboutModal" role="dialog" aria-modal="true" aria-labelledby="comaAboutModalTitle">
  <div class="cc-cm-modal-sheet">
    <div class="cc-cm-modal-head">
      <div class="cc-cm-modal-title-row">
        <span class="cc-cm-modal-ico">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.4" r="0.9" fill="currentColor" stroke="none"/></svg>
        </span>
        <div>
          <div class="cc-cm-modal-title" id="comaAboutModalTitle">Tentang COMA</div>
          <div class="cc-cm-modal-sub">Connect Monthly Award</div>
        </div>
      </div>
      <button type="button" class="cc-cm-modal-close js-coma-modal-close" aria-label="Tutup">&times;</button>
    </div>
    <p class="cc-cm-modal-desc">
      COMA (Connect Monthly Award) adalah program apresiasi bulanan Connect Agency yang merayakan performa terbaik advisor di 12 kategori utama berdasarkan data produksi, kehadiran, layanan nasabah, kolaborasi, dan inovasi pada aplikasi Connect.
    </p>
    <div class="cc-cm-about-list">
      <?php foreach ($categories as $cat): ?>
        <div class="cc-cm-about-item">
          <strong><?php echo htmlspecialchars(trim($cat['title'] . ' ' . $cat['subtitle']), ENT_QUOTES, 'UTF-8'); ?></strong>
          <span><?php echo htmlspecialchars($cat['description'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include APPPATH . 'views/includes/cc_bottom_nav.php'; ?>
<?php include APPPATH . 'views/includes/footer.php'; ?>
<?php include APPPATH . 'views/includes/cc_desktop_shell_end.php'; ?>

<script>
(function () {
  var data = <?php echo json_encode($modalPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
  var sel = document.getElementById('comaPeriodSelect');
  if (sel) {
    sel.addEventListener('change', function () {
      var url = new URL(window.location.href);
      url.searchParams.set('month', sel.value);
      window.location.href = url.toString();
    });
  }

  var detailModal = document.getElementById('comaDetailModal');
  var aboutModal = document.getElementById('comaAboutModal');
  var icoEl = document.getElementById('comaModalIco');
  var titleEl = document.getElementById('comaModalTitle');
  var subEl = document.getElementById('comaModalSub');
  var descEl = document.getElementById('comaModalDesc');
  var listEl = document.getElementById('comaModalList');

  function esc(str) {
    var d = document.createElement('div');
    d.textContent = str == null ? '' : String(str);
    return d.innerHTML;
  }

  function closeAll() {
    if (detailModal) detailModal.classList.remove('is-open');
    if (aboutModal) aboutModal.classList.remove('is-open');
  }

  document.querySelectorAll('.js-coma-card').forEach(function (card) {
    card.addEventListener('click', function () {
      var key = card.getAttribute('data-category');
      var item = data[key];
      if (!item || !detailModal) return;
      icoEl.innerHTML = item.icon_svg || '';
      titleEl.textContent = item.title || '';
      subEl.textContent = item.subtitle || 'Connect Monthly Award';
      descEl.textContent = item.description || '';

      var rows = Array.isArray(item.top3) ? item.top3 : [];
      if (!rows.length) {
        listEl.innerHTML = '<div class="cc-cm-podium-row"><div class="cc-cm-podium-info"><div class="cc-cm-podium-name">Belum ada data pemenang pada periode ini.</div></div></div>';
      } else {
        listEl.innerHTML = rows.map(function (r) {
          var av = r.photo_url
            ? '<img src="' + esc(r.photo_url) + '" alt="">'
            : esc(r.initials || '?');
          return '<div class="cc-cm-podium-row ' + (r.rank === 1 ? 'is-rank-1' : '') + '">' +
            '<span class="cc-cm-podium-rank is-' + r.rank + '">' + r.rank + '</span>' +
            '<span class="cc-cm-podium-avatar">' + av + '</span>' +
            '<div class="cc-cm-podium-info">' +
              '<div class="cc-cm-podium-name">' + esc(r.full_name) + '</div>' +
              '<div class="cc-cm-podium-scope">' + esc(r.scope_label) + '</div>' +
            '</div>' +
            '<span class="cc-cm-podium-metric">' + esc(r.metric_label) + '</span>' +
          '</div>';
        }).join('');
      }
      detailModal.classList.add('is-open');
    });
  });

  var aboutBtn = document.getElementById('comaAboutBtn');
  if (aboutBtn && aboutModal) {
    aboutBtn.addEventListener('click', function () {
      aboutModal.classList.add('is-open');
    });
  }

  document.querySelectorAll('.js-coma-modal-close').forEach(function (btn) {
    btn.addEventListener('click', closeAll);
  });

  [detailModal, aboutModal].forEach(function (m) {
    if (!m) return;
    m.addEventListener('click', function (ev) {
      if (ev.target === m) closeAll();
    });
  });

  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') closeAll();
  });
})();
</script>
</body>
</html>
