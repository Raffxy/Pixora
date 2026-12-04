/**
 * Pixora Camera System
 * Handles webcam access, real-time CSS filters, photo capture, and gallery upload.
 */
const Camera = (() => {
    let videoEl = null;
    let stream = null;
    let currentFilter = 'none';
    let capturedPhotos = []; // array of base64 strings
    let requiredPhotos = 4;  // set by template
    let countdownInterval = null;

    const FILTERS = {
        Natural:   'none',
        Warm:      'saturate(1.3) sepia(0.2) brightness(1.1)',
        Cool:      'saturate(0.9) hue-rotate(20deg) brightness(1.05)',
        Vintage:   'sepia(0.6) contrast(1.1) brightness(0.9)',
        'B&W':     'grayscale(1) contrast(1.15)',
        Dreamy:    'saturate(1.4) blur(0.5px) brightness(1.1) contrast(0.9)',
        'Soft Pink':'saturate(1.2) sepia(0.15) hue-rotate(-10deg) brightness(1.1)',
        Film:      'sepia(0.3) contrast(1.2) saturate(0.8) brightness(0.95)',
        Retro:     'sepia(0.5) hue-rotate(10deg) saturate(1.4) contrast(1.1)',
        Cyber:     'saturate(2) hue-rotate(180deg) brightness(1.1) contrast(1.2)',
    };

    function init(videoSelector, requiredCount) {
        videoEl = document.querySelector(videoSelector);
        requiredPhotos = requiredCount || 4;
        capturedPhotos = [];
        buildFilterUI();
    }

    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: 'user' },
                audio: false
            });
            videoEl.srcObject = stream;
            await videoEl.play();
            showStatus('Camera ready! 📸', 'success');
        } catch (err) {
            showStatus('Could not access camera. Please allow camera permission.', 'error');
            console.error('Camera error:', err);
        }
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(t => t.stop());
            stream = null;
        }
    }

    function applyFilter(filterName) {
        currentFilter = filterName;
        const cssFilter = FILTERS[filterName] || 'none';
        if (videoEl) videoEl.style.filter = cssFilter;

        // Update active filter button
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('filter-btn--active', btn.dataset.filter === filterName);
        });
    }

    function buildFilterUI() {
        const container = document.getElementById('filterList');
        if (!container) return;
        container.innerHTML = '';
        Object.keys(FILTERS).forEach(name => {
            const btn = document.createElement('button');
            btn.className = 'filter-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-xs font-semibold border border-transparent transition-all duration-200 hover:border-pixora-purple hover:bg-purple-50 dark:hover:bg-slate-800';
            btn.dataset.filter = name;
            btn.innerHTML = `
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pixora-pink to-pixora-purple mb-1 filter-preview" style="filter:${FILTERS[name]}; background: linear-gradient(135deg,#FF9BD2,#C084FC)"></div>
                <span>${name}</span>`;
            btn.addEventListener('click', () => applyFilter(name));
            container.appendChild(btn);
        });
    }

    function captureWithCountdown(seconds = 3, onDone) {
        let count = seconds;
        const overlay = document.getElementById('countdownOverlay');
        const countEl = document.getElementById('countdownNum');
        if (overlay) overlay.classList.remove('hidden');

        countdownInterval = setInterval(() => {
            if (countEl) countEl.textContent = count;
            if (count <= 0) {
                clearInterval(countdownInterval);
                if (overlay) overlay.classList.add('hidden');
                capturePhoto();
                if (typeof onDone === 'function') onDone(capturedPhotos);
            }
            count--;
        }, 1000);
    }

    function capturePhoto() {
        if (!videoEl) return null;
        const canvas = document.createElement('canvas');
        canvas.width = videoEl.videoWidth || 640;
        canvas.height = videoEl.videoHeight || 480;
        const ctx = canvas.getContext('2d');

        // Apply current filter via CSS to canvas drawing
        ctx.filter = FILTERS[currentFilter] || 'none';
        ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);
        ctx.filter = 'none';

        const dataURL = canvas.toDataURL('image/jpeg', 0.95);
        capturedPhotos.push(dataURL);

        updatePhotoStrip();
        return dataURL;
    }

    function uploadFromGallery(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                capturedPhotos.push(e.target.result);
                updatePhotoStrip();
                resolve(e.target.result);
            };
            reader.readAsDataURL(file);
        });
    }

    function updatePhotoStrip() {
        const strip = document.getElementById('photoStrip');
        if (!strip) return;
        strip.innerHTML = '';
        capturedPhotos.forEach((src, i) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative rounded-xl overflow-hidden border-2 border-pixora-purple/30 aspect-[4/3]';
            wrapper.innerHTML = `
                <img src="${src}" class="w-full h-full object-cover" alt="Photo ${i+1}">
                <button onclick="Camera.removePhoto(${i})" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center hover:bg-red-600 transition-colors">✕</button>
                <span class="absolute bottom-1 left-1 bg-black/60 text-white text-xs px-2 py-0.5 rounded-full">#${i+1}</span>`;
            strip.appendChild(wrapper);
        });

        const countEl = document.getElementById('photoCount');
        if (countEl) countEl.textContent = `${capturedPhotos.length} / ${requiredPhotos}`;

        const proceedBtn = document.getElementById('proceedToEditor');
        if (proceedBtn) {
            proceedBtn.disabled = capturedPhotos.length < requiredPhotos;
            proceedBtn.classList.toggle('opacity-50', capturedPhotos.length < requiredPhotos);
        }
    }

    function removePhoto(index) {
        capturedPhotos.splice(index, 1);
        updatePhotoStrip();
    }

    function getPhotos() { return capturedPhotos; }
    function setRequiredCount(n) { requiredPhotos = n; updatePhotoStrip(); }

    function showStatus(msg, type = 'info') {
        const el = document.getElementById('cameraStatus');
        if (!el) return;
        const colors = { success: 'text-green-500', error: 'text-red-500', info: 'text-blue-500' };
        el.className = `text-sm font-medium ${colors[type] || 'text-gray-500'}`;
        el.textContent = msg;
    }

    return { init, startCamera, stopCamera, applyFilter, captureWithCountdown, capturePhoto, uploadFromGallery, removePhoto, getPhotos, setRequiredCount };
})();
