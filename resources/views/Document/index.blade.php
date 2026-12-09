<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Personal details | {{ config('app.name', 'Insuredot') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #172b4d;
            --muted: #64748b;
            --brand: #176b87;
            --brand-dark: #10566e;
            --canvas: #f3f7fa;
        }

        body {
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e6edf2;
        }

        .brand-mark {
            display: inline-grid;
            width: 2.25rem;
            height: 2.25rem;
            place-items: center;
            border-radius: .75rem;
            background: #e7f4f7;
            color: var(--brand);
            font-weight: 800;
        }

        .page-wrap {
            max-width: 1060px;
        }

        .form-card,
        .info-card {
            border: 1px solid #e7edf2;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 12px 32px rgb(23 43 77 / 5%);
        }

        .form-label {
            font-size: .92rem;
            font-weight: 650;
        }

        .form-control {
            min-height: 48px;
            border-color: #d9e2e9;
            border-radius: .65rem;
        }

        textarea.form-control {
            min-height: 108px;
        }

        .form-control[readonly] {
            background-color: #f8fafc;
            color: #334155;
            cursor: not-allowed;
        }

        .form-control:focus {
            border-color: #77b5c5;
            box-shadow: 0 0 0 .2rem rgb(23 107 135 / 12%);
        }

        .upload-box {
            display: grid;
            min-height: 150px;
            place-items: center;
            padding: 1.25rem;
            border: 1px dashed #9bb7c5;
            border-radius: .75rem;
            background: #f8fbfc;
            text-align: center;
            cursor: pointer;
        }

        .upload-box:hover {
            border-color: var(--brand);
            background: #f1f8fa;
        }

        .upload-box:focus-within {
            outline: 3px solid rgb(23 107 135 / 16%);
        }

        .upload-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .preview-image {
            display: none;
            max-width: 100%;
            max-height: 190px;
            border-radius: .5rem;
            object-fit: contain;
        }

        .btn-brand {
            border-color: var(--brand);
            background: var(--brand);
            color: #fff;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            border-color: var(--brand-dark);
            background: var(--brand-dark);
            color: #fff;
        }

        .text-muted-custom {
            color: var(--muted);
        }

        @media (min-width: 992px) {
            .info-card {
                position: sticky;
                top: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="container page-wrap d-flex align-items-center justify-content-between py-3" aria-label="Main navigation">
            <a class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold" href="/">
                <span class="brand-mark" aria-hidden="true">I</span>
                <span>{{ config('app.name', 'Insuredot') }}</span>
            </a>
            <span class="small text-muted-custom">Personal details</span>
        </nav>
    </header>

    <main class="container page-wrap py-4 py-lg-5">
        <div class="mb-4">
            <p class="small fw-semibold text-uppercase mb-2" style="letter-spacing: .12em; color: var(--brand);">Profile information</p>
            <h1 class="h2 fw-bold mb-2">Share your details</h1>
            <p class="text-muted-custom mb-0">Enter your personal information and attach an Aadhaar image or PDF.</p>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <section class="form-card p-3 p-md-4 p-xl-5" aria-labelledby="form-title">
                    <h2 id="form-title" class="h5 fw-bold mb-4">Personal &amp; Aadhaar verification</h2>
                    <form id="personal-details-form" action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="qr-payload" name="qr_payload" value="{{ old('qr_payload') }}">
                        <input type="hidden" id="extracted-text" name="extracted_text" value="{{ old('extracted_text') }}">

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="aadhaar-file" class="form-label">1. Upload Aadhaar document (Image or PDF)</label>
                                <label class="upload-box position-relative w-100" for="aadhaar-file">
                                    <input id="aadhaar-file" class="upload-input" name="aadhaar" type="file" accept="image/*,.pdf,application/pdf" aria-describedby="upload-help" required>
                                    <span id="upload-prompt">
                                        <span class="d-block fw-semibold mb-1">Choose a file or drop it here</span>
                                        <span class="small text-muted-custom">Image or e-Aadhaar PDF, up to 10 MB</span>
                                    </span>
                                    <img id="image-preview" class="preview-image" alt="Selected Aadhaar document preview">
                                    <span id="pdf-preview" class="d-none small fw-semibold"></span>
                                </label>
                                <div id="upload-help" class="form-text">Uploading automatically reads and fills Name, DOB, S/O or W/O, Address, Taluk, District, State &amp; Pincode.</div>
                                <div id="extract-status" class="small text-muted-custom mt-2"></div>
                                <div id="file-error" class="small text-danger mt-1" role="alert"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="aadhar-number" class="form-label">Aadhaar number</label>
                                <input id="aadhar-number" name="aadhar_number" type="text" inputmode="numeric" maxlength="14" value="{{ old('aadhar_number') }}" class="form-control" placeholder="1234 5678 9012" required>
                                <div class="form-text">Auto-filled if visible on card; masked on save.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="full-name" class="form-label">Full name (as on Aadhaar)</label>
                                <input id="full-name" name="name" type="text" value="{{ old('name') }}" class="form-control" autocomplete="name" placeholder="Auto-filled from Aadhaar" required>
                            </div>

                            <div class="col-md-6">
                                <label for="date-of-birth" class="form-label">Date of birth</label>
                                <input id="date-of-birth" name="dob" type="date" value="{{ old('dob') }}" class="form-control" autocomplete="bday" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone-number" class="form-label">Phone number</label>
                                <input id="phone-number" name="phone" type="tel" value="{{ old('phone') }}" class="form-control" autocomplete="tel" inputmode="tel" pattern="[0-9+\-\s()]{7,20}" placeholder="+91 98765 43210" aria-describedby="phone-help" required>
                                <div id="phone-help" class="form-text">Auto-filled if printed on e-Aadhaar; otherwise enter manually.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="relation-type" class="form-label">Relation (S/O, W/O, D/O)</label>
                                <input id="relation-type" name="relation_type" type="text" list="relation-options" value="{{ old('relation_type') }}" class="form-control" placeholder="S/O or W/O">
                                <datalist id="relation-options">
                                    <option value="S/O">
                                    <option value="W/O">
                                    <option value="D/O">
                                    <option value="C/O">
                                </datalist>
                            </div>

                            <div class="col-md-8">
                                <label for="guardian-name" class="form-label">Parent / Husband name</label>
                                <input id="guardian-name" name="guardian_name" type="text" value="{{ old('guardian_name') }}" class="form-control" placeholder="Auto-filled from Aadhaar S/O or W/O">
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">Address (auto-filled from Aadhaar — read-only)</label>
                                <textarea id="address" name="address" class="form-control" autocomplete="street-address" placeholder="Upload your Aadhaar image or PDF to auto-fill address" readonly required>{{ old('address') }}</textarea>
                                <div class="form-text">Automatically populated from your uploaded Aadhaar card and locked against manual edits.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="taluk" class="form-label">Taluk / Sub-District</label>
                                <input id="taluk" name="taluk" type="text" value="{{ old('taluk') }}" class="form-control" placeholder="Auto-filled from Aadhaar">
                            </div>

                            <div class="col-md-6">
                                <label for="district" class="form-label">District</label>
                                <input id="district" name="district" type="text" value="{{ old('district') }}" class="form-control" placeholder="Auto-filled from Aadhaar">
                            </div>

                            <div class="col-md-6">
                                <label for="state" class="form-label">State</label>
                                <input id="state" name="state" type="text" value="{{ old('state') }}" class="form-control" placeholder="Auto-filled from Aadhaar">
                            </div>

                            <div class="col-md-6">
                                <label for="pincode" class="form-label">Pincode</label>
                                <input id="pincode" name="pincode" type="text" inputmode="numeric" maxlength="6" value="{{ old('pincode') }}" class="form-control" placeholder="Auto-filled from Aadhaar">
                            </div>
                        </div>

                        <div id="form-message" class="alert d-none mt-4 mb-0" role="status" aria-live="polite"></div>
                        <div id="check-breakdown" class="mt-3 d-none"></div>

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mt-4">
                            <span class="small text-muted-custom">Automatic verification — no admin wait needed.</span>
                            <div class="d-flex gap-2">
                                <button type="button" id="check-btn" class="btn btn-outline-secondary px-3 py-2 fw-semibold">Check match</button>
                                <button type="submit" id="submit-btn" class="btn btn-brand px-4 py-2 fw-semibold">Verify &amp; Save</button>
                            </div>
                        </div>
                    </form>
                </section>
            </div>

            <aside class="col-lg-4">
                <section class="info-card p-4" aria-labelledby="privacy-title">
                    <h2 id="privacy-title" class="h6 fw-bold mb-2">Automatic Aadhaar Check</h2>
                    <p class="small text-muted-custom mb-3">Your uploaded Aadhaar PDF/image is automatically checked against the details you enter using QR code and OCR extraction — zero external paid APIs.</p>
                    <div class="border-top pt-3">
                        <p class="small fw-semibold mb-1">Privacy protection</p>
                        <p class="small text-muted-custom mb-0">Only a masked Aadhaar number (<code>XXXX-XXXX-1234</code>) and a one-way hash are stored in the database.</p>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js" defer></script>
    <script type="module">
        import * as pdfjsLib from 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.8.69/build/pdf.min.mjs';
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.8.69/build/pdf.worker.min.mjs';
        window.__pdfjsLib = pdfjsLib;
    </script>
    <script>
        const fileInput = document.getElementById('aadhaar-file');
        const imagePreview = document.getElementById('image-preview');
        const pdfPreview = document.getElementById('pdf-preview');
        const promptEl = document.getElementById('upload-prompt');
        const fileError = document.getElementById('file-error');
        const extractStatus = document.getElementById('extract-status');
        const qrPayloadInput = document.getElementById('qr-payload');
        const extractedTextInput = document.getElementById('extracted-text');
        const aadharNumberInput = document.getElementById('aadhar-number');
        const nameInput = document.getElementById('full-name');
        const dobInput = document.getElementById('date-of-birth');
        const phoneInput = document.getElementById('phone-number');
        const relationTypeInput = document.getElementById('relation-type');
        const guardianNameInput = document.getElementById('guardian-name');
        const addressInput = document.getElementById('address');
        const talukInput = document.getElementById('taluk');
        const districtInput = document.getElementById('district');
        const stateInput = document.getElementById('state');
        const pincodeInput = document.getElementById('pincode');
        const form = document.getElementById('personal-details-form');
        const formMessage = document.getElementById('form-message');
        const checkBreakdown = document.getElementById('check-breakdown');
        const checkBtn = document.getElementById('check-btn');
        const submitBtn = document.getElementById('submit-btn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let previewUrl = null;
        let extractionPromise = null;

        function setBusy(busy) {
            checkBtn.disabled = busy;
            submitBtn.disabled = busy;
        }

        function scanCanvasForQr(canvas) {
            if (typeof window.jsQR !== 'function') return '';
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const code = window.jsQR(imageData.data, imageData.width, imageData.height, { inversionAttempts: 'attemptBoth' });
            return code ? code.data : '';
        }

        async function runOcrOnSource(source) {
            if (!window.Tesseract) return '';
            const res = await window.Tesseract.recognize(source, 'eng');
            return res?.data?.text || '';
        }

        async function extractFromImage(file) {
            extractStatus.textContent = 'Reading QR code and text from image...';
            const img = new Image();
            const url = URL.createObjectURL(file);
            try {
                await new Promise((resolve, reject) => {
                    img.onload = resolve;
                    img.onerror = reject;
                    img.src = url;
                });

                const canvas = document.createElement('canvas');
                canvas.width = img.naturalWidth;
                canvas.height = img.naturalHeight;
                canvas.getContext('2d').drawImage(img, 0, 0);

                const qr = scanCanvasForQr(canvas);
                if (qr) {
                    qrPayloadInput.value = qr;
                }

                const ocrText = await runOcrOnSource(canvas);
                extractedTextInput.value = ocrText;
                extractStatus.textContent = qr
                    ? 'QR code & text extracted from image.'
                    : (ocrText.trim() ? 'Text extracted from image via OCR.' : 'Could not extract text locally; server will inspect.');
            } catch (err) {
                extractStatus.textContent = 'Local image scan skipped; server will inspect.';
            } finally {
                URL.revokeObjectURL(url);
            }
        }

        async function extractFromPdf(file) {
            if (!window.__pdfjsLib) {
                extractStatus.textContent = 'PDF loaded; server will parse PDF text.';
                return;
            }

            extractStatus.textContent = 'Reading e-Aadhaar PDF...';
            const buffer = await file.arrayBuffer();
            let pdfDoc = null;

            try {
                pdfDoc = await window.__pdfjsLib.getDocument({ data: buffer }).promise;
            } catch (err) {
                if (err?.name === 'PasswordException') {
                    const pwd = window.prompt('This PDF is password protected. Enter PDF password (e.g., first 4 letters of name in CAPS + birth year):');
                    if (pwd) {
                        pdfDoc = await window.__pdfjsLib.getDocument({ data: buffer, password: pwd }).promise;
                    }
                }
            }

            if (!pdfDoc) {
                extractStatus.textContent = 'Could not unlock PDF locally; server will inspect.';
                return;
            }

            let fullText = '';
            let qr = '';

            for (let pageNum = 1; pageNum <= Math.min(pdfDoc.numPages, 2); pageNum++) {
                const page = await pdfDoc.getPage(pageNum);
                const textContent = await page.getTextContent();
                let pageLines = '';
                let lastY = null;
                for (const item of textContent.items) {
                    const y = item.transform ? Math.round(item.transform[5]) : null;
                    if (lastY !== null && y !== null && Math.abs(y - lastY) > 3) {
                        pageLines += '\n';
                    } else if (pageLines && !pageLines.endsWith('\n') && !pageLines.endsWith(' ')) {
                        pageLines += ' ';
                    }
                    pageLines += item.str;
                    if (item.hasEOL) {
                        pageLines += '\n';
                    }
                    if (y !== null) lastY = y;
                }
                fullText += (fullText ? '\n' : '') + pageLines;

                if (!qr) {
                    const viewport = page.getViewport({ scale: 2.0 });
                    const canvas = document.createElement('canvas');
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
                    qr = scanCanvasForQr(canvas);

                    if (!fullText.trim()) {
                        fullText = await runOcrOnSource(canvas);
                    }
                }
            }

            qrPayloadInput.value = qr;
            extractedTextInput.value = fullText.trim();
            extractStatus.textContent = qr
                ? 'QR code & text extracted from PDF.'
                : (fullText.trim() ? 'Text extracted from PDF.' : 'PDF loaded; server will inspect.');
        }

        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            fileError.textContent = '';
            extractStatus.textContent = '';
            qrPayloadInput.value = '';
            extractedTextInput.value = '';
            resetAutoFilledFields();
            imagePreview.style.display = 'none';
            imagePreview.removeAttribute('src');
            pdfPreview.textContent = '';
            pdfPreview.classList.add('d-none');
            promptEl.classList.remove('d-none');

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) return;

            const isImage = file.type.startsWith('image/');
            const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
            if ((!isImage && !isPdf) || file.size > 10 * 1024 * 1024) {
                fileInput.value = '';
                fileError.textContent = file.size > 10 * 1024 * 1024
                    ? 'Please choose a file smaller than 10 MB.'
                    : 'Please choose an image or PDF file.';
                return;
            }

            promptEl.classList.add('d-none');
            previewUrl = URL.createObjectURL(file);
            if (isImage) {
                imagePreview.src = previewUrl;
                imagePreview.style.display = 'block';
                extractionPromise = extractFromImage(file).then(() => populateAddressFromServer(file));
            } else {
                pdfPreview.textContent = file.name;
                pdfPreview.classList.remove('d-none');
                extractionPromise = extractFromPdf(file).then(() => populateAddressFromServer(file));
            }
        });

        function applyExtractedField(el, value, alwaysReadonly = false) {
            const cleanVal = (value || '').trim();
            el.value = cleanVal;
            el.readOnly = alwaysReadonly || cleanVal !== '';
        }

        function resetAutoFilledFields() {
            [
                [aadharNumberInput, false],
                [nameInput, false],
                [dobInput, false],
                [phoneInput, false],
                [relationTypeInput, false],
                [guardianNameInput, false],
                [addressInput, true],
                [talukInput, false],
                [districtInput, false],
                [stateInput, false],
                [pincodeInput, false],
            ].forEach(([el, alwaysReadonly]) => applyExtractedField(el, '', alwaysReadonly));
        }

        async function populateAddressFromServer(file) {
            extractStatus.textContent = 'Extracting all details from Aadhaar document...';
            try {
                const payload = new FormData();
                payload.append('aadhaar', file);
                payload.append('qr_payload', qrPayloadInput.value);
                payload.append('extracted_text', extractedTextInput.value);

                const response = await fetch("{{ route('document.extract') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: payload
                });

                const data = await response.json();
                const fields = data.fields || {};
                if (data.found) {
                    applyExtractedField(aadharNumberInput, fields.aadhar_number, false);
                    applyExtractedField(nameInput, fields.name, false);
                    applyExtractedField(dobInput, fields.dob, false);
                    applyExtractedField(phoneInput, fields.phone, false);
                    applyExtractedField(relationTypeInput, fields.relation_type, false);
                    applyExtractedField(guardianNameInput, fields.guardian_name, false);
                    applyExtractedField(addressInput, fields.address || data.address, true);
                    applyExtractedField(talukInput, fields.taluk, false);
                    applyExtractedField(districtInput, fields.district, false);
                    applyExtractedField(stateInput, fields.state, false);
                    applyExtractedField(pincodeInput, fields.pincode, false);

                    extractStatus.textContent = fields.phone
                        ? 'All Aadhaar details extracted and locked as read-only.'
                        : 'Aadhaar details extracted (read-only). Please fill Phone number (and any blank field) if not printed on card.';
                } else {
                    resetAutoFilledFields();
                    extractStatus.textContent = data.message || 'Could not extract details automatically. Please upload a clearer Aadhaar card or e-Aadhaar PDF.';
                }
            } catch (err) {
                extractStatus.textContent = 'Could not extract details automatically. Please re-upload your Aadhaar document.';
            }
        }

        function renderResult(data) {
            formMessage.className = data.verified
                ? 'alert alert-success mt-4 mb-0'
                : 'alert alert-danger mt-4 mb-0';
            formMessage.textContent = data.message || (data.verified ? 'Verified!' : 'Verification failed.');

            if (!data.checks) {
                checkBreakdown.classList.add('d-none');
                checkBreakdown.innerHTML = '';
                return;
            }

            const labels = {
                aadhar_number: 'Aadhaar Number',
                name: 'Full Name',
                dob: 'Date of Birth',
                address: 'Address'
            };

            const items = Object.entries(data.checks).map(([key, check]) => {
                const badge = check.matched
                    ? '<span class="badge text-bg-success">Matched</span>'
                    : '<span class="badge text-bg-danger">Mismatch</span>';
                const extra = typeof check.score === 'number' ? ` (${check.score}%)` : '';
                return `<li class="list-group-item d-flex justify-content-between align-items-center small">
                    <span><strong>${labels[key] || key}:</strong> ${check.reason || ''}${extra}</span>
                    ${badge}
                </li>`;
            }).join('');

            checkBreakdown.innerHTML = `<ul class="list-group">${items}</ul>`;
            checkBreakdown.classList.remove('d-none');
        }

        async function sendToEndpoint(url) {
            if (extractionPromise) {
                setBusy(true);
                await extractionPromise;
                setBusy(false);
            }

            if (!addressInput.value.trim()) {
                formMessage.className = 'alert alert-danger mt-4 mb-0';
                formMessage.textContent = 'Address could not be extracted from your Aadhaar document. Please upload a clearer Aadhaar image or e-Aadhaar PDF.';
                return;
            }

            if (!form.reportValidity()) return;

            setBusy(true);
            formMessage.className = 'alert alert-info mt-4 mb-0';
            formMessage.textContent = 'Checking Aadhaar details against uploaded document...';
            checkBreakdown.classList.add('d-none');

            try {
                const formData = new FormData(form);
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                const data = await response.json();
                renderResult(data);
            } catch (err) {
                formMessage.className = 'alert alert-danger mt-4 mb-0';
                formMessage.textContent = 'Something went wrong while verifying. Please try again.';
            } finally {
                setBusy(false);
            }
        }

        checkBtn.addEventListener('click', () => sendToEndpoint("{{ route('document.check') }}"));
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            sendToEndpoint("{{ route('document.store') }}");
        });

        window.addEventListener('beforeunload', () => {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
        });
    </script>
</body>
</html>