/**
 * Pixora Canvas Editor - Fabric.js Based
 * Handles: template loading, photo placement, text, stickers, filters, download
 */
const Editor = (() => {
    let canvas = null;
    let currentTemplate = null;
    let photoSlots = [];       // Fabric Rect objects used as clip masks
    let capturedPhotos = [];   // Base64 array from Camera
    let activeObject = null;

    // ─────────────────────────────────────────────
    // INIT
    // ─────────────────────────────────────────────
    function init(canvasId) {
        canvas = new fabric.Canvas(canvasId, {
            preserveObjectStacking: true,
            selection: true,
        });
        canvas.on('selection:created', e => { activeObject = e.selected[0]; });
        canvas.on('selection:updated', e => { activeObject = e.selected[0]; });
        canvas.on('selection:cleared', () => { activeObject = null; });
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);
    }

    function resizeCanvas() {
        if (!canvas) return;
        const wrapper = document.getElementById('canvasWrapper');
        if (!wrapper) return;
        const maxW = wrapper.clientWidth;
        const scale = maxW / (currentTemplate ? currentTemplate.canvasWidth || 600 : 600);
        canvas.setZoom(Math.min(scale, 1));
        canvas.setWidth((currentTemplate ? currentTemplate.canvasWidth || 600 : 600) * Math.min(scale, 1));
        canvas.setHeight((currentTemplate ? currentTemplate.canvasHeight || 1800 : 1800) * Math.min(scale, 1));
        canvas.renderAll();
    }

    // ─────────────────────────────────────────────
    // LOAD TEMPLATE FROM CONFIG
    // ─────────────────────────────────────────────
    function loadTemplate(config, photos) {
        if (!canvas) return;
        canvas.clear();
        photoSlots = [];
        currentTemplate = config;
        capturedPhotos = photos || [];

        const cw = config.canvasWidth || 600;
        const ch = config.canvasHeight || 1800;

        // Set canvas background
        canvas.setBackgroundColor(config.backgroundColor || '#fff', canvas.renderAll.bind(canvas));
        canvas.setWidth(cw);
        canvas.setHeight(ch);

        // Draw photo slots as placeholder rects first
        config.slots.forEach((slot, i) => {
            const rect = new fabric.Rect({
                left: slot.x,
                top: slot.y,
                width: slot.width,
                height: slot.height,
                fill: '#f0e6f6',
                stroke: '#C084FC',
                strokeWidth: 2,
                rx: 12,
                ry: 12,
                selectable: false,
                evented: false,
                name: `slot_${i}`,
            });
            canvas.add(rect);
            photoSlots.push(rect);

            // If we have a photo for this slot, load it
            if (capturedPhotos[i]) {
                placePhotoInSlot(capturedPhotos[i], i, slot);
            }
        });

        // Load frame image on top
        if (config.frameImage) {
            fabric.Image.fromURL(config.frameImage, (img) => {
                img.set({
                    left: 0,
                    top: 0,
                    scaleX: cw / img.width,
                    scaleY: ch / img.height,
                    selectable: false,
                    evented: false,
                    name: 'frame_overlay',
                });
                canvas.add(img);
                canvas.moveTo(img, canvas.getObjects().length - 1);
                canvas.renderAll();
            }, { crossOrigin: 'anonymous' });
        }

        // Default text if config has it
        if (config.text) {
            addText(config.text.default || 'Pixora ✨', config.text);
        }

        resizeCanvas();
    }

    function placePhotoInSlot(dataURL, slotIndex, slot) {
        fabric.Image.fromURL(dataURL, (img) => {
            const scaleX = slot.width / img.width;
            const scaleY = slot.height / img.height;
            const scale = Math.max(scaleX, scaleY); // cover

            const clipRect = new fabric.Rect({
                left: slot.x,
                top: slot.y,
                width: slot.width,
                height: slot.height,
                rx: 12,
                ry: 12,
                absolutePositioned: true,
            });

            img.set({
                left: slot.x + (slot.width - img.width * scale) / 2,
                top: slot.y + (slot.height - img.height * scale) / 2,
                scaleX: scale,
                scaleY: scale,
                clipPath: clipRect,
                selectable: false,
                evented: false,
                name: `photo_${slotIndex}`,
            });

            // Remove old placeholder rect
            const placeholder = canvas.getObjects().find(o => o.name === `slot_${slotIndex}`);
            if (placeholder) canvas.remove(placeholder);

            canvas.add(img);
            canvas.sendToBack(img);
            canvas.renderAll();
        });
    }

    // ─────────────────────────────────────────────
    // TEXT TOOLS
    // ─────────────────────────────────────────────
    function addText(text = 'Type here...', options = {}) {
        const fabricText = new fabric.IText(text, {
            left: options.x || 50,
            top: options.y || 50,
            fontFamily: options.fontFamily || 'Poppins',
            fontSize: options.fontSize || 36,
            fill: options.color || '#1E293B',
            fontWeight: options.fontWeight || 'normal',
            textAlign: 'center',
            editable: true,
            name: 'text_' + Date.now(),
        });
        canvas.add(fabricText);
        canvas.setActiveObject(fabricText);
        canvas.renderAll();
        return fabricText;
    }

    function updateTextFont(fontFamily) {
        const obj = canvas.getActiveObject();
        if (obj && (obj.type === 'i-text' || obj.type === 'text')) {
            obj.set('fontFamily', fontFamily);
            canvas.renderAll();
        }
    }

    function updateTextColor(color) {
        const obj = canvas.getActiveObject();
        if (obj && (obj.type === 'i-text' || obj.type === 'text')) {
            obj.set('fill', color);
            canvas.renderAll();
        }
    }

    function updateTextSize(size) {
        const obj = canvas.getActiveObject();
        if (obj && (obj.type === 'i-text' || obj.type === 'text')) {
            obj.set('fontSize', parseInt(size));
            canvas.renderAll();
        }
    }

    // ─────────────────────────────────────────────
    // STICKER TOOLS
    // ─────────────────────────────────────────────
    function addSticker(url) {
        fabric.Image.fromURL(url, (img) => {
            const maxSize = 150;
            const scale = Math.min(maxSize / img.width, maxSize / img.height, 1);
            img.set({
                left: canvas.width / (2 * canvas.getZoom()) - (img.width * scale) / 2,
                top: canvas.height / (2 * canvas.getZoom()) - (img.height * scale) / 2,
                scaleX: scale,
                scaleY: scale,
                selectable: true,
                name: 'sticker_' + Date.now(),
            });
            canvas.add(img);
            canvas.setActiveObject(img);
            canvas.renderAll();
        }, { crossOrigin: 'anonymous' });
    }

    // ─────────────────────────────────────────────
    // OBJECT CONTROLS
    // ─────────────────────────────────────────────
    function deleteActiveObject() {
        const obj = canvas.getActiveObject();
        if (obj && obj.name !== 'frame_overlay' && !obj.name?.startsWith('photo_')) {
            canvas.remove(obj);
            canvas.renderAll();
        }
    }

    function bringForward() {
        const obj = canvas.getActiveObject();
        if (obj) { canvas.bringForward(obj); canvas.renderAll(); }
    }

    function sendBackward() {
        const obj = canvas.getActiveObject();
        if (obj) { canvas.sendBackwards(obj); canvas.renderAll(); }
    }

    // ─────────────────────────────────────────────
    // EXPORT / DOWNLOAD
    // ─────────────────────────────────────────────
    function exportCanvas(multiplier = 3) {
        if (!canvas) return null;
        // Temporarily remove zoom for export
        const zoom = canvas.getZoom();
        canvas.setZoom(1);
        canvas.setWidth(currentTemplate?.canvasWidth || 600);
        canvas.setHeight(currentTemplate?.canvasHeight || 1800);

        const dataURL = canvas.toDataURL({
            format: 'png',
            multiplier: multiplier,
            quality: 1,
        });

        // Restore zoom
        resizeCanvas();
        return dataURL;
    }

    function downloadPhoto(filename = 'pixora-photobooth.png') {
        const dataURL = exportCanvas(3);
        if (!dataURL) return;
        const a = document.createElement('a');
        a.href = dataURL;
        a.download = filename;
        a.click();
    }

    function getPreviewDataURL() {
        return exportCanvas(1);
    }

    // ─────────────────────────────────────────────
    // UNDO (simple)
    // ─────────────────────────────────────────────
    let history = [];
    function saveState() {
        history.push(canvas.toJSON(['name']));
        if (history.length > 30) history.shift();
    }

    function undo() {
        if (history.length < 2) return;
        history.pop();
        const prev = history[history.length - 1];
        canvas.loadFromJSON(prev, canvas.renderAll.bind(canvas));
    }

    canvas && canvas.on('object:modified', saveState);
    canvas && canvas.on('object:added', saveState);

    return {
        init,
        loadTemplate,
        placePhotoInSlot,
        addText,
        updateTextFont,
        updateTextColor,
        updateTextSize,
        addSticker,
        deleteActiveObject,
        bringForward,
        sendBackward,
        exportCanvas,
        downloadPhoto,
        getPreviewDataURL,
        undo,
        getCanvas: () => canvas,
    };
})();
