(function(){
  const ready = (fn) => {
    if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
  };

  const loadScript = (src) => new Promise((resolve, reject) => {
    const s = document.createElement('script');
    s.src = src; s.async = true; s.onload = resolve; s.onerror = reject; document.head.appendChild(s);
  });

  ready(async () => {
    const container = document.querySelector('.gtryon-container');
    if (!container || !window.GTRYON_DATA) return;

    const video = container.querySelector('.gtryon-video');
    const canvas = container.querySelector('.gtryon-canvas');
    const scaleInput = container.querySelector('.gtryon-scale');
    const offsetYInput = container.querySelector('.gtryon-offsetY');

    const ctx = canvas.getContext('2d');
    const frameImg = new Image();
    frameImg.crossOrigin = 'anonymous';
    frameImg.src = window.GTRYON_DATA.frameImage;

    let manualScale = Number(window.GTRYON_DATA.defaultScale || 1.0);
    let manualOffsetY = 0;

    let lastLandmarks = null;
    let useFaceMesh = !!window.GTRYON_DATA.enableFaceMesh;

    const resize = () => {
      const w = Math.min(container.clientWidth || 640, 800);
      const h = Math.round(w * 0.75);
      canvas.width = w;
      canvas.height = h;
    };

    const startCamera = async () => {
      try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
        video.srcObject = stream;
        await video.play();
        resize();
        requestAnimationFrame(draw);
      } catch (e) {
        console.warn('Camera access denied or unavailable', e);
      }
    };

    const draw = () => {
      if (!canvas.width || !canvas.height) return requestAnimationFrame(draw);
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      if (video.readyState >= 2) {
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      }

      // Compute overlay placement
      let overlay = null;
      if (lastLandmarks && lastLandmarks.length) {
        // Use outer eye corners: 33 (right eye outer) and 263 (left eye outer) in MediaPipe indices
        const pR = lastLandmarks[33];
        const pL = lastLandmarks[263];
        if (pR && pL) {
          const toPx = (p) => ({ x: p.x * canvas.width, y: p.y * canvas.height });
          const a = toPx(pR), b = toPx(pL);
          const midX = (a.x + b.x) / 2;
          const midY = (a.y + b.y) / 2;
          const dist = Math.hypot(a.x - b.x, a.y - b.y);
          const frameW = dist * 2.2; // heuristic: frames ~2.2x eye distance
          const aspect = frameImg.naturalHeight > 0 ? (frameImg.naturalHeight / frameImg.naturalWidth) : 0.4;
          const frameH = frameW * aspect;
          overlay = { x: midX - frameW/2, y: midY - frameH*0.35 + manualOffsetY, w: frameW * manualScale, h: frameH * manualScale };
        }
      }

      if (!overlay) {
        // Fallback: center-based manual controls
        const frameW = canvas.width * 0.6 * manualScale;
        const aspect = frameImg.naturalHeight > 0 ? (frameImg.naturalHeight / frameImg.naturalWidth) : 0.4;
        const frameH = frameW * aspect;
        overlay = {
          x: (canvas.width - frameW) / 2,
          y: (canvas.height * 0.45 - frameH / 2) + manualOffsetY,
          w: frameW,
          h: frameH
        };
      }

      if (frameImg.complete && frameImg.naturalWidth > 0) {
        ctx.drawImage(frameImg, overlay.x, overlay.y, overlay.w, overlay.h);
      }
      requestAnimationFrame(draw);
    };

    window.addEventListener('resize', resize);
    scaleInput && scaleInput.addEventListener('input', () => {
      manualScale = Number(scaleInput.value || 1);
    });
    offsetYInput && offsetYInput.addEventListener('input', () => {
      manualOffsetY = Number(offsetYInput.value || 0);
    });

    // Optional FaceMesh setup
    if (useFaceMesh) {
      try {
        await loadScript('https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js');
        await loadScript('https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js');
        // globals: FaceMesh, Camera
        if (window.FaceMesh && window.Camera) {
          const faceMesh = new window.FaceMesh({ locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}` });
          faceMesh.setOptions({ maxNumFaces: 1, refineLandmarks: true, minDetectionConfidence: 0.5, minTrackingConfidence: 0.5 });
          faceMesh.onResults((results) => {
            if (results && results.multiFaceLandmarks && results.multiFaceLandmarks.length) {
              lastLandmarks = results.multiFaceLandmarks[0];
            }
          });
          const camera = new window.Camera(video, {
            onFrame: async () => {
              await faceMesh.send({ image: video });
            },
            width: 640,
            height: 480
          });
          camera.start();
        } else {
          useFaceMesh = false; // fallback if libs not available
        }
      } catch (e) {
        console.warn('FaceMesh load failed, using manual overlay', e);
        useFaceMesh = false;
      }
    }

    await startCamera();
  });
})();


