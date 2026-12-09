<?php

namespace App\Services;

class InsuranceCatalogService
{
    /**
     * Exact 5 InsureDot product categories matching insuredot.co.in.
     *
     * @return array<int, array<string, mixed>>
     */
    public function categories(): array
    {
        return [
            ['name' => 'Term Life Insurance', 'icon' => 'bi-umbrella-fill', 'accent' => '#059669'],
            ['name' => 'Investment Plans', 'icon' => 'bi-piggy-bank-fill', 'accent' => '#0284c7'],
            ['name' => 'Health Insurance', 'icon' => 'bi-heart-pulse-fill', 'accent' => '#0f766e'],
            ['name' => 'Car Insurance', 'icon' => 'bi-car-front-fill', 'accent' => '#d97706'],
            ['name' => 'Other Insurance', 'icon' => 'bi-grid-fill', 'accent' => '#7c3aed'],
        ];
    }

    /**
     * All 22 InsureDot schemes across the 5 categories.
     *
     * @return array<int, array<string, mixed>>
     */
    public function allPlans(): array
    {
        return [
            // ================= 1. TERM LIFE INSURANCE (4) =================
            [
                'slug' => 'life-insurance',
                'name' => 'Life Insurance',
                'category' => 'Term Life Insurance',
                'tagline' => 'Comprehensive life protection securing your family’s financial stability.',
                'badge' => 'Core Protection',
                'accent' => '#059669',
                'starting_premium' => 7500,
                'min_cover' => 2500000,
                'max_cover' => 20000000,
                'cover_options' => [2500000, 5000000, 10000000, 20000000],
                'tenure_options' => [10, 20, 30],
                'claim_ratio' => '99.1%',
                'features' => [
                    'High sum assured life cover with affordable premiums',
                    'Accidental death & terminal illness rider support',
                    'Lump sum or monthly income payout to nominee',
                    'Tax benefits under Section 80C & 10(10D)',
                ],
                'specific_fields' => [
                    ['name' => 'tobacco_user', 'label' => 'Tobacco / Smoking status', 'type' => 'select', 'options' => ['Non-Smoker', 'Occasional', 'Regular']],
                    ['name' => 'payout_mode', 'label' => 'Claim payout preference', 'type' => 'select', 'options' => ['100% Lump Sum', '50% Lump Sum + Monthly Income', 'Monthly Income Only']],
                ],
            ],
            [
                'slug' => 'term-insurance-for-nri',
                'name' => 'Term Insurance For NRI',
                'category' => 'Term Life Insurance',
                'tagline' => 'Global life cover tailored for Non-Resident Indians protecting families back home.',
                'badge' => 'NRI Special',
                'accent' => '#059669',
                'starting_premium' => 11200,
                'min_cover' => 5000000,
                'max_cover' => 30000000,
                'cover_options' => [5000000, 10000000, 20000000, 30000000],
                'tenure_options' => [10, 20, 30],
                'claim_ratio' => '99.0%',
                'features' => [
                    'Worldwide coverage across 180+ countries',
                    'Tele-medical underwriting for overseas applicants',
                    'GST exemption benefits on eligible NRE payments',
                    'Dedicated NRI claim desk for Indian nominees',
                ],
                'specific_fields' => [
                    ['name' => 'residence_country', 'label' => 'Country of residence', 'type' => 'text', 'placeholder' => 'UAE / USA / UK / Singapore'],
                    ['name' => 'passport_number', 'label' => 'Passport number', 'type' => 'text', 'placeholder' => 'Enter Indian Passport No.'],
                ],
            ],
            [
                'slug' => '1-crore-term-insurance',
                'name' => '1 Crore Term Insurance',
                'category' => 'Term Life Insurance',
                'tagline' => 'Dedicated ₹1 Crore+ pure term protection starting at pocket-friendly rates.',
                'badge' => 'Best Seller',
                'accent' => '#059669',
                'starting_premium' => 8900,
                'min_cover' => 10000000,
                'max_cover' => 50000000,
                'cover_options' => [10000000, 15000000, 20000000, 50000000],
                'tenure_options' => [15, 25, 35],
                'claim_ratio' => '99.2%',
                'features' => [
                    'Minimum ₹1 Crore assured protection up to age 85',
                    'Optional critical illness & accidental disability cover',
                    'Zero-cost exit option at milestone age',
                    'Fast paperless claim settlement guarantee',
                ],
                'specific_fields' => [
                    ['name' => 'tobacco_user', 'label' => 'Tobacco / Smoking status', 'type' => 'select', 'options' => ['Non-Smoker', 'Occasional', 'Regular']],
                    ['name' => 'critical_illness_rider', 'label' => 'Add Critical Illness Rider?', 'type' => 'select', 'options' => ['Yes (Recommended)', 'No']],
                ],
            ],
            [
                'slug' => 'term-insurance-for-women',
                'name' => 'Term Insurance For Women',
                'category' => 'Term Life Insurance',
                'tagline' => 'Special discounted term rates with female-specific critical illness cover.',
                'badge' => 'Women Special',
                'accent' => '#059669',
                'starting_premium' => 6400,
                'min_cover' => 2500000,
                'max_cover' => 20000000,
                'cover_options' => [2500000, 5000000, 10000000, 20000000],
                'tenure_options' => [10, 20, 30],
                'claim_ratio' => '99.1%',
                'features' => [
                    'Lower exclusive premium rates for women applicants',
                    'Covers breast, cervical & ovarian cancer riders',
                    'Available for salaried, self-employed & homemakers',
                    'Flexible payout to secure children’s milestones',
                ],
                'specific_fields' => [
                    ['name' => 'woman_profile', 'label' => 'Applicant category', 'type' => 'select', 'options' => ['Salaried Professional', 'Self-Employed / Business', 'Homemaker']],
                    ['name' => 'critical_illness_rider', 'label' => 'Women Critical Illness Cover', 'type' => 'select', 'options' => ['Include Rider', 'Standard Cover Only']],
                ],
            ],

            // ================= 2. INVESTMENT PLANS (5) =================
            [
                'slug' => 'child-plans',
                'name' => 'Child Plans',
                'category' => 'Investment Plans',
                'tagline' => 'Build an assured education & marriage corpus for your child’s future.',
                'badge' => 'Goal Planner',
                'accent' => '#0284c7',
                'starting_premium' => 24000,
                'min_cover' => 1000000,
                'max_cover' => 10000000,
                'cover_options' => [1000000, 2500000, 5000000, 10000000],
                'tenure_options' => [10, 15, 20],
                'claim_ratio' => '98.8%',
                'features' => [
                    'Premium waiver benefit ensures goal stays intact',
                    'Milestone payouts at age 18, 21 & higher studies',
                    'Dual benefit of life cover + disciplined savings',
                    'Tax-free maturity proceeds under Section 10(10D)',
                ],
                'specific_fields' => [
                    ['name' => 'child_name', 'label' => 'Child full name', 'type' => 'text', 'placeholder' => 'Enter child name'],
                    ['name' => 'child_age', 'label' => 'Child age (years)', 'type' => 'number', 'placeholder' => '5'],
                ],
            ],
            [
                'slug' => 'guaranteed-return-plans',
                'name' => 'Guaranteed Return Plans',
                'category' => 'Investment Plans',
                'tagline' => '100% guaranteed fixed returns unaffected by stock market volatility.',
                'badge' => 'Fixed Returns',
                'accent' => '#0284c7',
                'starting_premium' => 30000,
                'min_cover' => 500000,
                'max_cover' => 5000000,
                'cover_options' => [500000, 1000000, 2500000, 5000000],
                'tenure_options' => [5, 10, 15],
                'claim_ratio' => '99.0%',
                'features' => [
                    'Guaranteed maturity or regular income locked at day 1',
                    'Life insurance cover throughout policy tenure',
                    'Zero market risk with sovereign-grade stability',
                    'Loan facility available against policy value',
                ],
                'specific_fields' => [
                    ['name' => 'payout_style', 'label' => 'Return preference', 'type' => 'select', 'options' => ['Lump Sum at Maturity', 'Guaranteed Annual Income', 'Deferred Income']],
                    ['name' => 'premium_pay_term', 'label' => 'Premium payment term', 'type' => 'select', 'options' => ['5 Years', '7 Years', '10 Years', 'Regular Pay']],
                ],
            ],
            [
                'slug' => 'money-back-policy',
                'name' => 'Money Back Policy',
                'category' => 'Investment Plans',
                'tagline' => 'Periodic survival payouts every few years plus final maturity bonus.',
                'badge' => 'Periodic Payout',
                'accent' => '#0284c7',
                'starting_premium' => 18000,
                'min_cover' => 500000,
                'max_cover' => 5000000,
                'cover_options' => [500000, 1000000, 2500000, 5000000],
                'tenure_options' => [15, 20, 25],
                'claim_ratio' => '98.6%',
                'features' => [
                    'Guaranteed cash payouts at regular intervals',
                    'Full sum assured paid on death regardless of payouts',
                    'Accrued simple reversionary & terminal bonuses',
                    'Ideal for recurring family cash-flow needs',
                ],
                'specific_fields' => [
                    ['name' => 'payout_interval', 'label' => 'Money-back payout interval', 'type' => 'select', 'options' => ['Every 4 Years', 'Every 5 Years']],
                    ['name' => 'bonus_option', 'label' => 'Bonus preference', 'type' => 'select', 'options' => ['Accumulate till Maturity', 'Offset Future Premium']],
                ],
            ],
            [
                'slug' => 'pension-plan',
                'name' => 'Pension Plan',
                'category' => 'Investment Plans',
                'tagline' => 'Lifelong guaranteed pension after retirement with spouse continuation.',
                'badge' => 'Retirement',
                'accent' => '#0284c7',
                'starting_premium' => 25000,
                'min_cover' => 1000000,
                'max_cover' => 10000000,
                'cover_options' => [1000000, 2500000, 5000000, 10000000],
                'tenure_options' => [10, 15, 20, 25],
                'claim_ratio' => '98.9%',
                'features' => [
                    'Lifelong guaranteed annuity monthly or yearly',
                    'Joint-life option continues 100% pension to spouse',
                    'Return of purchase price to nominee',
                    'Section 80CCC tax deduction on contributions',
                ],
                'specific_fields' => [
                    ['name' => 'retirement_age', 'label' => 'Target retirement age', 'type' => 'select', 'options' => ['55 Years', '58 Years', '60 Years', '65 Years']],
                    ['name' => 'annuity_frequency', 'label' => 'Pension payout frequency', 'type' => 'select', 'options' => ['Monthly', 'Quarterly', 'Annually']],
                ],
            ],
            [
                'slug' => 'sip-systematic-investment-plan',
                'name' => 'SIP (Systematic Investment Plan)',
                'category' => 'Investment Plans',
                'tagline' => 'Market-linked wealth creation paired with ULIP life protection.',
                'badge' => 'Wealth Builder',
                'accent' => '#0284c7',
                'starting_premium' => 24000,
                'min_cover' => 1000000,
                'max_cover' => 10000000,
                'cover_options' => [1000000, 2500000, 5000000, 10000000],
                'tenure_options' => [5, 10, 15, 20],
                'claim_ratio' => '98.5%',
                'features' => [
                    'Choose equity, balanced, or debt fund allocation',
                    'Zero allocation charges & free fund switches',
                    '10x annual premium life cover protection',
                    'Partial withdrawals allowed after 5-year lock-in',
                ],
                'specific_fields' => [
                    ['name' => 'fund_strategy', 'label' => 'Investment risk profile', 'type' => 'select', 'options' => ['High Growth (Equity)', 'Balanced (50/50)', 'Conservative (Debt)']],
                    ['name' => 'sip_frequency', 'label' => 'SIP contribution mode', 'type' => 'select', 'options' => ['Monthly', 'Quarterly', 'Yearly']],
                ],
            ],

            // ================= 3. HEALTH INSURANCE (4) =================
            [
                'slug' => 'book-free-home-visit',
                'name' => 'Book Free Home Visit',
                'category' => 'Health Insurance',
                'tagline' => 'Free doorstep advisor visit & medical check-up to pick the right health policy.',
                'badge' => 'Free Doorstep',
                'accent' => '#0f766e',
                'starting_premium' => 5490,
                'min_cover' => 500000,
                'max_cover' => 5000000,
                'cover_options' => [500000, 1000000, 2000000, 5000000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '98.4%',
                'features' => [
                    'Free certified advisor home consultation',
                    'Complimentary doorstep pre-policy health check-up',
                    'Custom family hospital cashless plan comparison',
                    'Dedicated claim assistance from day one',
                ],
                'specific_fields' => [
                    ['name' => 'preferred_visit_date', 'label' => 'Preferred visit date', 'type' => 'date', 'placeholder' => ''],
                    ['name' => 'preferred_time_slot', 'label' => 'Preferred time slot', 'type' => 'select', 'options' => ['Morning (9 AM - 12 PM)', 'Afternoon (12 PM - 4 PM)', 'Evening (4 PM - 7 PM)']],
                ],
            ],
            [
                'slug' => 'family-health-insurance',
                'name' => 'Family Health Insurance',
                'category' => 'Health Insurance',
                'tagline' => 'Single floater policy covering self, spouse, children & parents.',
                'badge' => 'Most Popular',
                'accent' => '#0f766e',
                'starting_premium' => 6990,
                'min_cover' => 500000,
                'max_cover' => 5000000,
                'cover_options' => [500000, 1000000, 2000000, 5000000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '98.6%',
                'features' => [
                    'Cashless treatment across 10,500+ network hospitals',
                    'Unlimited sum insured restoration benefit',
                    'Zero room-rent capping & annual health check-up',
                    'Section 80D tax deduction up to ₹50,000',
                ],
                'specific_fields' => [
                    ['name' => 'family_members', 'label' => 'Members to cover', 'type' => 'select', 'options' => ['Self + Spouse', 'Family Floater (2A + 1C)', 'Family Floater (2A + 2C)', 'Self + Parents']],
                    ['name' => 'pre_existing_condition', 'label' => 'Pre-existing medical conditions', 'type' => 'select', 'options' => ['None', 'Diabetes / Hypertension', 'Thyroid / Asthma', 'Other']],
                ],
            ],
            [
                'slug' => 'maternity-insurance',
                'name' => 'Maternity Insurance',
                'category' => 'Health Insurance',
                'tagline' => 'Complete coverage for normal/C-section delivery & newborn baby care.',
                'badge' => 'New Parents',
                'accent' => '#0f766e',
                'starting_premium' => 9200,
                'min_cover' => 500000,
                'max_cover' => 3000000,
                'cover_options' => [500000, 1000000, 2000000, 3000000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '98.2%',
                'features' => [
                    'Covers both normal & caesarean delivery expenses',
                    'Newborn baby cover & vaccination from Day 1',
                    'Pre & post-natal doctor consultations covered',
                    'Shortest waiting period options available',
                ],
                'specific_fields' => [
                    ['name' => 'maternity_stage', 'label' => 'Current planning stage', 'type' => 'select', 'options' => ['Planning Family', 'Expecting (1st Trimester)', 'Expecting (2nd/3rd Trimester)']],
                    ['name' => 'spouse_name', 'label' => 'Spouse full name', 'type' => 'text', 'placeholder' => 'Enter spouse name'],
                ],
            ],
            [
                'slug' => 'mediclaim-policy',
                'name' => 'Mediclaim Policy',
                'category' => 'Health Insurance',
                'tagline' => 'Affordable hospitalization & surgical reimbursement + cashless mediclaim.',
                'badge' => 'Value Plan',
                'accent' => '#0f766e',
                'starting_premium' => 4800,
                'min_cover' => 300000,
                'max_cover' => 2500000,
                'cover_options' => [300000, 500000, 1000000, 2500000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '98.1%',
                'features' => [
                    'In-patient hospitalization, ICU & surgeon fees',
                    '500+ day-care procedures & ambulance charges',
                    'Pre-hospitalization (30 days) & post (60 days)',
                    'Up to 50% cumulative No-Claim Bonus',
                ],
                'specific_fields' => [
                    ['name' => 'cover_type', 'label' => 'Policy type', 'type' => 'select', 'options' => ['Individual Mediclaim', 'Senior Citizen Mediclaim', 'Family Mediclaim']],
                    ['name' => 'pre_existing_condition', 'label' => 'Pre-existing conditions', 'type' => 'select', 'options' => ['None', 'Diabetes / BP', 'Heart / Kidney', 'Other']],
                ],
            ],

            // ================= 4. CAR INSURANCE (4) =================
            [
                'slug' => 'car-insurance',
                'name' => 'Car Insurance',
                'category' => 'Car Insurance',
                'tagline' => 'Comprehensive zero-depreciation cover for private cars & SUVs.',
                'badge' => 'Instant Policy',
                'accent' => '#d97706',
                'starting_premium' => 4500,
                'min_cover' => 300000,
                'max_cover' => 3000000,
                'cover_options' => [300000, 600000, 1200000, 3000000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '97.9%',
                'features' => [
                    'Zero depreciation & bumper-to-bumper claim payout',
                    'Cashless repairs at 5,500+ authorized garages',
                    '24x7 roadside assistance, engine & key protect',
                    'Up to 50% No-Claim Bonus transfer',
                ],
                'specific_fields' => [
                    ['name' => 'vehicle_reg_no', 'label' => 'Car registration number', 'type' => 'text', 'placeholder' => 'TN 67 AB 1234'],
                    ['name' => 'vehicle_model', 'label' => 'Car make, model & year', 'type' => 'text', 'placeholder' => 'Hyundai Creta SX 2023'],
                ],
            ],
            [
                'slug' => 'bike-insurance',
                'name' => 'Bike Insurance',
                'category' => 'Car Insurance',
                'tagline' => 'Fast two-wheeler comprehensive & own-damage protection.',
                'badge' => '2-Wheeler',
                'accent' => '#d97706',
                'starting_premium' => 1150,
                'min_cover' => 50000,
                'max_cover' => 500000,
                'cover_options' => [50000, 100000, 200000, 500000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '97.5%',
                'features' => [
                    'Covers accident, theft, fire & natural calamities',
                    '₹15 Lakh mandatory personal accident rider',
                    'Cashless repairs at pan-India service centers',
                    'Zero paperwork instant policy renewal',
                ],
                'specific_fields' => [
                    ['name' => 'vehicle_reg_no', 'label' => 'Bike registration number', 'type' => 'text', 'placeholder' => 'TN 67 XY 4321'],
                    ['name' => 'vehicle_model', 'label' => 'Bike make & model', 'type' => 'text', 'placeholder' => 'Royal Enfield Classic 350 / Activa'],
                ],
            ],
            [
                'slug' => 'third-party-insurance',
                'name' => 'Third Party Insurance',
                'category' => 'Car Insurance',
                'tagline' => 'Mandatory Motor Vehicles Act third-party liability protection.',
                'badge' => 'Mandatory Cover',
                'accent' => '#d97706',
                'starting_premium' => 2094,
                'min_cover' => 750000,
                'max_cover' => 1500000,
                'cover_options' => [750000, 1500000],
                'tenure_options' => [1, 3],
                'claim_ratio' => '98.0%',
                'features' => [
                    '100% compliant with Motor Vehicles Act India',
                    'Unlimited liability cover for third-party injury/death',
                    'Third-party property damage up to ₹7.5 Lakh',
                    'Instant digital policy certificate for traffic checks',
                ],
                'specific_fields' => [
                    ['name' => 'vehicle_type', 'label' => 'Vehicle category', 'type' => 'select', 'options' => ['Private Car (<1000cc)', 'Private Car (1000-1500cc)', 'Private Car (>1500cc)', 'Two-Wheeler', 'Commercial Vehicle']],
                    ['name' => 'vehicle_reg_no', 'label' => 'Vehicle registration number', 'type' => 'text', 'placeholder' => 'TN 67 CD 9012'],
                ],
            ],
            [
                'slug' => 'e-bike-insurance',
                'name' => 'E-Bike Insurance',
                'category' => 'Car Insurance',
                'tagline' => 'Specialized EV protection including battery, motor & charger cover.',
                'badge' => 'EV Protect',
                'accent' => '#d97706',
                'starting_premium' => 1490,
                'min_cover' => 80000,
                'max_cover' => 400000,
                'cover_options' => [80000, 120000, 200000, 400000],
                'tenure_options' => [1, 2, 3],
                'claim_ratio' => '97.7%',
                'features' => [
                    'Covers lithium-ion battery pack & electric motor damage',
                    'Charging cable, wall-box & water-ingression protection',
                    '24x7 EV flatbed towing & roadside support',
                    'Theft & fire protection included',
                ],
                'specific_fields' => [
                    ['name' => 'vehicle_reg_no', 'label' => 'E-Bike registration number', 'type' => 'text', 'placeholder' => 'TN 67 EV 2025'],
                    ['name' => 'vehicle_model', 'label' => 'EV brand & battery kWh', 'type' => 'text', 'placeholder' => 'Ather 450X / Ola S1 Pro (4 kWh)'],
                ],
            ],

            // ================= 5. OTHER INSURANCE (5) =================
            [
                'slug' => 'travel-insurance',
                'name' => 'Travel Insurance',
                'category' => 'Other Insurance',
                'tagline' => 'International & domestic trip cover for medical emergencies & baggage loss.',
                'badge' => 'Visa Ready',
                'accent' => '#7c3aed',
                'starting_premium' => 1490,
                'min_cover' => 500000,
                'max_cover' => 5000000,
                'cover_options' => [500000, 1500000, 3000000, 5000000],
                'tenure_options' => [1],
                'claim_ratio' => '98.0%',
                'features' => [
                    'Emergency medical & dental hospitalization abroad',
                    'Flight delay, trip cancellation & missed connection',
                    'Checked-in baggage & passport loss cover',
                    'Schengen & student visa compliant options',
                ],
                'specific_fields' => [
                    ['name' => 'travel_destination', 'label' => 'Destination country / region', 'type' => 'text', 'placeholder' => 'Singapore / Schengen / USA'],
                    ['name' => 'trip_days', 'label' => 'Trip duration (days)', 'type' => 'number', 'placeholder' => '10'],
                ],
            ],
            [
                'slug' => 'cyber-insurance',
                'name' => 'Cyber Insurance',
                'category' => 'Other Insurance',
                'tagline' => 'Financial protection against UPI/online banking fraud, phishing & identity theft.',
                'badge' => 'Digital Shield',
                'accent' => '#7c3aed',
                'starting_premium' => 1299,
                'min_cover' => 200000,
                'max_cover' => 2500000,
                'cover_options' => [200000, 500000, 1000000, 2500000],
                'tenure_options' => [1, 2],
                'claim_ratio' => '97.4%',
                'features' => [
                    'Covers unauthorized UPI, credit card & net-banking fraud',
                    'Identity theft & legal expense reimbursement',
                    'Cyber bullying, malware & extortion protection',
                    '24x7 IT forensic & cyber helpline support',
                ],
                'specific_fields' => [
                    ['name' => 'protection_scope', 'label' => 'Protection scope', 'type' => 'select', 'options' => ['Individual Digital Shield', 'Family Cyber Cover', 'Business / Freelancer']],
                    ['name' => 'primary_bank', 'label' => 'Primary bank name', 'type' => 'text', 'placeholder' => 'SBI / HDFC / ICICI'],
                ],
            ],
            [
                'slug' => 'fire-insurance',
                'name' => 'Fire Insurance',
                'category' => 'Other Insurance',
                'tagline' => 'Standard fire & special perils protection for shops, warehouses & buildings.',
                'badge' => 'Commercial & Home',
                'accent' => '#7c3aed',
                'starting_premium' => 3200,
                'min_cover' => 1000000,
                'max_cover' => 50000000,
                'cover_options' => [1000000, 2500000, 10000000, 50000000],
                'tenure_options' => [1, 3, 5],
                'claim_ratio' => '97.6%',
                'features' => [
                    'Covers fire, lightning, explosion & short-circuit damage',
                    'Storm, cyclone, flood & earthquake add-on perils',
                    'Covers building, stock, machinery & furniture',
                    'Fast surveyor inspection & claim settlement',
                ],
                'specific_fields' => [
                    ['name' => 'premises_type', 'label' => 'Premises type', 'type' => 'select', 'options' => ['Shop / Retail Store', 'Warehouse / Godown', 'Factory / Office', 'Residential Building']],
                    ['name' => 'premises_sqft', 'label' => 'Area (sq. ft.)', 'type' => 'number', 'placeholder' => '1500'],
                ],
            ],
            [
                'slug' => 'home-insurance',
                'name' => 'Home Insurance',
                'category' => 'Other Insurance',
                'tagline' => 'All-risk protection for your home structure, appliances & valuables.',
                'badge' => 'Griha Raksha',
                'accent' => '#7c3aed',
                'starting_premium' => 3600,
                'min_cover' => 1000000,
                'max_cover' => 10000000,
                'cover_options' => [1000000, 2500000, 5000000, 10000000],
                'tenure_options' => [1, 3, 5],
                'claim_ratio' => '96.9%',
                'features' => [
                    'Structure & household contents cover against fire & flood',
                    'Burglary, theft & domestic appliance breakdown cover',
                    'Alternative rent allowance during home repair',
                    'Public liability cover up to ₹10 Lakh',
                ],
                'specific_fields' => [
                    ['name' => 'property_type', 'label' => 'Property ownership', 'type' => 'select', 'options' => ['Owned Independent House', 'Owned Apartment / Flat', 'Rented Home Contents']],
                    ['name' => 'property_age_years', 'label' => 'Building age (years)', 'type' => 'number', 'placeholder' => '5'],
                ],
            ],
            [
                'slug' => 'pet-insurance',
                'name' => 'Pet Insurance',
                'category' => 'Other Insurance',
                'tagline' => 'Veterinary surgery, hospitalization & third-party liability cover for pets.',
                'badge' => 'Pet Care',
                'accent' => '#7c3aed',
                'starting_premium' => 2400,
                'min_cover' => 50000,
                'max_cover' => 500000,
                'cover_options' => [50000, 100000, 200000, 500000],
                'tenure_options' => [1],
                'claim_ratio' => '97.2%',
                'features' => [
                    'Covers veterinary hospitalization & surgical expenses',
                    'OPD treatment, diagnostic tests & accident cover',
                    'Lost/stolen pet advertisement & reward assistance',
                    'Third-party pet liability protection',
                ],
                'specific_fields' => [
                    ['name' => 'pet_species_breed', 'label' => 'Pet type & breed', 'type' => 'text', 'placeholder' => 'Dog - Labrador / Cat - Persian'],
                    ['name' => 'pet_age_years', 'label' => 'Pet age (years)', 'type' => 'number', 'placeholder' => '2'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPlan(string $slug): ?array
    {
        foreach ($this->allPlans() as $plan) {
            if ($plan['slug'] === $slug) {
                return $plan;
            }
        }

        return null;
    }

    public function cibilTier(int $score): string
    {
        if ($score >= 750) {
            return 'Excellent (Preferred Rate)';
        }
        if ($score >= 700) {
            return 'Good (Standard Rate)';
        }
        if ($score >= 650) {
            return 'Fair (Underwriting Review)';
        }

        return 'Needs Manual Review';
    }

    /**
     * Estimate annual premium based on plan base rate, chosen coverage, and CIBIL score discount.
     */
    public function estimateAnnualPremium(array $plan, int $coverageAmount, int $cibilScore): int
    {
        $ratio = max(1, $coverageAmount / max(1, $plan['min_cover']));
        $base = (int) round($plan['starting_premium'] * pow($ratio, 0.72));

        if ($cibilScore >= 750) {
            return (int) round($base * 0.92);
        }
        if ($cibilScore >= 700) {
            return (int) round($base * 0.96);
        }

        return $base;
    }
}
