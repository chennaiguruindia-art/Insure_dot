@extends('layouts.insuredot')

@section('title', 'KYC & Profile Setup | Insuredot')

@push('styles')
<style>
    .kyc-hero {
        background: linear-gradient(120deg, rgba(10, 42, 54, 0.92), rgba(15, 76, 92, 0.85)),
                    url('{{ asset('images/auth-bg.jpg') }}') center/cover no-repeat;
        color: #fff;
        padding: 2.5rem 0 4.5rem;
    }

    .kyc-shell {
        margin-top: -3rem;
        margin-bottom: 3rem;
    }

    .upload-tile {
        border: 1.5px dashed #94a3b8;
        border-radius: 1rem;
        background: #f8fbfc;
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, background-color .2s;
        min-height: 170px;
        display: grid;
        place-items: center;
    }

    .upload-tile:hover {
        border-color: var(--brand);
        background: #eef6f8;
    }

    .preview-thumb {
        max-height: 140px;
        max-width: 100%;
        border-radius: .5rem;
        display: none;
        object-fit: contain;
    }

    .step-pill {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .45rem 1rem;
        border-radius: 999px;
        font-size: .85rem;
        font-weight: 700;
        background: rgba(255, 255, 255, .15);
        color: rgba(255, 255, 255, .75);
    }

    .step-pill.active {
        background: #10b981;
        color: #fff;
    }
</style>
@endpush

@section('content')
<section class="kyc-hero">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Complete Your KYC &amp; Create Profile</h1>
                <p class="text-white-50 small mb-0">Upload your PAN &amp; Aadhaar once — Insuredot auto-fills your verified profile.</p>
            </div>
            <div class="d-flex gap-2">
                <span id="pill-step-1" class="step-pill active"><span>1</span> Upload PAN &amp; Aadhaar</span>
                <span id="pill-step-2" class="step-pill"><span>2</span> Review &amp; Create Profile</span>
            </div>
        </div>
    </div>
</section>

<section class="kyc-shell">
    <div class="container">
        <div class="card-clean p-4 p-lg-5">
            {{-- STEP 1: Upload PAN & Aadhaar --}}
            <div id="step-1-panel">
                <h2 class="h5 fw-bold mb-1">Step 1: Upload PAN Card &amp; Aadhaar Card</h2>
                <p class="text-muted small mb-4">Click <strong>Next</strong> after selecting both files. We will automatically extract your Aadhaar &amp; PAN details.</p>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="pan-file">PAN Card (Image or PDF)</label>
                        <label class="upload-tile w-100" for="pan-file">
                            <input id="pan-file" type="file" class="d-none" accept="image/*,.pdf,application/pdf">
                            <span id="pan-prompt">
                                <i class="bi bi-credit-card-2-front fs-2 text-secondary d-block mb-2"></i>
                                <span class="fw-semibold d-block">Click to upload PAN Card</span>
                                <span class="small text-muted">JPG, PNG, WEBP or PDF (max 10 MB)</span>
                            </span>
                            <img id="pan-preview-img" class="preview-thumb" alt="PAN preview">
                            <span id="pan-preview-pdf" class="d-none small fw-semibold text-primary"></span>
                        </label>
                        <div id="pan-status" class="small text-muted mt-2"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="aadhaar-file">Aadhaar Card (Image or PDF)</label>
                        <label class="upload-tile w-100" for="aadhaar-file">
                            <input id="aadhaar-file" type="file" class="d-none" accept="image/*,.pdf,application/pdf">
                            <span id="aadhaar-prompt">
                                <i class="bi bi-person-vcard fs-2 text-secondary d-block mb-2"></i>
                                <span class="fw-semibold d-block">Click to upload Aadhaar Card</span>
                                <span class="small text-muted">Image or e-Aadhaar PDF (max 10 MB)</span>
                            </span>
                            <img id="aadhaar-preview-img" class="preview-thumb" alt="Aadhaar preview">
                            <span id="aadhaar-preview-pdf" class="d-none small fw-semibold text-primary"></span>
                        </label>
                        <div id="aadhaar-status" class="small text-muted mt-2"></div>
                    </div>
                </div>

                <div id="step-1-error" class="alert alert-danger d-none mt-4 mb-0"></div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" id="next-btn" class="btn btn-brand btn-lg rounded-pill px-5">
                        Next: Fetch Details <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>

            {{-- STEP 2: Auto-filled Profile Review & Create --}}
            <div id="step-2-panel" class="d-none">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Step 2: Review Fetched Details &amp; Create Profile</h2>
                        <p class="text-muted small mb-0">Fields fetched from your Aadhaar &amp; PAN are pre-filled and locked. Complete any missing field below.</p>
                    </div>
                    <button type="button" id="back-btn" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i>Re-upload Documents
                    </button>
                </div>

                <form id="profile-form" method="POST" action="{{ route('onboarding.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="pan-number" class="form-label fw-semibold small">PAN Number</label>
                            <input id="pan-number" name="pan_number" type="text" maxlength="10" class="form-control text-uppercase" placeholder="ABCDE1234F" required>
                        </div>

                        <div class="col-md-6">
                            <label for="aadhar-number" class="form-label fw-semibold small">Aadhaar Number (12 digits)</label>
                            <input id="aadhar-number" name="aadhar_number" type="text" inputmode="numeric" maxlength="14" class="form-control" placeholder="1234 5678 9012" required>
                        </div>

                        <div class="col-md-6">
                            <label for="full-name" class="form-label fw-semibold small">Full Name</label>
                            <input id="full-name" name="name" type="text" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="dob" class="form-label fw-semibold small">Date of Birth</label>
                            <input id="dob" name="dob" type="date" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                            <input id="phone" name="phone" type="tel" maxlength="10" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small">Email Address <span class="text-muted">(Optional)</span></label>
                            <input id="email" name="email" type="email" class="form-control" placeholder="you@example.com">
                        </div>

                        <div class="col-md-4">
                            <label for="relation-type" class="form-label fw-semibold small">Relation (S/O, W/O, D/O)</label>
                            <input id="relation-type" name="relation_type" type="text" class="form-control" placeholder="S/O or W/O">
                        </div>

                        <div class="col-md-8">
                            <label for="guardian-name" class="form-label fw-semibold small">Parent / Husband Name</label>
                            <input id="guardian-name" name="guardian_name" type="text" class="form-control">
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold small">Address (auto-filled from Aadhaar — read-only)</label>
                            <textarea id="address" name="address" rows="3" class="form-control" readonly required></textarea>
                        </div>

                        <div class="col-md-3">
                            <label for="taluk" class="form-label fw-semibold small">Taluk</label>
                            <input id="taluk" name="taluk" type="text" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label for="district" class="form-label fw-semibold small">District</label>
                            <input id="district" name="district" type="text" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label for="state" class="form-label fw-semibold small">State</label>
                            <input id="state" name="state" type="text" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label for="pincode" class="form-label fw-semibold small">Pincode</label>
                            <input id="pincode" name="pincode" type="text" maxlength="6" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="occupation" class="form-label fw-semibold small">Occupation <span class="text-muted">(Optional)</span></label>
                            <input id="occupation" name="occupation" type="text" class="form-control" placeholder="Salaried / Business / Self-Employed">
                        </div>

                        <div class="col-md-6">
                            <label for="annual-income" class="form-label fw-semibold small">Annual Income (₹) <span class="text-muted">(Optional)</span></label>
                            <input id="annual-income" name="annual_income" type="number" min="0" class="form-control" placeholder="600000">
                        </div>
                    </div>

                    <div id="step-2-error" class="alert alert-danger d-none mt-4 mb-0"></div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" id="create-profile-btn" class="btn btn-emerald btn-lg rounded-pill px-5">
                            Create Profile &amp; Go to Main Page <i class="bi bi-check2-circle ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js" defer></script>
<script type="module">
    import * as pdfjsLib from 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.8.69/build/pdf.min.mjs';
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.8.69/build/pdf.worker.min.mjs';
    window.__pdfjsLib = pdfjsLib;
</script>
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const panInput = document.getElementById('pan-file');
    const aadhaarInput = document.getElementById('aadhaar-file');
    const nextBtn = document.getElementById('next-btn');
    const backBtn = document.getElementById('back-btn');
    const step1Panel = document.getElementById('step-1-panel');
    const step2Panel = document.getElementById('step-2-panel');
    const pill1 = document.getElementById('pill-step-1');
    const pill2 = document.getElementById('pill-step-2');
    const step1Error = document.getElementById('step-1-error');
    const step2Error = document.getElementById('step-2-error');
    const profileForm = document.getElementById('profile-form');
    const createProfileBtn = document.getElementById('create-profile-btn');

    const state = {
        panText: '',
        aadhaarQr: '',
        aadhaarText: '',
        panPromise: null,
        aadhaarPromise: null,
    };

    function scanCanvasForQr(canvas) {
        if (typeof window.jsQR !== 'function') return '';
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const code = window.jsQR(imgData.data, imgData.width, imgData.height, { inversionAttempts: 'attemptBoth' });
        return code ? code.data : '';
    }

    async function ocrSource(source) {
        if (!window.Tesseract) return '';
        const res = await window.Tesseract.recognize(source, 'eng');
        return res?.data?.text || '';
    }

    async function readDocument(file, isAadhaar, statusEl) {
        statusEl.textContent = 'Reading document...';
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
        let text = '';
        let qr = '';

        try {
            if (isPdf && window.__pdfjsLib) {
                const buffer = await file.arrayBuffer();
                let pdfDoc = null;
                try {
                    pdfDoc = await window.__pdfjsLib.getDocument({ data: buffer }).promise;
                } catch (err) {
                    if (err?.name === 'PasswordException') {
                        const pwd = window.prompt('PDF is password protected. Enter PDF password:');
                        if (pwd) pdfDoc = await window.__pdfjsLib.getDocument({ data: buffer, password: pwd }).promise;
                    }
                }
                if (pdfDoc) {
                    for (let p = 1; p <= Math.min(pdfDoc.numPages, 2); p++) {
                        const page = await pdfDoc.getPage(p);
                        const tc = await page.getTextContent();
                        let pageLines = '';
                        let lastY = null;
                        for (const item of tc.items) {
                            const y = item.transform ? Math.round(item.transform[5]) : null;
                            if (lastY !== null && y !== null && Math.abs(y - lastY) > 3) pageLines += '\n';
                            else if (pageLines && !pageLines.endsWith('\n') && !pageLines.endsWith(' ')) pageLines += ' ';
                            pageLines += item.str;
                            if (item.hasEOL) pageLines += '\n';
                            if (y !== null) lastY = y;
                        }
                        text += (text ? '\n' : '') + pageLines;
                        if (isAadhaar && !qr) {
                            const vp = page.getViewport({ scale: 2.0 });
                            const canvas = document.createElement('canvas');
                            canvas.width = vp.width;
                            canvas.height = vp.height;
                            await page.render({ canvasContext: canvas.getContext('2d'), viewport: vp }).promise;
                            qr = scanCanvasForQr(canvas);
                            if (!text.trim()) text = await ocrSource(canvas);
                        }
                    }
                }
            } else if (!isPdf) {
                const img = new Image();
                const url = URL.createObjectURL(file);
                try {
                    await new Promise((res, rej) => { img.onload = res; img.onerror = rej; img.src = url; });
                    const canvas = document.createElement('canvas');
                    canvas.width = img.naturalWidth;
                    canvas.height = img.naturalHeight;
                    canvas.getContext('2d').drawImage(img, 0, 0);
                    if (isAadhaar) qr = scanCanvasForQr(canvas);
                    text = await ocrSource(canvas);
                } finally {
                    URL.revokeObjectURL(url);
                }
            }
            statusEl.textContent = qr ? 'QR & text ready.' : (text.trim() ? 'Text extracted and ready.' : 'Ready for server scan.');
        } catch (e) {
            statusEl.textContent = 'Ready for server scan.';
        }

        if (isAadhaar) {
            state.aadhaarQr = qr;
            state.aadhaarText = text.trim();
        } else {
            state.panText = text.trim();
        }
    }

    function bindFilePreview(input, promptId, imgId, pdfId, statusId, isAadhaar) {
        const promptEl = document.getElementById(promptId);
        const imgEl = document.getElementById(imgId);
        const pdfEl = document.getElementById(pdfId);
        const statusEl = document.getElementById(statusId);

        input.addEventListener('change', () => {
            const file = input.files[0];
            imgEl.style.display = 'none';
            pdfEl.classList.add('d-none');
            promptEl.classList.remove('d-none');
            statusEl.textContent = '';

            if (!file) return;
            const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
            promptEl.classList.add('d-none');
            if (isPdf) {
                pdfEl.textContent = file.name;
                pdfEl.classList.remove('d-none');
            } else {
                imgEl.src = URL.createObjectURL(file);
                imgEl.style.display = 'block';
            }

            const p = readDocument(file, isAadhaar, statusEl);
            if (isAadhaar) state.aadhaarPromise = p;
            else state.panPromise = p;
        });
    }

    bindFilePreview(panInput, 'pan-prompt', 'pan-preview-img', 'pan-preview-pdf', 'pan-status', false);
    bindFilePreview(aadhaarInput, 'aadhaar-prompt', 'aadhaar-preview-img', 'aadhaar-preview-pdf', 'aadhaar-status', true);

    function setField(id, value, alwaysReadonly = false) {
        const el = document.getElementById(id);
        const v = (value || '').trim();
        el.value = v;
        el.readOnly = alwaysReadonly || v !== '';
    }

    nextBtn.addEventListener('click', async () => {
        step1Error.classList.add('d-none');
        if (!panInput.files[0] || !aadhaarInput.files[0]) {
            step1Error.textContent = 'Please upload both your PAN card and Aadhaar card before clicking Next.';
            step1Error.classList.remove('d-none');
            return;
        }

        nextBtn.disabled = true;
        nextBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Extracting details...';

        try {
            if (state.panPromise) await state.panPromise;
            if (state.aadhaarPromise) await state.aadhaarPromise;

            const fd = new FormData();
            fd.append('pan_card', panInput.files[0]);
            fd.append('aadhaar', aadhaarInput.files[0]);
            fd.append('aadhaar_qr_payload', state.aadhaarQr);
            fd.append('aadhaar_extracted_text', state.aadhaarText);
            fd.append('pan_extracted_text', state.panText);

            const res = await fetch('{{ route('onboarding.extract') }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: fd
            });
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Unable to process uploaded files.');
            }

            const f = data.fields || {};
            setField('pan-number', f.pan_number, false);
            setField('aadhar-number', f.aadhar_number, false);
            setField('full-name', f.name, false);
            setField('dob', f.dob, false);
            setField('phone', f.phone, false);
            setField('email', f.email, false);
            setField('relation-type', f.relation_type, false);
            setField('guardian-name', f.guardian_name, false);
            setField('address', f.address, true);
            setField('taluk', f.taluk, false);
            setField('district', f.district, false);
            setField('state', f.state, false);
            setField('pincode', f.pincode, false);

            step1Panel.classList.add('d-none');
            step2Panel.classList.remove('d-none');
            pill1.classList.remove('active');
            pill2.classList.add('active');
        } catch (err) {
            step1Error.textContent = err.message || 'Extraction failed. Please check your files.';
            step1Error.classList.remove('d-none');
        } finally {
            nextBtn.disabled = false;
            nextBtn.innerHTML = 'Next: Fetch Details <i class="bi bi-arrow-right ms-1"></i>';
        }
    });

    backBtn.addEventListener('click', () => {
        step2Panel.classList.add('d-none');
        step1Panel.classList.remove('d-none');
        pill2.classList.remove('active');
        pill1.classList.add('active');
    });

    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        step2Error.classList.add('d-none');
        createProfileBtn.disabled = true;
        createProfileBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying &amp; Creating Profile...';

        try {
            const res = await fetch('{{ route('onboarding.store') }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: new FormData(profileForm)
            });
            const data = await res.json();
            if (!res.ok || !data.verified) {
                throw new Error(data.message || 'Verification failed. Please check your details.');
            }
            window.location.href = data.redirect || '{{ route('insurance.home') }}';
        } catch (err) {
            step2Error.textContent = err.message || 'Could not create profile.';
            step2Error.classList.remove('d-none');
            createProfileBtn.disabled = false;
            createProfileBtn.innerHTML = 'Create Profile &amp; Go to Main Page <i class="bi bi-check2-circle ms-1"></i>';
        }
    });
</script>
@endpush
