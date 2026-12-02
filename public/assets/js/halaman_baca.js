    // Data halaman cerita dikirim dari Laravel berdasarkan story_id.
const storyData = Array.isArray(window.storyPages)
    ? window.storyPages
    : [];

let currentPage = 0;

    let currentAudioObj = null; 
    let currentActiveLang = null;

    function formatTime(seconds) {
      if (isNaN(seconds)) return "0:00";
      const m = Math.floor(seconds / 60);
      const s = Math.floor(seconds % 60);
      return `${m}:${s < 10 ? '0' : ''}${s}`;
    }

    function resetAudioUI(lang) {
      document.getElementById(`icon-play-${lang}`).classList.remove('hidden');
      document.getElementById(`icon-pause-${lang}`).classList.add('hidden');
      document.getElementById(`progress-bar-${lang}`).style.width = '0%';
      document.getElementById(`time-${lang}`).innerText = "0:00 / 0:00";
    }

    function stopSemuaAudio() {
      if (currentAudioObj) {
        currentAudioObj.pause();
        currentAudioObj.currentTime = 0;
      }
      currentAudioObj = null;
      currentActiveLang = null;
      ['bali', 'indo', 'eng'].forEach(resetAudioUI);
    }

    function seekAudio(e, lang) {
      if (currentActiveLang === lang && currentAudioObj && currentAudioObj.duration) {
        const rect = e.currentTarget.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const width = rect.width;
        
        let newTime = (clickX / width) * currentAudioObj.duration;
        newTime = Math.max(0, Math.min(newTime, currentAudioObj.duration));
        
        currentAudioObj.currentTime = newTime;
        
        const progressPercent = (newTime / currentAudioObj.duration) * 100;
        document.getElementById(`progress-bar-${lang}`).style.width = `${progressPercent}%`;
        document.getElementById(`time-${lang}`).innerText = `${formatTime(newTime)} / ${formatTime(currentAudioObj.duration)}`;
      }
    }

    function toggleAudio(lang) {
      const data = storyData[currentPage];
      let audioPath = "";

      if (lang === 'bali') audioPath = data.audioBali;
      else if (lang === 'indo') audioPath = data.audioIndo;
      else if (lang === 'eng') audioPath = data.audioEng;

      if (!audioPath || audioPath === "") {
        alert("File audio belum diunggah untuk halaman ini.");
        return;
      }

      if (currentActiveLang === lang && currentAudioObj && !currentAudioObj.paused) {
        currentAudioObj.pause();
        document.getElementById(`icon-play-${lang}`).classList.remove('hidden');
        document.getElementById(`icon-pause-${lang}`).classList.add('hidden');
        return;
      }

      if (currentActiveLang === lang && currentAudioObj && currentAudioObj.paused) {
        currentAudioObj.play();
        document.getElementById(`icon-play-${lang}`).classList.add('hidden');
        document.getElementById(`icon-pause-${lang}`).classList.remove('hidden');
        return;
      }

      stopSemuaAudio();
      
      currentAudioObj = new Audio(audioPath);
      currentActiveLang = lang;

      currentAudioObj.addEventListener('loadedmetadata', () => {
        document.getElementById(`time-${lang}`).innerText = `0:00 / ${formatTime(currentAudioObj.duration)}`;
      });

      currentAudioObj.addEventListener('timeupdate', () => {
        const progressPercent = (currentAudioObj.currentTime / currentAudioObj.duration) * 100;
        document.getElementById(`progress-bar-${lang}`).style.width = `${progressPercent}%`;
        document.getElementById(`time-${lang}`).innerText = `${formatTime(currentAudioObj.currentTime)} / ${formatTime(currentAudioObj.duration)}`;
      });

      currentAudioObj.addEventListener('ended', () => {
        resetAudioUI(lang);
        currentAudioObj = null;
        currentActiveLang = null;
      });

      currentAudioObj.play().catch(e => console.log("Gagal memutar audio:", e));
      document.getElementById(`icon-play-${lang}`).classList.add('hidden');
      document.getElementById(`icon-pause-${lang}`).classList.remove('hidden');
    }

    function updatePage() {
      stopSemuaAudio();

      const currentData = storyData[currentPage];

      if (!currentData) {
        console.error("Data halaman cerita tidak tersedia.");
        return;
      }

      document.getElementById('scene-label').innerHTML = `<div class="w-2 h-2 bg-[#10B981] rounded-full"></div> ${currentData.adegan}`;
      document.getElementById('text-bali').innerText = currentData.bali;
      document.getElementById('text-indo').innerText = currentData.indo;
      document.getElementById('text-eng').innerText = currentData.eng;
      
      const illustrationContainer = document.getElementById('illustration-container');
      const defaultSvg = document.getElementById('default-svg');
      
      if(currentData.image && currentData.image !== "") {
        illustrationContainer.style.backgroundImage = `url('${currentData.image}')`;
        defaultSvg.style.display = 'none';
      } else {
        illustrationContainer.style.backgroundImage = 'none';
        defaultSvg.style.display = 'block';
      }
      // "Perbesar" only when the page has a picture (D-76)
      const zoomButton = document.getElementById('btn-zoom');
      if (zoomButton) zoomButton.style.display = currentData.image ? 'flex' : 'none';

      document.getElementById('page-indicator-text').innerText = `${currentPage + 1}/${storyData.length}`;

      const dotsContainer = document.getElementById('dots-container');
      dotsContainer.innerHTML = ''; 
      for (let i = 0; i < storyData.length; i++) {
        if (i === currentPage) {
          dotsContainer.innerHTML += `<div class="w-6 h-2 bg-[#10B981] rounded-full transition-all duration-300"></div>`;
        } else {
          dotsContainer.innerHTML += `<div class="w-2 h-2 bg-gray-200 rounded-full transition-all duration-300"></div>`;
        }
      }

      const btnPrev = document.getElementById('btn-prev');
      if (currentPage === 0) {
        btnPrev.disabled = true;
        btnPrev.className = "bg-emerald-50/50 border border-emerald-50 text-emerald-400 font-extrabold py-3.5 rounded-2xl flex items-center justify-center gap-2 text-sm cursor-not-allowed";
      } else {
        btnPrev.disabled = false;
        btnPrev.className = "bg-white border border-gray-200 text-[#1F2937] font-extrabold py-3.5 rounded-2xl flex items-center justify-center gap-2 text-sm shadow-sm hover:bg-gray-50 transition cursor-pointer";
      }

      const btnNext = document.getElementById('btn-next');
      if (currentPage === storyData.length - 1) {
        btnNext.innerHTML = `Lanjut Refleksi <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>`;
      } else {
        btnNext.innerHTML = `Selanjutnya <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>`;
      }
    }

    let readSent = false;

    function goNext() {
      if (currentPage < storyData.length - 1) {
        currentPage++;
        updatePage();
      } else {
        // Halaman terakhir: kirim "selesai membaca" sekali (dihitung server), lalu ke Refleksi.
        // Tanpa form (belum ada cerita yang dibuka): langsung ke Refleksi seperti biasa.
        const readForm = document.getElementById('readForm');
        if (!readForm) {
          window.location.href = "/halaman-refleksi";
          return;
        }
        if (readSent) return; // ketukan ganda tidak mengirim dua kali
        readSent = true;
        document.getElementById('btn-next').disabled = true;
        readForm.submit();
      }
    }

    function goPrev() {
      if (currentPage > 0) {
        currentPage--;
        updatePage();
      }
    }

    updatePage();

// --- PERBESAR GAMBAR (D-76): the current page's picture full screen ---
function openZoom() {
  const data = storyData[currentPage];
  if (!data || !data.image) return;
  document.getElementById('zoom-image').src = data.image;
  document.getElementById('zoom-popup').classList.remove('hidden');
}

function closeZoom() {
  document.getElementById('zoom-popup').classList.add('hidden');
}

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') closeZoom();
});
