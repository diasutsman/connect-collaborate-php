<?php
/**
 * Unified Connect Collaborate Figma Logout Confirmation Modal.
 * Automatically intercepts every logout link (a[href*="home/logout"]) across Mobile & Desktop
 * and renders a Figma-styled confirmation dialog before completing sign-out.
 */
?>
<style>
  .cc-logout-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    align-items: center;
    justify-content: center;
    padding: 16px;
    font-family: 'Montserrat', sans-serif;
  }
  .cc-logout-backdrop.is-open {
    display: flex;
  }
  .cc-logout-dialog {
    width: 100%;
    max-width: 344px;
    background: #FFFFFF;
    border-radius: 22px;
    padding: 24px 20px 20px;
    text-align: center;
    box-shadow: 0 22px 54px rgba(15, 23, 42, 0.28);
    border: 1px solid rgba(15, 23, 42, 0.06);
    box-sizing: border-box;
    animation: ccLogoutPop 0.16s ease-out;
  }
  .cc-logout-dialog *, .cc-logout-dialog *::before, .cc-logout-dialog *::after {
    box-sizing: border-box;
  }
  @keyframes ccLogoutPop {
    from { opacity: 0; transform: scale(0.95) translateY(6px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
  }
  .cc-logout-ico {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    margin: 0 auto 14px;
    background: #FFF1F2;
    border: 1px solid #FECDD3;
    color: #BD0306;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .cc-logout-title {
    margin: 0 0 8px;
    font-family: 'Montserrat', sans-serif;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.25;
    color: #111827;
  }
  .cc-logout-desc {
    margin: 0 0 20px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.5;
    color: #4B5563;
  }
  .cc-logout-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }
  .cc-logout-btn {
    height: 44px;
    border-radius: 999px;
    border: 0;
    font-family: 'Montserrat', sans-serif;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none !important;
    transition: transform 0.12s ease, opacity 0.12s ease;
  }
  .cc-logout-btn:active {
    transform: scale(0.98);
  }
  .cc-logout-btn.is-cancel {
    background: #F3F4F6;
    color: #374151 !important;
    border: 1px solid #E5E7EB;
  }
  .cc-logout-btn.is-confirm {
    background: linear-gradient(276deg, #E22528 3.22%, #BD0306 61.69%);
    color: #FFFFFF !important;
    box-shadow: 0 6px 16px rgba(189, 3, 6, 0.30);
  }
  @media (prefers-reduced-motion: reduce) {
    .cc-logout-dialog { animation: none; }
    .cc-logout-btn { transition: none; }
  }
</style>

<div id="ccLogoutConfirmModal" class="cc-logout-backdrop" role="dialog" aria-modal="true" aria-labelledby="ccLogoutTitle" aria-hidden="true">
  <div class="cc-logout-dialog">
    <div class="cc-logout-ico" aria-hidden="true">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <h3 id="ccLogoutTitle" class="cc-logout-title">Keluar dari Akun?</h3>
    <p class="cc-logout-desc">Apakah Anda yakin ingin keluar dari Connect Collaborate? Anda perlu masuk kembali untuk melanjutkan.</p>
    <div class="cc-logout-actions">
      <button type="button" id="ccLogoutCancelBtn" class="cc-logout-btn is-cancel">Batal</button>
      <a href="<?php echo base_url('home/logout'); ?>" id="ccLogoutConfirmBtn" class="cc-logout-btn is-confirm">Ya, Keluar</a>
    </div>
  </div>
</div>

<script>
(function(){
  if (window.__ccLogoutConfirmBound) return;
  window.__ccLogoutConfirmBound = true;

  var modal = document.getElementById('ccLogoutConfirmModal');
  var cancelBtn = document.getElementById('ccLogoutCancelBtn');
  var confirmBtn = document.getElementById('ccLogoutConfirmBtn');
  if (!modal || !cancelBtn || !confirmBtn) return;

  function openLogoutModal(href) {
    confirmBtn.setAttribute('href', href || <?php echo json_encode(base_url('home/logout')); ?>);
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    cancelBtn.focus();
  }

  function closeLogoutModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
  }

  document.addEventListener('click', function(e) {
    var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!link || link.id === 'ccLogoutConfirmBtn' || link.getAttribute('data-logout-confirmed') === '1') return;
    var href = link.getAttribute('href') || '';
    if (/\/home\/logout(\b|\?|$)/i.test(href)) {
      e.preventDefault();
      e.stopPropagation();
      // Close any open mobile utility drawer cleanly behind the modal
      document.querySelectorAll('#ccUtilityDrawer.open, #ccRoleUtilDrawer.open').forEach(function(d){
        d.classList.remove('open');
      });
      openLogoutModal(href);
    }
  }, true);

  cancelBtn.addEventListener('click', closeLogoutModal);
  modal.addEventListener('click', function(e) {
    if (e.target === modal) closeLogoutModal();
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) {
      closeLogoutModal();
    }
  });
})();
</script>
