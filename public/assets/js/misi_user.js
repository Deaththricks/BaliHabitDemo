    // Mission data is provided by MissionProgressController from the missions table.
const missionProgressConfig = window.missionProgressConfig || {};
const missionData = Array.isArray(missionProgressConfig.missions) ? missionProgressConfig.missions : [];
let missionAnswers = Object.assign({}, missionProgressConfig.answers || {});
let missionAttempt = missionProgressConfig.attempt || null;
let currentMission = 0;
let missionRequestInProgress = false;

function missionHeaders() {
  const csrf = document.querySelector('meta[name="csrf-token"]');
  return {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
  };
}

async function sendMissionRequest(url, payload) {
  const response = await fetch(url, {
    method: 'POST',
    headers: missionHeaders(),
    credentials: 'same-origin',
    body: JSON.stringify(payload || {})
  });
  const result = await response.json().catch(() => ({}));
  if (!response.ok) {
    throw new Error(result.message || `Permintaan gagal (${response.status}).`);
  }
  return result;
}

function setMissionStatus(message, isError = false) {
  const status = document.getElementById('mission-status');
  if (!status) return;
  status.textContent = message || '';
  status.classList.toggle('text-red-500', Boolean(isError));
  status.classList.toggle('text-slate-500', !isError);
}

function applyMissionSnapshot(snapshot) {
  if (!snapshot) return;
  if (snapshot.attempt) missionAttempt = snapshot.attempt;
  if (snapshot.answers) missionAnswers = Object.assign({}, snapshot.answers);
}

/**
 * The popup after a finished try, with our texts (D-66). `snapshot.reward` = {gained, full}
 * comes only with the answer that finished the try:
 * - stars gained: "+N Bintang Diperoleh!", then "Semua Misi Hari Ini…" when every mission
 *   was Sudah in this try, else "Kamu menyelesaikan x dari y misi!";
 * - +0 and the story already full: straight to Rekap, which shows "Bintang Sudah Penuh" (D-29);
 * - +0 not full: "+0 Bintang, Ayo coba lagi";
 * - no reward (a finished try opened again): "Semua Misi Terjawab!".
 */
function showMissionSuccess(snapshot) {
  const popup = document.getElementById('success-popup');
  if (!popup) return;
  const reward = snapshot && snapshot.reward ? snapshot.reward : null;

  if (reward && reward.gained === 0 && reward.full && popup.dataset.recapUrl) {
    window.location.href = popup.dataset.recapUrl;
    return;
  }

  const version = !reward ? 'reward-finished' : (reward.gained > 0 ? 'reward-gained' : 'reward-zero');
  ['reward-gained', 'reward-zero', 'reward-finished'].forEach(id => {
    document.getElementById(id)?.classList.toggle('hidden', id !== version);
  });

  if (version === 'reward-gained') {
    const done = Number(snapshot.done_count) || 0;
    const total = Number(snapshot.total_missions) || 0;
    const allDone = done >= total;
    document.getElementById('reward-gained-stars').textContent = String(reward.gained);
    document.getElementById('reward-done').textContent = String(done);
    document.getElementById('reward-total').textContent = String(total);
    document.getElementById('reward-all-done')?.classList.toggle('hidden', !allDone);
    document.getElementById('reward-some-done')?.classList.toggle('hidden', allDone);
  }

  popup.classList.remove('hidden');
  popup.classList.add('flex');
}

async function initializeMissionPage() {
  const totalElement = document.getElementById('total-mission-text');
  if (totalElement) totalElement.textContent = String(missionData.length);

  if (missionData.length === 0) {
    document.getElementById('mission-empty-state')?.classList.remove('hidden');
    document.getElementById('mission-progress-header')?.classList.add('hidden');
    document.getElementById('mission-main-card')?.classList.add('hidden');
    document.getElementById('mission-actions')?.classList.add('hidden');
    return;
  }

  let loadError = '';
  try {
    const snapshot = await sendMissionRequest(missionProgressConfig.startUrl, {});
    applyMissionSnapshot(snapshot);

    if (missionAttempt && missionAttempt.status === 'progress') {
      const firstUnanswered = missionData.findIndex(mission =>
        !Object.prototype.hasOwnProperty.call(
          missionAnswers,
          String(mission.mission_id)
        )
      );

      currentMission = firstUnanswered >= 0 ? firstUnanswered : 0;
    }
  } catch (error) {
    loadError = error.message || 'Progress misi belum dapat dimuat.';
  }

  updateMissionPage(!loadError);
  if (loadError) {
    setMissionStatus(loadError, true);
  } else if (missionAttempt && missionAttempt.status === 'completed') {
    // Re-opening a completed attempt should show its finished state, not active answer buttons.
    showMissionSuccess();
  }
}

document.addEventListener('DOMContentLoaded', initializeMissionPage);

function updateMissionPage(updateDefaultStatus = true) {
  if (missionData.length === 0) return;
  const data = missionData[currentMission];
  if (!data) return;

  const missionNumber = Number(data.order_number || (currentMission + 1));
  const label = document.getElementById('mission-label');
  const title = document.getElementById('mission-title');
  const pageIndicator = document.getElementById('page-indicator-text');
  if (label) label.innerHTML = `<div class="w-1.5 h-1.5 bg-[#10B981] rounded-full"></div> Misi ${missionNumber}`;
  if (title) title.textContent = data.title || 'Misi tanpa judul';
  if (pageIndicator) pageIndicator.textContent = String(currentMission + 1);

  // Tampilkan ilustrasi misi dari database jika tersedia.
  const image = document.getElementById('mission-image');
  const imagePlaceholder = document.getElementById('mission-image-placeholder');
  const illustration = typeof data.illustration === 'string'
    ? data.illustration.trim()
    : '';

  if (image && imagePlaceholder) {
    // Jika gambar gagal dimuat, tampilkan kembali placeholder.
    image.onerror = function () {
      image.removeAttribute('src');
      image.classList.add('hidden');
      imagePlaceholder.classList.remove('hidden');
    };

    // Tampilkan gambar setelah berhasil dimuat.
    image.onload = function () {
      image.classList.remove('hidden');
      imagePlaceholder.classList.add('hidden');
    };

    if (illustration) {
      image.classList.add('hidden');
      imagePlaceholder.classList.remove('hidden');
      image.src = illustration;
    } else {
      image.removeAttribute('src');
      image.classList.add('hidden');
      imagePlaceholder.classList.remove('hidden');
    }
  }
  // The star row and "Dapatkan N Bintang…" come from the page itself (D-66).

  const progressContainer = document.getElementById('progress-container');
  if (progressContainer) {
    progressContainer.innerHTML = '';
    missionData.forEach((mission, index) => {
      const missionId = String(mission.mission_id);
      const answered = Object.prototype.hasOwnProperty.call(missionAnswers, missionId);
      const answer = missionAnswers[missionId];
      let classes = 'w-3 h-3 rounded-full transition-all duration-300 ';
      if (index === currentMission) {
        classes = 'w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm shadow-sm transition-all duration-300 bg-[#10B981] text-white';
      } else if (answered && answer === true) {
        classes += 'bg-[#10B981]';
      } else if (answered && answer === false) {
        classes += 'bg-orange-300';
      } else {
        classes += 'bg-slate-200';
      }
      const marker = document.createElement('div');
      marker.className = classes;
      if (index === currentMission) marker.textContent = String(index + 1);
      marker.setAttribute('aria-label', `Misi ${index + 1}${answered ? (answer ? ', Sudah' : ', Belum') : ', belum dijawab'}`);
      progressContainer.appendChild(marker);
      if (index < missionData.length - 1) {
        const connector = document.createElement('div');
        connector.className = 'w-4 h-0.5 bg-slate-200';
        progressContainer.appendChild(connector);
      }
    });
  }

  const missionId = String(data.mission_id);
  const hasAnswer = Object.prototype.hasOwnProperty.call(missionAnswers, missionId);
  const currentAnswer = missionAnswers[missionId];
  const sudahButton = document.getElementById('btn-sudah');
  const belumButton = document.getElementById('btn-belum');
  const skipButton = document.getElementById('btn-skip');
  const attemptCompleted = Boolean(missionAttempt && missionAttempt.status === 'completed');
  [sudahButton, belumButton, skipButton].forEach(button => {
    if (!button) return;
    button.disabled = missionRequestInProgress || attemptCompleted;
    button.classList.toggle('opacity-50', missionRequestInProgress || attemptCompleted);
    button.classList.toggle('cursor-not-allowed', missionRequestInProgress || attemptCompleted);
  });
  const restartButton = document.getElementById('btn-restart-mission');
  if (restartButton) restartButton.disabled = missionRequestInProgress;
  if (sudahButton) sudahButton.classList.toggle('ring-2', hasAnswer && currentAnswer === true);
  if (sudahButton) sudahButton.classList.toggle('ring-emerald-300', hasAnswer && currentAnswer === true);
  if (belumButton) belumButton.classList.toggle('ring-2', hasAnswer && currentAnswer === false);
  if (belumButton) belumButton.classList.toggle('ring-orange-300', hasAnswer && currentAnswer === false);

  if (updateDefaultStatus) {
    if (hasAnswer) {
      setMissionStatus(`Jawaban tersimpan: ${currentAnswer ? 'Sudah' : 'Belum'}. Kamu dapat mengubahnya.`);
    } else {
      setMissionStatus('Pilih Sudah, Belum, atau Nanti Saja.');
    }
  }

  const previousButton = document.getElementById('btn-prev');
  if (previousButton) previousButton.style.display = currentMission === 0 ? 'none' : 'flex';
}

async function submitMissionAnswer(answer) {
  if (missionRequestInProgress || missionData.length === 0) return;
  if (missionAttempt && missionAttempt.status === 'completed') {
    setMissionStatus('Misi ini sudah selesai. Pilih Ulangi Misi untuk mengerjakan kembali.');
    return;
  }
  const data = missionData[currentMission];
  if (!data || !data.mission_id) return;

  missionRequestInProgress = true;
  updateMissionPage();
  setMissionStatus('Menyimpan jawaban...');

  let requestError = '';
  try {
    const snapshot = await sendMissionRequest(missionProgressConfig.answerUrl, {
      mission_id: Number(data.mission_id),
      answer: Boolean(answer)
    });
    applyMissionSnapshot(snapshot);

    if (missionAttempt && missionAttempt.status === 'completed') {
      showMissionSuccess(snapshot);
      return;
    }

    const nextUnanswered = missionData.findIndex(mission =>
      !Object.prototype.hasOwnProperty.call(missionAnswers, String(mission.mission_id))
    );
    if (nextUnanswered >= 0) {
      currentMission = nextUnanswered;
    } else if (currentMission < missionData.length - 1) {
      currentMission++;
    }
    updateMissionPage();
  } catch (error) {
    requestError = error.message || 'Jawaban gagal disimpan. Silakan coba lagi.';
  } finally {
    missionRequestInProgress = false;
    updateMissionPage(!requestError);
    if (requestError) setMissionStatus(requestError, true);
  }
}

function skipMission() {
  if (missionRequestInProgress || missionData.length === 0) return;
  if (missionAttempt && missionAttempt.status === 'completed') return;
  if (currentMission < missionData.length - 1) {
    currentMission++;
    updateMissionPage();
    return;
  }

  const firstUnanswered = missionData.findIndex(mission =>
    !Object.prototype.hasOwnProperty.call(missionAnswers, String(mission.mission_id))
  );
  if (firstUnanswered >= 0) {
    currentMission = firstUnanswered;
    updateMissionPage();
    setMissionStatus('Masih ada misi yang belum dijawab. Kamu bisa melanjutkannya nanti.');
  } else if (missionAttempt && missionAttempt.status === 'completed') {
    showMissionSuccess();
  }
}

function goPrev() {
  if (currentMission > 0 && !missionRequestInProgress) {
    currentMission--;
    updateMissionPage();
  }
}

/** Start a fresh attempt only after the user explicitly chooses Ulangi Misi. */
async function restartMission() {
  if (missionRequestInProgress || missionData.length === 0) return;

  missionRequestInProgress = true;
  setMissionStatus('Memulai ulang misi...');
  let requestError = '';

  try {
    const snapshot = await sendMissionRequest(missionProgressConfig.startUrl, { restart: true });
    applyMissionSnapshot(snapshot);

    currentMission = missionData.findIndex(mission =>
      !Object.prototype.hasOwnProperty.call(missionAnswers, String(mission.mission_id))
    );
    if (currentMission < 0) currentMission = 0;

    const popup = document.getElementById('success-popup');
    if (popup) {
      popup.classList.add('hidden');
      popup.classList.remove('flex');
    }
  } catch (error) {
    requestError = error.message || 'Attempt baru gagal dimulai. Silakan coba lagi.';
  } finally {
    missionRequestInProgress = false;
    updateMissionPage(!requestError);
    if (requestError) {
      setMissionStatus(requestError, true);
    } else {
      setMissionStatus('Attempt baru dimulai. Silakan kerjakan misi dari awal.');
    }
  }
}

// ================= SCRIPT MOBILE MENU & LOGOUT =================
    // Cek apakah variabel sudah dideklarasikan oleh file eksternal (script.js) agar tidak terjadi konflik
    if (typeof openLogoutModal === 'undefined') {
      window.openLogoutModal = function() {
        const modal = document.getElementById('logoutModal');
        const backdrop = document.getElementById('logoutBackdrop');
        const content = document.getElementById('logoutContent');
        const mobileMenu = document.getElementById('mobileMenu');
        
        if(mobileMenu) mobileMenu.classList.add('hidden');
        if(modal) {
          modal.classList.remove('hidden');
          void modal.offsetWidth; // Trigger reflow
          backdrop.classList.remove('opacity-0');
          content.classList.remove('scale-95', 'opacity-0');
          content.classList.add('scale-100', 'opacity-100');
        }
      };

      window.closeLogoutModal = function() {
        const modal = document.getElementById('logoutModal');
        const backdrop = document.getElementById('logoutBackdrop');
        const content = document.getElementById('logoutContent');
        
        if(backdrop) backdrop.classList.add('opacity-0');
        if(content) {
          content.classList.remove('scale-100', 'opacity-100');
          content.classList.add('scale-95', 'opacity-0');
        }
        setTimeout(() => { if(modal) modal.classList.add('hidden'); }, 300);
      };
    }

    if (typeof hamburgerBtn === 'undefined') {
      const hamburgerBtn = document.getElementById('hamburgerBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      const menuBackdrop = document.getElementById('menuBackdrop');
      const menuContent = document.getElementById('menuContent');
      const closeMenuBtn = document.getElementById('closeMenuBtn');

      if (hamburgerBtn && mobileMenu) {
        hamburgerBtn.addEventListener('click', () => {
          mobileMenu.classList.remove('hidden');
          void mobileMenu.offsetWidth;
          if(menuBackdrop) menuBackdrop.classList.remove('opacity-0');
          if(menuContent) {
            menuContent.classList.remove('-translate-y-[150%]');
            menuContent.classList.add('translate-y-0');
          }
        });
      }

      window.closeMobileMenu = function() {
        if(menuBackdrop) menuBackdrop.classList.add('opacity-0');
        if(menuContent) {
          menuContent.classList.remove('translate-y-0');
          menuContent.classList.add('-translate-y-[150%]');
        }
        setTimeout(() => { if(mobileMenu) mobileMenu.classList.add('hidden'); }, 300);
      };

      if (closeMenuBtn) closeMenuBtn.addEventListener('click', closeMobileMenu);
      if (menuBackdrop) menuBackdrop.addEventListener('click', closeMobileMenu);
    }