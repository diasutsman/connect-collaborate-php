(function () {
  var TOTAL_STEPS = 16; // 0 = Splash, 1..9 = Sliders, 10..14 = Reflections, 15 = Data Diri
  var currentStep = 0;
  var isSubmitting = false;

  var MONTH_ID = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  function getStepEl(idx) {
    return document.getElementById('wlaStep' + idx);
  }

  function showError(stepEl, msg) {
    if (!stepEl) return;
    var box = stepEl.querySelector('.cc-wla-error-banner');
    if (!box) return;
    box.textContent = msg;
    box.classList.add('is-visible');
  }

  function clearError(stepEl) {
    if (!stepEl) return;
    var box = stepEl.querySelector('.cc-wla-error-banner');
    if (!box) return;
    box.textContent = '';
    box.classList.remove('is-visible');
  }

  function goToStep(nextIdx) {
    if (nextIdx < 0 || nextIdx >= TOTAL_STEPS) return;
    var prevEl = getStepEl(currentStep);
    var nextEl = getStepEl(nextIdx);
    if (!nextEl) return;
    if (prevEl) {
      clearError(prevEl);
      prevEl.classList.remove('is-active');
    }
    currentStep = nextIdx;
    nextEl.classList.add('is-active');
    window.scrollTo({ top: 0, behavior: 'instant' in window ? 'instant' : 'auto' });
  }

  function formatDateID(isoDate) {
    if (!isoDate || isoDate.indexOf('-') === -1) return '';
    var parts = isoDate.split('-');
    if (parts.length !== 3) return isoDate;
    var y = parseInt(parts[0], 10);
    var m = parseInt(parts[1], 10) - 1;
    var d = parseInt(parts[2], 10);
    if (isNaN(y) || isNaN(m) || isNaN(d) || !MONTH_ID[m]) return isoDate;
    return d + ' ' + MONTH_ID[m] + ' ' + y;
  }

  function validateStep(idx) {
    var stepEl = getStepEl(idx);
    clearError(stepEl);

    // Reflection steps 10..14 require non-empty reflection text
    if (idx >= 10 && idx <= 14) {
      var ta = stepEl ? stepEl.querySelector('textarea') : null;
      if (ta && !ta.value.trim()) {
        showError(stepEl, 'Harap tuliskan jawaban refleksimu terlebih dahulu.');
        ta.focus();
        return false;
      }
    }

    // Data Diri step 15 validates all required fields
    if (idx === 15) {
      var requiredFields = [
        { id: 'fullname', label: 'Nama Lengkap' },
        { id: 'marriage', label: 'Status Pernikahan' },
        { id: 'datebirth', label: 'Tanggal Lahir' },
        { id: 'jobnow', label: 'Pekerjaan' },
        { id: 'joblength', label: 'Lama Kerja/Bisnis' },
        { id: 'phonenum', label: 'Handphone' },
        { id: 'email', label: 'Email' }
      ];
      for (var i = 0; i < requiredFields.length; i++) {
        var f = requiredFields[i];
        var el = document.getElementById(f.id);
        var val = el ? String(el.value || '').trim() : '';
        if (!val) {
          showError(stepEl, 'Harap isi ' + f.label + ' terlebih dahulu.');
          if (el && typeof el.focus === 'function') el.focus();
          return false;
        }
      }
      var emailEl = document.getElementById('email');
      var emailVal = emailEl ? emailEl.value.trim() : '';
      if (emailVal.indexOf('@') === -1 || emailVal.indexOf('.') === -1) {
        showError(stepEl, 'Format alamat email belum valid.');
        if (emailEl) emailEl.focus();
        return false;
      }
    }
    return true;
  }

  function submitAssessment() {
    if (isSubmitting) return;
    if (!validateStep(15)) return;

    var stepEl = getStepEl(15);
    var submitBtn = document.getElementById('btnSubmit');
    var baseUrl = (typeof base_url !== 'undefined' && base_url) ? base_url : '';

    var payload = {
      point1: (document.getElementById('point1') || {}).value || '5',
      point2: (document.getElementById('point2') || {}).value || '5',
      point3: (document.getElementById('point3') || {}).value || '5',
      point4: (document.getElementById('point4') || {}).value || '5',
      point5: (document.getElementById('point5') || {}).value || '5',
      point6: (document.getElementById('point6') || {}).value || '5',
      point7: (document.getElementById('point7') || {}).value || '5',
      point8: (document.getElementById('point8') || {}).value || '5',
      point9: (document.getElementById('point9') || {}).value || '5',
      crisis_cover: (document.getElementById('crisis_cover') || {}).value || '',
      jobdesc: (document.getElementById('jobdesc') || {}).value || '',
      jobsats: (document.getElementById('jobsats') || {}).value || '',
      jobneg: (document.getElementById('jobneg') || {}).value || '',
      jobpros: (document.getElementById('jobpros') || {}).value || '',
      jobhope: (document.getElementById('jobhope') || {}).value || '',
      fullname: (document.getElementById('fullname') || {}).value.trim(),
      marriage: (document.getElementById('marriage') || {}).value || 'Single',
      datebirth: (document.getElementById('datebirth') || {}).value || '',
      jobnow: (document.getElementById('jobnow') || {}).value.trim(),
      joblength: (document.getElementById('joblength') || {}).value.trim(),
      phonenum: (document.getElementById('phonenum') || {}).value.trim(),
      email: (document.getElementById('email') || {}).value.trim()
    };

    isSubmitting = true;
    if (submitBtn) {
      submitBtn.setAttribute('disabled', 'disabled');
      var lbl = submitBtn.querySelector('.cc-wla-btn-txt');
      if (lbl) lbl.textContent = 'Menyimpan...';
    }

    var bodyParts = [];
    for (var key in payload) {
      if (Object.prototype.hasOwnProperty.call(payload, key)) {
        bodyParts.push(encodeURIComponent(key) + '=' + encodeURIComponent(payload[key]));
      }
    }

    fetch(baseUrl + 'Assessment/answer', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: bodyParts.join('&')
    })
      .then(function (resp) {
        if (!resp.ok) throw new Error('HTTP ' + resp.status);
        return resp.text();
      })
      .then(function (text) {
        var newId = parseInt(String(text || '').trim(), 10);
        if (!newId || isNaN(newId)) {
          throw new Error('Respon penyimpanan tidak valid.');
        }
        window.location.href = baseUrl + 'Assessment/success?id=' + encodeURIComponent(String(newId));
      })
      .catch(function () {
        isSubmitting = false;
        if (submitBtn) {
          submitBtn.removeAttribute('disabled');
          var lbl = submitBtn.querySelector('.cc-wla-btn-txt');
          if (lbl) lbl.textContent = 'Lanjutkan';
        }
        showError(stepEl, 'Gagal menyimpan assessment. Periksa koneksi lalu coba lagi.');
      });
  }

  function initSliders() {
    var ranges = document.querySelectorAll('.js-wla-range');
    ranges.forEach(function (range) {
      var targetInputId = range.getAttribute('data-input');
      var targetDisplayId = range.getAttribute('data-display');
      var sync = function () {
        var val = String(range.value);
        var hidden = document.getElementById(targetInputId);
        var display = document.getElementById(targetDisplayId);
        if (hidden) hidden.value = val;
        if (display) display.textContent = val;
      };
      range.addEventListener('input', sync);
      range.addEventListener('change', sync);
      sync();
    });
  }

  function initDataDiriControls() {
    var marriageInput = document.getElementById('marriage');
    var toggles = document.querySelectorAll('.js-wla-marriage');
    toggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var val = btn.getAttribute('data-value') || 'Single';
        if (marriageInput) marriageInput.value = val;
        toggles.forEach(function (b) {
          var active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
      });
    });

    var dobInput = document.getElementById('datebirth');
    var dobLabel = document.getElementById('wlaDobLabel');
    var dobWrap = document.getElementById('wlaDobLabelWrap');
    var dobBox = document.getElementById('wlaDobBox');
    var syncDob = function () {
      if (!dobInput || !dobLabel) return;
      var formatted = formatDateID(dobInput.value);
      if (formatted) {
        dobLabel.textContent = formatted;
        dobLabel.classList.remove('is-placeholder');
        if (dobWrap) dobWrap.classList.remove('is-placeholder');
      } else {
        dobLabel.textContent = 'Pilih tanggal lahir';
        dobLabel.classList.add('is-placeholder');
        if (dobWrap) dobWrap.classList.add('is-placeholder');
      }
    };
    if (dobInput) {
      dobInput.addEventListener('change', syncDob);
      dobInput.addEventListener('input', syncDob);
      syncDob();
    }
    if (dobBox && dobInput) {
      dobBox.addEventListener('click', function () {
        if (typeof dobInput.showPicker === 'function') {
          try { dobInput.showPicker(); } catch (e) {}
        }
      });
    }
  }

  function initNavigation() {
    document.querySelectorAll('.js-wla-start').forEach(function (btn) {
      btn.addEventListener('click', function () {
        goToStep(1);
      });
    });

    document.querySelectorAll('.js-wla-next').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!validateStep(currentStep)) return;
        var nextIdx = parseInt(btn.getAttribute('data-next'), 10);
        if (!isNaN(nextIdx)) {
          goToStep(nextIdx);
        }
      });
    });

    document.querySelectorAll('.js-wla-prev').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var prevIdx = parseInt(btn.getAttribute('data-prev'), 10);
        if (!isNaN(prevIdx)) {
          goToStep(prevIdx);
        }
      });
    });

    var submitBtn = document.getElementById('btnSubmit');
    if (submitBtn) {
      submitBtn.addEventListener('click', function (e) {
        e.preventDefault();
        submitAssessment();
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initSliders();
      initDataDiriControls();
      initNavigation();
    });
  } else {
    initSliders();
    initDataDiriControls();
    initNavigation();
  }
})();
