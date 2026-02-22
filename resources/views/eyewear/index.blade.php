@extends('layouts.app')

@section('content')

<div class="container mt-5">

    {{-- ✅ Face Shape Detection CTA (TOP) --}}
      <h2 class="fw-bold mb-4">Available Eyewear Frames</h2>

    <div class="card shadow-sm border-0 rounded-4 p-3 mb-3">
        <form method="GET" action="{{ route('user.eyewear') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="q" class="form-label small text-muted mb-1">Search Frame</label>
                <input
                    id="q"
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Search brand or type..."
                    value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <label for="brand" class="form-label small text-muted mb-1">Category By Brand</label>
                <select id="brand" name="brand" class="form-select">
                    <option value="">All Brands</option>
                    @foreach(($brands ?? collect()) as $brandOption)
                        <option value="{{ $brandOption }}" @selected(($brand ?? '') === $brandOption)>
                            {{ $brandOption }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Apply</button>
            </div>
        </form>

        @if(($search ?? '') !== '' || ($brand ?? '') !== '')
            <div class="mt-2 d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Filtered results:
                    {{ $frames->total() }} frame{{ $frames->total() === 1 ? '' : 's' }} found
                </small>
                <a href="{{ route('user.eyewear') }}" class="btn btn-link btn-sm p-0">Clear Filters</a>
            </div>
        @endif
    </div>
    <div class="mb-4">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1">Want to know what is your face shape?</h5>
                    <p class="text-muted mb-0">
                        Click the button to open the camera and detect your face shape + recommended frame styles.
                    </p>
                </div>

                <button class="btn btn-primary btn-sm px-3 fw-semibold"
                        data-bs-toggle="modal"
                        data-bs-target="#faceShapeModal">
                    Find My Shape
                </button>
            </div>
        </div>
    </div>

  

    <div class="row">
        @forelse($frames as $frame)
        @php
            $firstImage = $frame->colors->first()?->image_path;
            $imageUrl = $firstImage
                ? asset('storage/'.$firstImage)
                : asset('images/default.png');
            $effectivePrice = !empty($frame->is_discounted) ? (float) $frame->final_price : (float) $frame->price;
        @endphp
        <div class="col-md-4 mb-4 frame-card-item"
             data-frame-id="{{ $frame->id }}"
             data-frame-meta="{{ strtolower(trim(($frame->brand ?? '') . ' ' . ($frame->type ?? ''))) }}"
             data-frame-brand="{{ e($frame->brand ?? '') }}"
             data-frame-type="{{ e($frame->type ?? '') }}"
             data-frame-image="{{ $imageUrl }}"
             data-frame-price="{{ number_format($effectivePrice, 2, '.', '') }}">
            <div class="card shadow-sm border-0 rounded-4 p-3 h-100">

                <img src="{{ $imageUrl }}"
                     class="card-img-top rounded-3 mb-2"
                     style="height:250px;object-fit:contain;background:#fafafa;">

                <div class="card-body text-center">
                    <h5 class="fw-bold">{{ $frame->brand }}</h5>
                    <p class="text-muted small mb-1">{{ $frame->type }}</p>
                    @if(!empty($frame->is_discounted))
                        <p class="mb-1">
                            <span class="badge text-bg-danger">{{ $frame->discount_label ?? 'SALE' }}</span>
                        </p>
                        <p class="mb-1 text-muted text-decoration-line-through">PHP {{ number_format($frame->price, 2) }}</p>
                        <p class="mb-1 fw-bold text-success">PHP {{ number_format($frame->final_price, 2) }}</p>
                        <p class="small text-warning mb-1">
                            Promo until {{ \Carbon\Carbon::parse($frame->discount_end_at)->format('M d, Y') }}
                        </p>
                    @else
                        <p class="mb-1">PHP {{ number_format($frame->price, 2) }}</p>
                    @endif

                    <div class="mb-2">
                        @foreach($frame->colors as $color)
                            <span class="d-inline-block rounded-circle border"
                                  title="{{ $color->color_name }}"
                                  style="background:{{ $color->color_code ?? '#ccc' }};
                                         width:18px;height:18px;margin:0 2px;">
                            </span>
                        @endforeach
                    </div>

                    <p class="small text-muted">Stock: {{ $frame->quantity }}</p>
                    <span class="badge rounded-pill text-bg-primary shape-match-badge mb-2" style="display:none;">
                        Recommended For You
                    </span>

                    <button
                        class="btn btn-outline-dark btn-sm try-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#tryOnModal"
                        data-image="{{ $imageUrl }}"
                        data-frame-id="{{ $frame->id }}">
                        Try Me
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
                <h5 class="fw-bold mb-1">No frames found</h5>
                <p class="text-muted mb-3">Try a different keyword or choose another brand.</p>
                <a href="{{ route('user.eyewear') }}" class="btn btn-outline-dark btn-sm">Show All Frames</a>
            </div>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $frames->links() }}
    </div>

    <div id="suggestedFramesSection" class="mt-4" style="display:none;">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <h5 class="fw-bold mb-1">Suggested Frames For Your Face Shape</h5>
            <p id="suggestedFramesSubtitle" class="text-muted small mb-3"></p>
            <div id="suggestedFramesGrid" class="row g-3"></div>
        </div>
    </div>

</div>

<style>
    .frame-card-item.shape-recommended-card .card {
        border: 1px solid #93c5fd !important;
        box-shadow: 0 12px 26px rgba(37, 99, 235, 0.15) !important;
    }

    .frame-card-item.shape-dim-card {
        opacity: 0.45;
        transition: opacity 0.2s ease-in-out;
    }

    .camera-shape-overlay {
        position: absolute;
        left: 10px;
        right: 10px;
        bottom: 10px;
        z-index: 5;
        background: rgba(15, 23, 42, 0.86);
        color: #f8fafc;
        border: 1px solid rgba(148, 163, 184, 0.45);
        border-radius: 10px;
        padding: 10px 12px;
        text-align: left;
        font-size: 12px;
        line-height: 1.45;
        backdrop-filter: blur(7px);
        display: none;
    }

    .suggested-frame-card .card {
        border: 1px solid #dbeafe;
        box-shadow: 0 8px 22px rgba(30, 64, 175, 0.12);
    }

    .face-shape-modal .modal-dialog {
        max-width: 880px;
    }

    .face-shape-modal .modal-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        background: #f8fbff;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
    }

    .face-shape-modal .modal-header {
        padding: 14px 18px;
        border-bottom: 1px solid #dbe5f2;
        background: linear-gradient(135deg, #eef6ff, #f9fbff);
    }

    .face-shape-modal .modal-title {
        font-size: 1.08rem;
        letter-spacing: .01em;
    }

    .face-shape-modal .modal-body {
        padding: 18px;
    }

    .face-shape-hint {
        color: #475569;
        background: #edf4ff;
        border: 1px solid #d7e7ff;
        border-radius: 12px;
        padding: 10px 12px;
        font-size: 0.95rem;
        margin-bottom: 12px;
    }

    .face-cam-stage {
        position: relative;
        width: 100%;
        max-width: 720px;
        margin: 0 auto;
        border-radius: 16px;
        overflow: hidden;
        background: #0f172a;
        border: 1px solid #cbd5e1;
        box-shadow: 0 12px 28px rgba(2, 6, 23, 0.2);
    }

    #faceVideo {
        width: 100%;
        background: #000;
        display: block;
    }

    #faceFrameOverlay {
        mix-blend-mode: multiply;
        filter: contrast(1.08) saturate(1.1);
        opacity: 0.95;
    }

    .face-shape-controls {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .face-shape-controls .btn {
        border-radius: 10px;
        min-width: 160px;
        font-weight: 600;
    }

    #faceSuggestedFramesSection .border {
        border: 1px solid #dbe5f2 !important;
        background: #ffffff !important;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    }
</style>

{{-- ================= TRY-ON MODAL ================= --}}
<div class="modal fade" id="tryOnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Virtual Try-On</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div class="d-flex justify-content-center mb-2">
                    <button id="detectShapeInTryBtn" class="btn btn-warning btn-sm" style="display:none;" disabled>
                        Align face to detect
                    </button>
                </div>

                <div class="face-cam-stage">
                    {{-- ✅ muted for iOS autoplay --}}
                    <video id="video" autoplay playsinline muted
  style="width:100%; max-width:640px; height:auto; background:#000; object-fit:contain;">
</video>


                    <img id="overlay"
                         style="position:absolute; top:50%; left:50%;
                                transform:translate(-50%, -50%);
                                display:none; pointer-events:none;">

                    <img id="finalPreview"
                         style="display:none;width:100%;max-width:640px;border-radius:12px;margin-top:10px;">

                    <div id="tryShapeOverlay" class="camera-shape-overlay"></div>
                </div>

                <button id="captureBtn" class="btn btn-success btn-sm mt-3" style="display:none;">
                    Take Picture
                </button>

                <button id="saveGalleryBtn" class="btn btn-primary btn-sm mt-2" style="display:none;">
                    Add to Gallery
                </button>

                <button id="deletePreviewBtn" class="btn btn-danger btn-sm mt-2" style="display:none;">
                    Delete
                </button>

                <div id="snapshotContainer" class="mt-3"></div>

                <div id="trySuggestedFramesSection" class="mt-3 text-start" style="display:none;">
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="fw-bold mb-1">Suggested Frames</div>
                        <div id="trySuggestedFramesSubtitle" class="small text-muted mb-2"></div>
                        <div id="trySuggestedFramesGrid" class="row g-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= FACE SHAPE MODAL ================= --}}
<div class="modal fade face-shape-modal" id="faceShapeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Face Shape Detection</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div class="face-shape-hint">
                    Press <b>Start Camera</b>, then press <b>Find Face Shape</b>.
                </div>

                <div style="position:relative; width:100%; max-width:640px; margin:auto;">
                    {{-- ✅ muted for iOS autoplay --}}
                    <video id="faceVideo" autoplay playsinline muted
                           style="width:100%; background:#000;"></video>

                    <img id="faceFrameOverlay"
                         style="position:absolute; top:50%; left:50%;
                                transform:translate(-50%, -50%);
                                display:none; pointer-events:none; z-index:4;">

                    <div id="faceShapeOverlay" class="camera-shape-overlay"></div>
                </div>

                {{-- ✅ IMPORTANT: mobile needs user click to start camera --}}
                <div class="face-shape-controls">
                    <button id="startFaceCamBtn" class="btn btn-primary btn-sm">
                        Start Camera
                    </button>

                    <button id="detectFaceShapeBtn" class="btn btn-warning btn-sm" style="display:none;" disabled>
                        Align face to detect
                    </button>
                </div>

                <div class="small text-muted mt-2">
                    Note: This is an estimate based on face landmarks.
                </div>

                <div id="faceSuggestedFramesSection" class="mt-3 text-start" style="display:none;">
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="fw-bold mb-1">Suggested Frames</div>
                        <div id="faceSuggestedFramesSubtitle" class="small text-muted mb-2"></div>
                        <div id="faceSuggestedFramesGrid" class="row g-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MediaPipe Face Mesh --}}
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4/face_mesh.min.js"></script>

<script>
/* ===========================
   TRY-ON VARIABLES
   =========================== */
const finalPreview = document.getElementById('finalPreview');
const deletePreviewBtn = document.getElementById('deletePreviewBtn');
const video = document.getElementById('video');
const overlay = document.getElementById('overlay');
const captureBtn = document.getElementById('captureBtn');
const detectShapeInTryBtn = document.getElementById('detectShapeInTryBtn');
const saveGalleryBtn = document.getElementById('saveGalleryBtn');
const snapshotContainer = document.getElementById('snapshotContainer');
const tryShapeOverlay = document.getElementById('tryShapeOverlay');

let stream = null;
let faceMesh = null;
let lastPose = null;
let lastSavedImagePath = null;
let currentFrameId = null;
let lastX = 0, lastY = 0, lastWidth = 0, lastAngle = 0;
let tryOnLandmarks = null;
let tryOnStableFrames = 0;

/* ===========================
   FACE SHAPE VARIABLES
   =========================== */
const faceVideo = document.getElementById('faceVideo');
const faceFrameOverlay = document.getElementById('faceFrameOverlay');
const startFaceCamBtn = document.getElementById('startFaceCamBtn');
const detectFaceShapeBtn = document.getElementById('detectFaceShapeBtn');
const faceShapeOverlay = document.getElementById('faceShapeOverlay');
const suggestedFramesSection = document.getElementById('suggestedFramesSection');
const suggestedFramesGrid = document.getElementById('suggestedFramesGrid');
const suggestedFramesSubtitle = document.getElementById('suggestedFramesSubtitle');
const trySuggestedFramesSection = document.getElementById('trySuggestedFramesSection');
const trySuggestedFramesGrid = document.getElementById('trySuggestedFramesGrid');
const trySuggestedFramesSubtitle = document.getElementById('trySuggestedFramesSubtitle');
const faceSuggestedFramesSection = document.getElementById('faceSuggestedFramesSection');
const faceSuggestedFramesGrid = document.getElementById('faceSuggestedFramesGrid');
const faceSuggestedFramesSubtitle = document.getElementById('faceSuggestedFramesSubtitle');

let faceStream = null;
let faceMeshShape = null;
let lastLandmarks = null;
let stableFrames = 0;
let faceOverlayX = 0;
let faceOverlayY = 0;
let faceOverlayWidth = 0;
let faceOverlayAngle = 0;
let tryOnDetectLoopRunning = false;
let pendingTryOnSelection = null;
let openTryAfterFaceClose = false;

const tryOnModalEl = document.getElementById('tryOnModal');
const faceShapeModalEl = document.getElementById('faceShapeModal');

/* ===========================
   CAMERA HELPERS
   =========================== */
function stopTryOnCamera() {
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    video.srcObject = null;
    video.style.display = 'none';
    overlay.style.display = 'none';
    if (tryShapeOverlay) {
        tryShapeOverlay.style.display = 'none';
        tryShapeOverlay.innerHTML = '';
    }
    if (detectShapeInTryBtn) {
        detectShapeInTryBtn.style.display = 'none';
        detectShapeInTryBtn.disabled = true;
        detectShapeInTryBtn.textContent = 'Align face to detect';
    }
}

async function startTryOnCamera() {
    const constraints = {
        audio: false,
        video: {
            facingMode: { ideal: "user" }, // front camera on phones
            width: { ideal: 640 },
            height: { ideal: 480 }
        }
    };

    stream = await navigator.mediaDevices.getUserMedia(constraints);
    video.srcObject = stream;

    // iOS needs play() after user interaction sometimes
    await new Promise(resolve => video.onloadedmetadata = resolve);
    await video.play();

    video.style.display = 'block';
    overlay.style.display = 'block';
}

async function ensureTryOnDetectionLoop() {
    if (!faceMesh) {
        faceMesh = new FaceMesh({
            locateFile: file => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4/${file}`
        });

        faceMesh.setOptions({
            maxNumFaces: 1,
            refineLandmarks: true,
            minDetectionConfidence: 0.5,
            minTrackingConfidence: 0.5
        });

        faceMesh.onResults(onTryOnResults);
    }

    if (tryOnDetectLoopRunning) return;

    let lastTime = 0;
    const FPS = 15;
    tryOnDetectLoopRunning = true;

    const detect = async (time) => {
        if (!stream) {
            tryOnDetectLoopRunning = false;
            return;
        }

        if (time - lastTime > 1000 / FPS) {
            lastTime = time;
            await faceMesh.send({ image: video });
        }
        requestAnimationFrame(detect);
    };

    requestAnimationFrame(detect);
}

async function activateFrameForTryOn(frameId, imageUrl) {
    lastSavedImagePath = null;
    tryOnLandmarks = null;
    tryOnStableFrames = 0;

    saveGalleryBtn.style.display = 'none';
    deletePreviewBtn.style.display = 'none';

    finalPreview.src = '';
    finalPreview.style.display = 'none';

    if (tryShapeOverlay) {
        tryShapeOverlay.style.display = 'none';
        tryShapeOverlay.innerHTML = '';
    }

    if (detectShapeInTryBtn) {
        detectShapeInTryBtn.style.display = 'inline-block';
        detectShapeInTryBtn.disabled = true;
        detectShapeInTryBtn.textContent = 'Align face to detect';
    }

    currentFrameId = String(frameId);
    overlay.src = imageUrl;
    overlay.style.display = 'block';

    if (!stream) {
        await startTryOnCamera();
    }

    captureBtn.style.display = 'inline-block';
    await ensureTryOnDetectionLoop();
}

function showTryModalFromSuggestion() {
    const tryModalInstance = window.bootstrap?.Modal?.getOrCreateInstance(tryOnModalEl);
    if (tryModalInstance) {
        tryModalInstance.show();
    }
}

function trySuggestedFrameById(frameId) {
    const target = document.querySelector(`.frame-card-item[data-frame-id="${frameId}"]`);
    if (!target) return;

    const imageUrl = target.dataset.frameImage || '';
    if (!imageUrl) return;

    if (tryOnModalEl.classList.contains('show')) {
        activateFrameForTryOn(frameId, imageUrl).catch(() => {});
        return;
    }

    pendingTryOnSelection = { frameId, imageUrl };

    if (faceShapeModalEl.classList.contains('show')) {
        openTryAfterFaceClose = true;
        const faceModalInstance = window.bootstrap?.Modal?.getOrCreateInstance(faceShapeModalEl);
        if (faceModalInstance) {
            faceModalInstance.hide();
            return;
        }
    }

    showTryModalFromSuggestion();
}

function stopFaceShapeCamera() {
    if (faceStream) {
        faceStream.getTracks().forEach(t => t.stop());
        faceStream = null;
    }
    faceVideo.srcObject = null;
}

function resetFaceFrameOverlay() {
    if (!faceFrameOverlay) return;
    faceFrameOverlay.style.display = 'none';
    faceFrameOverlay.removeAttribute('src');
    faceOverlayX = 0;
    faceOverlayY = 0;
    faceOverlayWidth = 0;
    faceOverlayAngle = 0;
}

function applyFrameInsideFaceModal(frameId) {
    const target = document.querySelector(`.frame-card-item[data-frame-id="${frameId}"]`);
    if (!target || !faceFrameOverlay) return;

    const imageUrl = target.dataset.frameImage || '';
    if (!imageUrl) return;

    faceFrameOverlay.src = imageUrl;
    faceFrameOverlay.style.display = 'block';
}

async function startFaceShapeCamera() {
    const constraints = {
        audio: false,
        video: {
            facingMode: { ideal: "user" }, // use "environment" if you want back camera
            width: { ideal: 640 },
            height: { ideal: 480 }
        }
    };

    faceStream = await navigator.mediaDevices.getUserMedia(constraints);
    faceVideo.srcObject = faceStream;

    await new Promise(resolve => faceVideo.onloadedmetadata = resolve);
    await faceVideo.play();
}

/* ===========================
   FACE SHAPE HELPERS
   =========================== */
function dist(a, b, vw, vh) {
    const ax = a.x * vw, ay = a.y * vh;
    const bx = b.x * vw, by = b.y * vh;
    return Math.hypot(ax - bx, ay - by);
}

function classifyFaceShape(m) {
    const L = m.faceLength;
    const C = m.cheekWidth;
    const J = m.jawWidth;
    const F = m.foreheadWidth;

    const lengthRatio = L / C;
    const jawRatio = J / C;
    const foreheadRatio = F / C;

    if (lengthRatio > 1.55) return "oblong";
    if (jawRatio > 0.92 && foreheadRatio < 0.90) return "square";
    if (jawRatio < 0.80 && foreheadRatio > 0.92) return "heart";
    if (jawRatio < 0.80 && foreheadRatio < 0.88 && lengthRatio < 1.35) return "round";

    if (lengthRatio >= 1.35 && lengthRatio <= 1.55 && jawRatio >= 0.80 && jawRatio <= 0.92) {
        return "oval";
    }
    return "diamond";
}

function recommendationsFor(shape) {
    const map = {
        round:   ["Rectangular", "Wayfarer", "Browline"],
        square:  ["Round", "Oval", "Aviator"],
        heart:   ["Aviator", "Round", "Bottom-heavy frames"],
        oblong:  ["Oversized", "Tall/deep frames", "Wayfarer"],
        diamond: ["Rimless", "Oval", "Cat-eye"],
        oval:    ["Most styles", "Wayfarer", "Aviator"]
    };
    return map[shape] || ["Most styles"];
}

function styleMatchesRecommendation(rec, frameMeta) {
    const name = (rec || '').toLowerCase();
    const meta = (frameMeta || '').toLowerCase();

    if (!meta) return false;
    if (name.includes('most styles')) return true;

    const keywordMap = {
        rectangular: ['rectangular', 'rectangle'],
        wayfarer: ['wayfarer'],
        browline: ['browline', 'clubmaster'],
        round: ['round'],
        oval: ['oval'],
        aviator: ['aviator'],
        'bottom-heavy frames': ['bottom-heavy', 'semi-rimless', 'rimless'],
        oversized: ['oversized', 'large'],
        'tall/deep frames': ['tall', 'deep'],
        rimless: ['rimless'],
        'cat-eye': ['cat-eye', 'cat eye'],
    };

    const keys = keywordMap[name] || [name];
    return keys.some(k => meta.includes(k));
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderSuggestedFrames(sectionEl, subtitleEl, gridEl, recs, matchedCards, clickMode = 'try_modal') {
    if (!sectionEl || !gridEl || !subtitleEl) {
        return;
    }

    if (!matchedCards.length) {
        sectionEl.style.display = 'none';
        gridEl.innerHTML = '';
        subtitleEl.textContent = '';
        return;
    }

    subtitleEl.textContent = `Based on your shape, these styles fit best: ${recs.join(', ')}`;

    gridEl.innerHTML = matchedCards.slice(0, 3).map(card => {
        const id = card.dataset.frameId || '';
        const brand = escapeHtml(card.dataset.frameBrand || 'Frame');
        const type = escapeHtml(card.dataset.frameType || '');
        const image = escapeHtml(card.dataset.frameImage || '');
        const price = Number(card.dataset.framePrice || 0).toFixed(2);

        return `
            <div class="col-md-4 suggested-frame-card">
                <div class="card h-100 rounded-3 border-0">
                    <img src="${image}" class="card-img-top rounded-top-3" style="height:180px;object-fit:contain;background:#f8fafc;">
                    <div class="card-body text-center">
                        <div class="fw-bold">${brand}</div>
                        <div class="text-muted small">${type}</div>
                        <div class="small mt-1">PHP ${price}</div>
                        <button class="btn btn-outline-primary btn-sm mt-2 suggested-try-btn" data-target-id="${id}">
                            ${clickMode === 'face_modal' ? 'Try In Camera' : 'Try This Frame'}
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    sectionEl.style.display = 'block';

    gridEl.querySelectorAll('.suggested-try-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target-id');
            if (!targetId) return;
            if (clickMode === 'face_modal') {
                applyFrameInsideFaceModal(targetId);
                return;
            }
            trySuggestedFrameById(targetId);
        });
    });
}

function highlightRecommendedFrames(shape, recs, target = 'page') {
    const cards = Array.from(document.querySelectorAll('.frame-card-item'));
    if (!cards.length) return;

    let matchedCount = 0;
    const matchedCards = [];

    cards.forEach(card => {
        const meta = card.dataset.frameMeta || '';
        const isMatch = recs.some(rec => styleMatchesRecommendation(rec, meta));
        const badge = card.querySelector('.shape-match-badge');

        if (isMatch) {
            matchedCount++;
            matchedCards.push(card);
            card.classList.add('shape-recommended-card');
            card.classList.remove('shape-dim-card');
            if (badge) badge.style.display = 'inline-flex';
        } else {
            card.classList.remove('shape-recommended-card');
            card.classList.add('shape-dim-card');
            if (badge) badge.style.display = 'none';
        }
    });

    // If no style names matched the current page, don't hide all cards.
    if (matchedCount === 0) {
        cards.forEach(card => {
            card.classList.remove('shape-recommended-card', 'shape-dim-card');
            const badge = card.querySelector('.shape-match-badge');
            if (badge) badge.style.display = 'none';
        });
        renderSuggestedFrames(suggestedFramesSection, suggestedFramesSubtitle, suggestedFramesGrid, recs, [], 'try_modal');
        renderSuggestedFrames(trySuggestedFramesSection, trySuggestedFramesSubtitle, trySuggestedFramesGrid, recs, [], 'try_modal');
        renderSuggestedFrames(faceSuggestedFramesSection, faceSuggestedFramesSubtitle, faceSuggestedFramesGrid, recs, [], 'face_modal');
        return;
    }

    // Always keep the page suggestion in sync.
    renderSuggestedFrames(suggestedFramesSection, suggestedFramesSubtitle, suggestedFramesGrid, recs, matchedCards, 'try_modal');

    // Show suggestions inside the active popup camera.
    if (target === 'try') {
        renderSuggestedFrames(trySuggestedFramesSection, trySuggestedFramesSubtitle, trySuggestedFramesGrid, recs, matchedCards, 'try_modal');
        renderSuggestedFrames(faceSuggestedFramesSection, faceSuggestedFramesSubtitle, faceSuggestedFramesGrid, recs, [], 'face_modal');
    } else if (target === 'face') {
        renderSuggestedFrames(faceSuggestedFramesSection, faceSuggestedFramesSubtitle, faceSuggestedFramesGrid, recs, matchedCards, 'face_modal');
        renderSuggestedFrames(trySuggestedFramesSection, trySuggestedFramesSubtitle, trySuggestedFramesGrid, recs, [], 'try_modal');
    } else {
        renderSuggestedFrames(trySuggestedFramesSection, trySuggestedFramesSubtitle, trySuggestedFramesGrid, recs, [], 'try_modal');
        renderSuggestedFrames(faceSuggestedFramesSection, faceSuggestedFramesSubtitle, faceSuggestedFramesGrid, recs, [], 'face_modal');
    }
}

function renderFaceShapeResult(shape, targetOverlay, target = 'page') {
    const recs = recommendationsFor(shape);

    const html = `
        <div><b>Detected face shape:</b> ${shape.toUpperCase()}</div>
        <div class="mt-2"><b>Suggested frame styles:</b> ${recs.join(", ")}</div>
        <div class="mt-2 small text-muted">
            Tip: Use the “Try Me” button on frames that match these styles.
        </div>
    `;

    const cameraHtml = `
        <div><b>Shape:</b> ${shape.toUpperCase()}</div>
        <div class="mt-1"><b>Best frames:</b> ${recs.join(", ")}</div>
        <div class="mt-1" style="opacity:.86;">Use Try Me on matching styles.</div>
    `;

    if (targetOverlay) {
        targetOverlay.style.display = 'block';
        targetOverlay.innerHTML = cameraHtml;
    }

    highlightRecommendedFrames(shape, recs, target);
}

/* ===========================
   TRY ME (TRY-ON MODAL)
   =========================== */
document.querySelectorAll('.try-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        renderSuggestedFrames(trySuggestedFramesSection, trySuggestedFramesSubtitle, trySuggestedFramesGrid, [], [], 'try_modal');
        try {
            await activateFrameForTryOn(btn.dataset.frameId, btn.dataset.image);
        } catch (err) {
            alert("Camera error: " + err.message);
            console.log(err);
        }
    });
});

function onTryOnResults(results) {
    if (!results.multiFaceLandmarks?.length) {
        tryOnLandmarks = null;
        tryOnStableFrames = 0;
        overlay.style.display = 'none';
        if (detectShapeInTryBtn) {
            detectShapeInTryBtn.disabled = true;
            detectShapeInTryBtn.textContent = 'Align face to detect';
        }
        return;
    }

    const lm = results.multiFaceLandmarks[0];
    tryOnLandmarks = lm;
    tryOnStableFrames = Math.min(tryOnStableFrames + 1, 20);
    if (detectShapeInTryBtn && tryOnStableFrames > 5) {
        detectShapeInTryBtn.disabled = false;
        detectShapeInTryBtn.textContent = 'Find Face Shape';
    }

   const rect = video.getBoundingClientRect();
const vw = rect.width;
const vh = rect.height;

    const leftEyeX = (lm[33].x + lm[133].x) / 2 * vw;
    const leftEyeY = (lm[33].y + lm[133].y) / 2 * vh;
    const rightEyeX = (lm[362].x + lm[263].x) / 2 * vw;
    const rightEyeY = (lm[362].y + lm[263].y) / 2 * vh;

    const centerX = (leftEyeX + rightEyeX) / 2;
    const centerY = (leftEyeY + rightEyeY) / 2;
    const dx = rightEyeX - leftEyeX;
    const dy = rightEyeY - leftEyeY;
    const angle = Math.atan2(dy, dx);
    const frameWidth = Math.hypot(dx, dy) * 2.1;

    lastX += (centerX - lastX) * 0.5;
    lastY += (centerY - lastY) * 0.5;
    lastWidth += (frameWidth - lastWidth) * 0.5;
    lastAngle += (angle - lastAngle) * 0.5;

    overlay.style.display = 'block';
    overlay.style.width = `${lastWidth}px`;
    overlay.style.left = `${lastX}px`;
    overlay.style.top = `${lastY}px`;
    overlay.style.transform = `translate(-50%, -50%) rotate(${lastAngle}rad)`;

    lastPose = { centerX: lastX, centerY: lastY, angle: lastAngle, frameWidth: lastWidth, vw, vh };
}

detectShapeInTryBtn.addEventListener('click', () => {
    if (!tryOnLandmarks) {
        if (tryShapeOverlay) {
            tryShapeOverlay.style.display = 'block';
            tryShapeOverlay.innerHTML = '<div><b>No face detected yet.</b></div><div class="mt-1">Center your face in camera and try again.</div>';
        }
        return;
    }

    const lm = tryOnLandmarks;
    const vw = video.videoWidth || 640;
    const vh = video.videoHeight || 480;

    const faceLength = dist(lm[10], lm[152], vw, vh);
    const cheekWidth = dist(lm[234], lm[454], vw, vh);
    const jawWidth = dist(lm[172], lm[397], vw, vh);
    const foreheadWidth = dist(lm[127], lm[356], vw, vh);

    const shape = classifyFaceShape({ faceLength, cheekWidth, jawWidth, foreheadWidth });
    renderFaceShapeResult(shape, tryShapeOverlay, 'try');
});

/* ===========================
   CAPTURE (TRY-ON)
   =========================== */
captureBtn.addEventListener('click', () => {
    if (!lastPose) return alert('No face detected.');

    const canvas = document.createElement('canvas');
    canvas.width = lastPose.vw;
    canvas.height = lastPose.vh;
    const ctx = canvas.getContext('2d');

    ctx.drawImage(video, 0, 0);

    const img = new Image();
    img.src = overlay.src;

    img.onload = () => {
        ctx.save();
        ctx.translate(lastPose.centerX, lastPose.centerY);
        ctx.rotate(lastPose.angle);

        const scale = lastPose.frameWidth / img.width;
        ctx.drawImage(
            img,
            -img.width * scale / 2,
            -img.height * scale / 2,
            img.width * scale,
            img.height * scale
        );

        ctx.restore();

        canvas.toBlob(async blob => {
            const formData = new FormData();
            formData.append('image', blob);
            formData.append('_token', '{{ csrf_token() }}');

            const res = await fetch('{{ route("tryon.capture") }}', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();

            if (data.success) {
                lastSavedImagePath = data.path;

                stopTryOnCamera();

                finalPreview.src = data.url;
                finalPreview.style.display = 'block';

                saveGalleryBtn.style.display = 'inline-block';
                deletePreviewBtn.style.display = 'inline-block';
            }
        }, 'image/png');
    };
});

/* ===========================
   SAVE TO GALLERY
   =========================== */
saveGalleryBtn.addEventListener('click', async () => {
    if (!lastSavedImagePath || !currentFrameId) return;

    const res = await fetch('{{ route("tryon.gallery.store") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ image_path: lastSavedImagePath, frame_id: currentFrameId })
    });

    const data = await res.json();
    if (data.success) {
        alert('Saved to gallery');
        saveGalleryBtn.style.display = 'none';
    }
});

/* ===========================
   DELETE PREVIEW
   =========================== */
deletePreviewBtn.addEventListener('click', async () => {
    if (!lastSavedImagePath) return;

    await fetch('{{ route("tryon.capture.delete") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ image_path: lastSavedImagePath })
    });

    lastSavedImagePath = null;

    finalPreview.src = '';
    finalPreview.style.display = 'none';
    saveGalleryBtn.style.display = 'none';
    deletePreviewBtn.style.display = 'none';

    try {
        await startTryOnCamera();
        await ensureTryOnDetectionLoop();
        tryOnLandmarks = null;
        tryOnStableFrames = 0;
        detectShapeInTryBtn.style.display = 'inline-block';
        detectShapeInTryBtn.disabled = true;
        detectShapeInTryBtn.textContent = 'Align face to detect';
    } catch (err) {
        alert("Camera error: " + err.message);
        console.log(err);
    }
});

/* ===========================
   FACE SHAPE MODAL (MOBILE SAFE)
   - Start camera ONLY when user clicks Start Camera
   =========================== */
startFaceCamBtn.addEventListener('click', async () => {
    // reset UI
    faceShapeOverlay.style.display = 'none';
    faceShapeOverlay.innerHTML = '';
    renderSuggestedFrames(faceSuggestedFramesSection, faceSuggestedFramesSubtitle, faceSuggestedFramesGrid, [], [], 'face_modal');
    resetFaceFrameOverlay();
    lastLandmarks = null;
    stableFrames = 0;
    detectFaceShapeBtn.style.display = 'inline-block';
    detectFaceShapeBtn.disabled = true;
    detectFaceShapeBtn.textContent = 'Align face to detect';

    // if already running, do nothing
    if (faceStream) return;

    try {
        await startFaceShapeCamera();
    } catch (err) {
        alert("Camera error: " + err.message);
        console.log(err);
        return;
    }

    if (typeof FaceMesh === 'undefined') {
        faceShapeOverlay.style.display = 'block';
        faceShapeOverlay.innerHTML = '<div><b>Detector failed to load.</b></div><div class="mt-1">Refresh page then try again.</div>';
        return;
    }

    // init FaceMesh once
    if (!faceMeshShape) {
        faceMeshShape = new FaceMesh({
            locateFile: file => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4/${file}`
        });

        faceMeshShape.setOptions({
            maxNumFaces: 1,
            refineLandmarks: true,
            minDetectionConfidence: 0.5,
            minTrackingConfidence: 0.5
        });

        faceMeshShape.onResults(onFaceShapeResults);
    }

    // Limit FPS for mobile performance
    let lastTime = 0;
    const FPS = 15;

    const detect = async (time) => {
        if (!faceStream) return;

        if (time - lastTime > 1000 / FPS) {
            lastTime = time;
            await faceMeshShape.send({ image: faceVideo });
        }
        requestAnimationFrame(detect);
    };
    requestAnimationFrame(detect);

    startFaceCamBtn.textContent = "Camera Started";
    startFaceCamBtn.disabled = true;

    detectFaceShapeBtn.style.display = 'inline-block';
});

function onFaceShapeResults(results) {
    if (!results.multiFaceLandmarks?.length) {
        lastLandmarks = null;
        stableFrames = 0;
        detectFaceShapeBtn.disabled = true;
        detectFaceShapeBtn.textContent = 'Align face to detect';
        if (faceFrameOverlay) {
            faceFrameOverlay.style.display = 'none';
        }
        return;
    }

    lastLandmarks = results.multiFaceLandmarks[0];
    stableFrames = Math.min(stableFrames + 1, 20);

    if (stableFrames > 5) {
        detectFaceShapeBtn.disabled = false;
        detectFaceShapeBtn.textContent = 'Find Face Shape';
    }

    if (faceFrameOverlay?.getAttribute('src')) {
        const lm = lastLandmarks;
        const rect = faceVideo.getBoundingClientRect();
        const vw = rect.width;
        const vh = rect.height;

        const leftEyeX = (lm[33].x + lm[133].x) / 2 * vw;
        const leftEyeY = (lm[33].y + lm[133].y) / 2 * vh;
        const rightEyeX = (lm[362].x + lm[263].x) / 2 * vw;
        const rightEyeY = (lm[362].y + lm[263].y) / 2 * vh;

        const centerX = (leftEyeX + rightEyeX) / 2;
        const centerY = (leftEyeY + rightEyeY) / 2;
        const dx = rightEyeX - leftEyeX;
        const dy = rightEyeY - leftEyeY;
        const angle = Math.atan2(dy, dx);
        const frameWidth = Math.hypot(dx, dy) * 2.1;

        faceOverlayX += (centerX - faceOverlayX) * 0.5;
        faceOverlayY += (centerY - faceOverlayY) * 0.5;
        faceOverlayWidth += (frameWidth - faceOverlayWidth) * 0.5;
        faceOverlayAngle += (angle - faceOverlayAngle) * 0.5;

        faceFrameOverlay.style.display = 'block';
        faceFrameOverlay.style.width = `${faceOverlayWidth}px`;
        faceFrameOverlay.style.left = `${faceOverlayX}px`;
        faceFrameOverlay.style.top = `${faceOverlayY}px`;
        faceFrameOverlay.style.transform = `translate(-50%, -50%) rotate(${faceOverlayAngle}rad)`;
    }
}

detectFaceShapeBtn.addEventListener('click', () => {
    if (!lastLandmarks) {
        faceShapeOverlay.style.display = 'block';
        faceShapeOverlay.innerHTML = '<div><b>No face detected yet.</b></div><div class="mt-1">Face the camera clearly, then try again.</div>';
        return;
    }

    const lm = lastLandmarks;
    const vw = faceVideo.videoWidth || 640;
    const vh = faceVideo.videoHeight || 480;

    const faceLength = dist(lm[10], lm[152], vw, vh);
    const cheekWidth = dist(lm[234], lm[454], vw, vh);
    const jawWidth = dist(lm[172], lm[397], vw, vh);
    const foreheadWidth = dist(lm[127], lm[356], vw, vh);

    const shape = classifyFaceShape({ faceLength, cheekWidth, jawWidth, foreheadWidth });
    renderFaceShapeResult(shape, faceShapeOverlay, 'face');
});

document.getElementById('faceShapeModal').addEventListener('hidden.bs.modal', () => {
    stopFaceShapeCamera();

    startFaceCamBtn.textContent = "Start Camera";
    startFaceCamBtn.disabled = false;

    detectFaceShapeBtn.style.display = 'none';
    detectFaceShapeBtn.disabled = true;
    detectFaceShapeBtn.textContent = 'Align face to detect';

    faceShapeOverlay.style.display = 'none';
    faceShapeOverlay.innerHTML = '';
    renderSuggestedFrames(faceSuggestedFramesSection, faceSuggestedFramesSubtitle, faceSuggestedFramesGrid, [], [], 'face_modal');
    resetFaceFrameOverlay();

    lastLandmarks = null;
    stableFrames = 0;

    if (openTryAfterFaceClose) {
        openTryAfterFaceClose = false;
        showTryModalFromSuggestion();
    }
});

/* ===========================
   TRY-ON MODAL CLEANUP
   =========================== */
document.getElementById('tryOnModal').addEventListener('shown.bs.modal', () => {
    if (!pendingTryOnSelection) return;

    const selected = pendingTryOnSelection;
    pendingTryOnSelection = null;

    activateFrameForTryOn(selected.frameId, selected.imageUrl).catch((err) => {
        alert("Camera error: " + err.message);
        console.log(err);
    });
});

document.getElementById('tryOnModal').addEventListener('hidden.bs.modal', () => {
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    video.srcObject = null;
    video.style.display = 'none';
    overlay.style.display = 'none';

    captureBtn.style.display = 'none';
    detectShapeInTryBtn.style.display = 'none';
    detectShapeInTryBtn.disabled = true;
    detectShapeInTryBtn.textContent = 'Align face to detect';
    saveGalleryBtn.style.display = 'none';
    deletePreviewBtn.style.display = 'none';

    finalPreview.style.display = 'none';
    finalPreview.src = '';
    tryShapeOverlay.style.display = 'none';
    tryShapeOverlay.innerHTML = '';
    renderSuggestedFrames(trySuggestedFramesSection, trySuggestedFramesSubtitle, trySuggestedFramesGrid, [], [], 'try_modal');

    snapshotContainer.innerHTML = '';
    lastPose = null;
    tryOnLandmarks = null;
    tryOnStableFrames = 0;
});
</script>
@endsection
