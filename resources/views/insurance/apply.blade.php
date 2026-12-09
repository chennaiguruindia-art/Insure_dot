@extends('layouts.insuredot')

@section('title', 'Apply for '.$plan['name'].' | Insuredot')

@section('content')
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('insurance.home') }}" class="text-decoration-none small fw-semibold" style="color: var(--brand);">
                <i class="bi bi-arrow-left me-1"></i>Back to All Insurance Plans
            </a>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                <div>
                    <span class="badge rounded-pill text-white mb-2" style="background: {{ $plan['accent'] }};">{{ $plan['category'] }} Insurance</span>
                    <h1 class="h2 fw-bold mb-1">Apply for {{ $plan['name'] }}</h1>
                    <p class="text-muted mb-0">Your KYC details are pre-filled automatically. Enter only the remaining policy &amp; CIBIL details.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('insurance.submit', $plan['slug']) }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Section 1: Pre-filled Verified Profile --}}
                    <div class="card-clean p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-check-fill text-success me-2"></i>Pre-filled Verified Profile (From Aadhaar &amp; PAN)</h2>
                            <span class="badge text-bg-success-subtle text-success border border-success-subtle">Verified</span>
                        </div>

                        <div class="row g-3 small">
                            <div class="col-md-6">
                                <label class="form-label text-muted mb-1">Full Name</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->full_name }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted mb-1">PAN Number</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->pan_number }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted mb-1">Aadhaar (Masked)</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->aadhar_masked }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted mb-1">Date of Birth</label>
                                <input type="text" class="form-control form-control-sm" value="{{ optional($profile->dob)->format('d-m-Y') }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted mb-1">Phone Number</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->phone }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted mb-1">Parent / Husband ({{ $profile->relation_type ?? 'Guardian' }})</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->guardian_name ?? '—' }}" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted mb-1">Address</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->address }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted mb-1">Taluk</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->taluk ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted mb-1">District</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->district ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted mb-1">State</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->state ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted mb-1">Pincode</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $profile->pincode ?? '—' }}" readonly>
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Remaining Policy & CIBIL Fields --}}
                    <div class="card-clean p-4">
                        <h2 class="h6 fw-bold mb-3"><i class="bi bi-pencil-square me-2 text-primary"></i>Remaining Policy &amp; CIBIL Details</h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="coverage_amount" class="form-label fw-semibold small">Select Coverage Amount</label>
                                <select id="coverage_amount" name="coverage_amount" class="form-select @error('coverage_amount') is-invalid @enderror" required>
                                    @foreach($plan['cover_options'] as $opt)
                                        <option value="{{ $opt }}" {{ old('coverage_amount', $plan['min_cover']) == $opt ? 'selected' : '' }}>
                                            ₹{{ number_format($opt) }} ({{ number_format($opt / 100000) }} Lakhs)
                                        </option>
                                    @endforeach
                                </select>
                                @error('coverage_amount') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tenure_years" class="form-label fw-semibold small">Policy Tenure</label>
                                <select id="tenure_years" name="tenure_years" class="form-select @error('tenure_years') is-invalid @enderror" required>
                                    @foreach($plan['tenure_options'] as $yr)
                                        <option value="{{ $yr }}" {{ old('tenure_years', $plan['tenure_options'][0]) == $yr ? 'selected' : '' }}>
                                            {{ $yr }} {{ $yr === 1 ? 'Year' : 'Years' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tenure_years') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="annual_income" class="form-label fw-semibold small">Annual Income (₹)</label>
                                <input id="annual_income" name="annual_income" type="number" min="50000"
                                       class="form-control @error('annual_income') is-invalid @enderror"
                                       value="{{ old('annual_income', $profile->annual_income) }}" placeholder="600000" required>
                                @error('annual_income') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="nominee_name" class="form-label fw-semibold small">Nominee Full Name</label>
                                <input id="nominee_name" name="nominee_name" type="text"
                                       class="form-control @error('nominee_name') is-invalid @enderror"
                                       value="{{ old('nominee_name', $profile->guardian_name) }}" placeholder="Enter nominee name" required>
                                @error('nominee_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="nominee_relation" class="form-label fw-semibold small">Nominee Relation</label>
                                <select id="nominee_relation" name="nominee_relation" class="form-select @error('nominee_relation') is-invalid @enderror" required>
                                    @foreach(['Father', 'Mother', 'Spouse', 'Son', 'Daughter', 'Sibling'] as $rel)
                                        <option value="{{ $rel }}" {{ old('nominee_relation') === $rel ? 'selected' : '' }}>{{ $rel }}</option>
                                    @endforeach
                                </select>
                                @error('nominee_relation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="nominee_phone" class="form-label fw-semibold small">Nominee Mobile Number</label>
                                <input id="nominee_phone" name="nominee_phone" type="tel" inputmode="numeric" maxlength="10"
                                       class="form-control @error('nominee_phone') is-invalid @enderror"
                                       value="{{ old('nominee_phone') }}" placeholder="9876543210" required>
                                @error('nominee_phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="marital_status" class="form-label fw-semibold small">Marital Status</label>
                                <select id="marital_status" name="marital_status" class="form-select @error('marital_status') is-invalid @enderror" required>
                                    @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $ms)
                                        <option value="{{ $ms }}" {{ old('marital_status') === $ms ? 'selected' : '' }}>{{ $ms }}</option>
                                    @endforeach
                                </select>
                                @error('marital_status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="education" class="form-label fw-semibold small">Highest Education</label>
                                <select id="education" name="education" class="form-select @error('education') is-invalid @enderror" required>
                                    @foreach(['Graduate', 'Post-Graduate', 'Diploma', '12th / Higher Secondary', '10th / SSLC', 'Other'] as $edu)
                                        <option value="{{ $edu }}" {{ old('education') === $edu ? 'selected' : '' }}>{{ $edu }}</option>
                                    @endforeach
                                </select>
                                @error('education') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            @foreach($plan['specific_fields'] as $field)
                                <div class="col-md-6">
                                    <label for="extra_{{ $field['name'] }}" class="form-label fw-semibold small">{{ $field['label'] }}</label>
                                    @if($field['type'] === 'select')
                                        <select id="extra_{{ $field['name'] }}" name="extra[{{ $field['name'] }}]" class="form-select" required>
                                            @foreach($field['options'] as $opt)
                                                <option value="{{ $opt }}" {{ old('extra.'.$field['name']) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input id="extra_{{ $field['name'] }}" name="extra[{{ $field['name'] }}]"
                                               type="{{ $field['type'] }}" class="form-control"
                                               value="{{ old('extra.'.$field['name']) }}"
                                               placeholder="{{ $field['placeholder'] ?? '' }}" required>
                                    @endif
                                </div>
                            @endforeach

                            {{-- Section 3: Employment & Income Documents (Last 6 Months Payslips + Offer Letter) --}}
                            <div class="col-12 mt-4 pt-3 border-top">
                                <h3 class="h6 fw-bold mb-3"><i class="bi bi-briefcase-fill me-2 text-primary"></i>Employment &amp; Income Documents</h3>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="employment_type" class="form-label fw-semibold small">Employment Type</label>
                                        <select id="employment_type" name="employment_type" class="form-select @error('employment_type') is-invalid @enderror" required>
                                            @foreach(['Salaried', 'Self-Employed', 'Business Owner', 'Government Employee', 'Student / Homemaker'] as $emp)
                                                <option value="{{ $emp }}" {{ old('employment_type') === $emp ? 'selected' : '' }}>{{ $emp }}</option>
                                            @endforeach
                                        </select>
                                        @error('employment_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="employer_name" class="form-label fw-semibold small">Company / Employer Name</label>
                                        <input id="employer_name" name="employer_name" type="text"
                                               class="form-control @error('employer_name') is-invalid @enderror"
                                               value="{{ old('employer_name') }}" placeholder="e.g. TCS / Infosys / Own Business" required>
                                        @error('employer_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="designation" class="form-label fw-semibold small">Designation / Role</label>
                                        <input id="designation" name="designation" type="text"
                                               class="form-control @error('designation') is-invalid @enderror"
                                               value="{{ old('designation', $profile->occupation) }}" placeholder="e.g. Software Engineer" required>
                                        @error('designation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="monthly_net_salary" class="form-label fw-semibold small">Monthly Net Salary (₹)</label>
                                        <input id="monthly_net_salary" name="monthly_net_salary" type="number" min="5000"
                                               class="form-control @error('monthly_net_salary') is-invalid @enderror"
                                               value="{{ old('monthly_net_salary') }}" placeholder="50000" required>
                                        @error('monthly_net_salary') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="work_experience_years" class="form-label fw-semibold small">Total Work Experience (Years)</label>
                                        <input id="work_experience_years" name="work_experience_years" type="number" min="0" max="60"
                                               class="form-control @error('work_experience_years') is-invalid @enderror"
                                               value="{{ old('work_experience_years') }}" placeholder="3" required>
                                        @error('work_experience_years') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="payslips" class="form-label fw-semibold small">Last 6 Months Payslips <span class="text-danger">*</span></label>
                                        <input id="payslips" name="payslips[]" type="file" multiple accept=".pdf,image/*"
                                               class="form-control @error('payslips') is-invalid @enderror @error('payslips.*') is-invalid @enderror" required>
                                        <div class="form-text">Upload 1 combined PDF or up to 6 monthly files (PDF/Image, max 10 MB each).</div>
                                        <div id="payslips-list" class="small text-success mt-1"></div>
                                        @error('payslips') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        @error('payslips.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="offer_letter" class="form-label fw-semibold small">Offer / Appointment Letter <span class="text-danger">*</span></label>
                                        <input id="offer_letter" name="offer_letter" type="file" accept=".pdf,image/*"
                                               class="form-control @error('offer_letter') is-invalid @enderror" required>
                                        <div class="form-text">Latest company Offer Letter or Appointment Letter (PDF/Image, max 10 MB).</div>
                                        <div id="offer-letter-info" class="small text-success mt-1"></div>
                                        @error('offer_letter') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="bank_statement" class="form-label fw-semibold small">Last 6 Months Bank Statement <span class="text-muted">(Optional)</span></label>
                                        <input id="bank_statement" name="bank_statement" type="file" accept=".pdf,image/*"
                                               class="form-control @error('bank_statement') is-invalid @enderror">
                                        <div class="form-text">Optional salary credit bank statement PDF/Image (max 10 MB).</div>
                                        @error('bank_statement') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- CIBIL Score Check + Input --}}
                            <div class="col-12 mt-3">
                                <div class="p-3 p-md-4 rounded-3 border" style="background: #f0f9ff; border-color: #bae6fd !important;">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                                        <div>
                                            <h3 class="h6 fw-bold mb-1"><i class="bi bi-speedometer2 me-1 text-primary"></i>CIBIL Score Verification</h3>
                                            <p class="small text-muted mb-0">Check your latest CIBIL score using your PAN card (<strong>{{ $profile->pan_number }}</strong>) on Paisabazaar, then enter the score below.</p>
                                        </div>
                                        <a href="{{ $paisabazaarUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm rounded-pill px-3 flex-shrink-0">
                                            Check CIBIL on Paisabazaar <i class="bi bi-box-arrow-up-right ms-1"></i>
                                        </a>
                                    </div>

                                    <div class="row align-items-center g-3">
                                        <div class="col-md-6">
                                            <label for="cibil_score" class="form-label fw-semibold small">Enter Your CIBIL Score (300 – 900)</label>
                                            <input id="cibil_score" name="cibil_score" type="number" min="300" max="900"
                                                   class="form-control @error('cibil_score') is-invalid @enderror"
                                                   value="{{ old('cibil_score') }}" placeholder="e.g. 765" required>
                                            @error('cibil_score') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <div id="cibil-tier-box" class="small fw-semibold text-muted pt-md-4">
                                                Score 750+ unlocks up to 8% preferred premium rate.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mt-4">
                            <input class="form-check-input @error('declaration_accepted') is-invalid @enderror" type="checkbox" id="declaration_accepted" name="declaration_accepted" value="1" {{ old('declaration_accepted') ? 'checked' : '' }} required>
                            <label class="form-check-label small text-muted" for="declaration_accepted">
                                I hereby declare that the uploaded 6 months payslips, offer letter, CIBIL score, and all personal details submitted are true and accurate.
                            </label>
                            @error('declaration_accepted') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-emerald btn-lg rounded-pill px-5">
                                Submit Application <i class="bi bi-check-circle ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <aside class="col-lg-4">
                    <div class="card-clean p-4 sticky-top" style="top: 5rem;">
                        <h2 class="h6 fw-bold mb-3">Plan &amp; Premium Summary</h2>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Plan</span>
                            <strong>{{ $plan['name'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Claim Ratio</span>
                            <strong class="text-success">{{ $plan['claim_ratio'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between small mb-3 pb-3 border-bottom">
                            <span class="text-muted">Applicant</span>
                            <strong>{{ $profile->full_name }}</strong>
                        </div>
                        <div class="bg-light rounded-3 p-3 text-center">
                            <div class="small text-muted">Estimated Annual Premium</div>
                            <div id="est-premium" class="h3 fw-bold mb-0" style="color: var(--brand);">₹{{ number_format($plan['starting_premium']) }}</div>
                            <div class="small text-muted mt-1">Includes CIBIL-based rate adjustment</div>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const coverSelect = document.getElementById('coverage_amount');
    const cibilInput = document.getElementById('cibil_score');
    const tierBox = document.getElementById('cibil-tier-box');
    const estPremium = document.getElementById('est-premium');

    const basePremium = {{ $plan['starting_premium'] }};
    const minCover = {{ $plan['min_cover'] }};

    function updateEstimate() {
        const cover = parseInt(coverSelect.value || minCover, 10);
        const cibil = parseInt(cibilInput.value || 0, 10);
        const ratio = Math.max(1, cover / Math.max(1, minCover));
        let premium = Math.round(basePremium * Math.pow(ratio, 0.72));

        if (cibil >= 300 && cibil <= 900) {
            if (cibil >= 750) {
                premium = Math.round(premium * 0.92);
                tierBox.innerHTML = '<span class="badge text-bg-success me-1">Excellent</span> Preferred rate applied (8% discount)';
            } else if (cibil >= 700) {
                premium = Math.round(premium * 0.96);
                tierBox.innerHTML = '<span class="badge text-bg-primary me-1">Good</span> Standard rate applied (4% discount)';
            } else if (cibil >= 650) {
                tierBox.innerHTML = '<span class="badge text-bg-warning me-1">Fair</span> Eligible with underwriting review';
            } else {
                tierBox.innerHTML = '<span class="badge text-bg-danger me-1">Low</span> Subject to manual underwriting review';
            }
        } else {
            tierBox.textContent = 'Score 750+ unlocks up to 8% preferred premium rate.';
        }

        estPremium.textContent = '₹' + premium.toLocaleString('en-IN');
    }

    coverSelect.addEventListener('change', updateEstimate);
    cibilInput.addEventListener('input', updateEstimate);
    updateEstimate();

    const payslipsInput = document.getElementById('payslips');
    const payslipsList = document.getElementById('payslips-list');
    payslipsInput.addEventListener('change', () => {
        const files = Array.from(payslipsInput.files || []);
        if (files.length > 6) {
            payslipsInput.value = '';
            payslipsList.className = 'small text-danger mt-1';
            payslipsList.textContent = 'Please select at most 6 payslip files.';
            return;
        }
        payslipsList.className = 'small text-success mt-1';
        payslipsList.textContent = files.length
            ? `${files.length} file(s) selected: ${files.map(f => f.name).join(', ')}`
            : '';
    });

    const offerInput = document.getElementById('offer_letter');
    const offerInfo = document.getElementById('offer-letter-info');
    offerInput.addEventListener('change', () => {
        const file = offerInput.files[0];
        offerInfo.textContent = file ? `Selected: ${file.name}` : '';
    });
</script>
@endpush
