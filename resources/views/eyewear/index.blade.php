@extends('layouts.app')

@section('content')

<div class="container mt-5">
    
    <h2 class="fw-bold mb-4">Available Eyewear Frames</h2>

    <div class="row">
        @foreach($frames as $frame)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 h-100">
                @php
                    $firstImage = $frame->colors->first()?->image_path;
                    $imageUrl = $firstImage
                        ? asset('storage/'.$firstImage)
                        : asset('images/default.png');
                @endphp

                <img src="{{ $imageUrl }}"
                     class="card-img-top rounded-3 mb-2"
                     style="height:250px;object-fit:contain;background:#fafafa;">

                <div class="card-body text-center">
                    <h5 class="fw-bold">{{ $frame->brand }}</h5>
                    <p class="text-muted small mb-1">{{ $frame->type }}</p>
                    <p class="mb-1">₱{{ number_format($frame->price, 2) }}</p>

                    <div class="mb-2">
                        @foreach($frame->colors as $color)
                            <span class="d-inline-block rounded-circle border"
                                  title="{{ $color->color_name }}"
                                  style="background:{{ $color->color_name ?? '#ccc' }};
                                         width:18px;height:18px;margin:0 2px;">
                            </span>
                        @endforeach
                    </div>

                    <p class="small text-muted">Stock: {{ $frame->quantity }}</p>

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
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $frames->links() }}
    </div>
</div>

{{-- ================= TRY-ON MODAL ================= --}}
<div class="modal fade" id="tryOnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Virtual Try-On</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div style="position:relative; width:100%; max-width:640px; margin:auto;">
                    <video id="video" autoplay playsinline style="width:100%; background:#000;"></video>
                    <img id="overlay"
                         style="position:absolute; top:50%; left:50%;
                                transform:translate(-50%, -50%);
                                display:none; pointer-events:none;">
                                <img id="finalPreview" 
     style="display:none;width:100%;max-width:640px;border-radius:12px;margin-top:10px;">

                </div>

                <button id="captureBtn" class="btn btn-success mt-3" style="display:none;">
                    Take Picture
                </button>

                <button id="saveGalleryBtn" class="btn btn-primary mt-2" style="display:none;">
                    Add to Gallery
                </button>

                <button id="deletePreviewBtn" class="btn btn-danger mt-2" style="display:none;">
                    Delete
                </button>

                <div id="snapshotContainer" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

{{-- MediaPipe Face Mesh --}}
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4/face_mesh.min.js"></script>

<script>
const finalPreview = document.getElementById('finalPreview');
const deletePreviewBtn = document.getElementById('deletePreviewBtn');
const video = document.getElementById('video');
const overlay = document.getElementById('overlay');
const captureBtn = document.getElementById('captureBtn');
const saveGalleryBtn = document.getElementById('saveGalleryBtn');
const snapshotContainer = document.getElementById('snapshotContainer');

let stream = null;
let faceMesh = null;
let lastPose = null;
let lastSavedImagePath = null;
let currentFrameId = null;
let lastX = 0, lastY = 0, lastWidth = 0, lastAngle = 0;
// ================= CAMERA CONTROL FUNCTIONS =================
function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    video.srcObject = null;
    video.style.display = 'none';
    overlay.style.display = 'none';
}

async function startCamera() {
    stream = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } });
    video.srcObject = stream;
    video.style.display = 'block';
    overlay.style.display = 'block';
}

/* ================= TRY ME ================= */
document.querySelectorAll('.try-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        lastSavedImagePath = null;
        
        saveGalleryBtn.style.display = 'none';
        deletePreviewBtn.style.display = 'none';

        overlay.src = btn.dataset.image;
        currentFrameId = btn.dataset.frameId;
        overlay.style.display = 'block';

        if (!stream) {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { width: 640, height: 480 }
            });
            video.srcObject = stream;
            captureBtn.style.display = 'inline-block';

            faceMesh = new FaceMesh({
                locateFile: file =>
                    `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh@0.4/${file}`
            });

            faceMesh.setOptions({
                maxNumFaces: 1,
                refineLandmarks: true,
                minDetectionConfidence: 0.5,
                minTrackingConfidence: 0.5
            });

            faceMesh.onResults(onResults);

            const detect = async () => {
                await faceMesh.send({ image: video });
                requestAnimationFrame(detect);
            };
            detect();
        }
    });
});

/* ================= FACE TRACKING ================= */
function onResults(results) {
    if (!results.multiFaceLandmarks?.length) {
        overlay.style.display = 'none';
        return;
    }

    const lm = results.multiFaceLandmarks[0];
    const vw = video.videoWidth || 640;
    const vh = video.videoHeight || 480;

    // Average left & right eye points for better centering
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

    // Smooth overlay movement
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

/* ================= CAPTURE ================= */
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

                // STOP the camera
                stopCamera();

                // Show captured image in finalPreview
                finalPreview.src = data.url;
                finalPreview.style.display = 'block';

                saveGalleryBtn.style.display = 'inline-block';
                deletePreviewBtn.style.display = 'inline-block';
            }
        }, 'image/png');
    };
});


/* ================= SAVE TO GALLERY ================= */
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

deletePreviewBtn.addEventListener('click', async () => {
    if (!lastSavedImagePath) return;

    // Delete from server
    await fetch('{{ route("tryon.capture.delete") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ image_path: lastSavedImagePath })
    });

    lastSavedImagePath = null;

    // Hide preview and buttons
    finalPreview.src = '';
    finalPreview.style.display = 'none';
    saveGalleryBtn.style.display = 'none';
    deletePreviewBtn.style.display = 'none';

    // Restart camera
    await startCamera();
});



/* ================= CLEANUP ================= */
document.getElementById('tryOnModal').addEventListener('hidden.bs.modal', () => {
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    video.srcObject = null;
    overlay.style.display = 'none';
    captureBtn.style.display = 'none';
    saveGalleryBtn.style.display = 'none';
    deletePreviewBtn.style.display = 'none';
    snapshotContainer.innerHTML = '';
});
</script>
@endsection
