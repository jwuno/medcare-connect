
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Intake Sheet - {{ $application->reference_number }}</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 20mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
            font-size: 10px;
            line-height: 1.4;
        }

        body {
            background: #e5e7eb;
        }

        .page {
            width: 170mm;
            max-width: calc(100% - 40px);
            min-height: 0;
            margin: 24px auto;
            padding: 0;
            background: #fff;
        }

        .print-actions {
            display: flex;
            justify-content: center;
            margin: 20px auto;
        }

        .print-button {
            border: 0;
            border-radius: 5px;
            padding: 10px 18px;
            background: #7a1212;
            color: #fff;
            font-size: 13px;
            cursor: pointer;
        }

        .print-button:hover {
            background: #651010;
        }

        .document-header {
            display: grid;
            grid-template-columns: 19mm minmax(0, 1fr) 19mm;
            align-items: center;
            column-gap: 4mm;
            text-align: center;
            margin-bottom: 5mm;
        }

        .logo {
            width: 18mm;
            height: 18mm;
            object-fit: contain;
            justify-self: center;
        }

        .header-text p {
            margin: 1px 0;
        }

        .republic {
            font-size: 10px;
        }

        .province {
            font-size: 11px;
            font-weight: bold;
        }

        .office {
            margin-top: 3px !important;
            font-size: 11px;
            font-weight: bold;
        }

        .office-address {
            font-size: 9px;
        }

        .case-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 4mm 8mm;
            margin: 4mm 0;
        }

        .meta-item {
            display: flex;
            align-items: flex-end;
            gap: 5px;
            min-width: 0;
        }

        .meta-label {
            white-space: nowrap;
            font-weight: bold;
        }

        .line {
            flex: 1;
            min-width: 0;
            min-height: 16px;
            border-bottom: 1px solid #111;
            padding: 0 3px 2px;
            overflow-wrap: anywhere;
        }

        .document-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin: 5mm 0 4mm;
            letter-spacing: 0.4px;
        }

        .section {
            margin-top: 4mm;
            break-inside: avoid;
        }

        .section-heading {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 7px;
            margin-bottom: 3mm;
            border: 1px solid #111;
            background: #f1f1f1;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            column-gap: 4mm;
            row-gap: 3.5mm;
        }

        .field {
            display: flex;
            align-items: flex-end;
            gap: 4px;
            min-width: 0;
        }

        .field-label {
            flex: 0 0 auto;
            white-space: nowrap;
            font-size: 9px;
        }

        .field-value {
            flex: 1 1 auto;
            min-width: 0;
            min-height: 16px;
            padding: 0 2px 2px;
            border-bottom: 1px solid #111;
            overflow-wrap: anywhere;
        }

        .span-12 { grid-column: span 12; }
        .span-9  { grid-column: span 9; }
        .span-8  { grid-column: span 8; }
        .span-7  { grid-column: span 7; }
        .span-6  { grid-column: span 6; }
        .span-5  { grid-column: span 5; }
        .span-4  { grid-column: span 4; }
        .span-3  { grid-column: span 3; }
        .span-2  { grid-column: span 2; }

        .checkbox-list {
            display: flex;
            flex-wrap: wrap;
            gap: 3mm 4mm;
            align-items: center;
            min-width: 0;
        }

        .checkbox-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            font-size: 9px;
        }

        .checkbox-box {
            display: inline-flex;
            width: 10px;
            height: 10px;
            border: 1px solid #111;
            align-items: center;
            justify-content: center;
            flex: 0 0 10px;
            font-size: 9px;
            line-height: 1;
        }

        .checkbox-box.checked::after {
            content: "✓";
            font-weight: bold;
        }

        .checkbox-field {
            display: grid;
            grid-template-columns: 32mm minmax(0, 1fr);
            align-items: start;
            gap: 3mm;
        }

        .checkbox-field > .field-label {
            padding-top: 1px;
            white-space: normal;
        }

        .expenses-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 4mm 3mm;
        }

        .expense-item {
            display: flex;
            align-items: flex-end;
            gap: 3px;
            min-width: 0;
        }

        .expense-label {
            font-size: 9px;
            white-space: nowrap;
        }

        .expense-value {
            flex: 1;
            min-width: 0;
            min-height: 16px;
            border-bottom: 1px solid #111;
            padding: 0 2px 2px;
            overflow-wrap: anywhere;
        }

        .field-full {
            grid-column: 1 / -1;
            display: flex;
            align-items: flex-end;
            gap: 4px;
            min-width: 0;
        }

        .field-full .field-label {
            white-space: nowrap;
        }

        .field-full .field-value {
            flex: 1;
        }

        .table-wrap {
            width: 100%;
            margin-top: 2mm;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 8px;
        }

        th,
        td {
            border: 1px solid #111;
            padding: 5px 3px;
            vertical-align: top;
            overflow-wrap: anywhere;
            word-break: normal;
        }

        th {
            text-align: center;
            font-weight: bold;
            background: #f1f1f1;
        }

        td {
            height: 8mm;
        }

        .attestation {
            margin-top: 4mm;
            line-height: 1.5;
        }

        .signature-area {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12mm;
            margin-top: 9mm;
        }

        .signature-line {
            border-bottom: 1px solid #111;
            min-height: 10mm;
        }

        .signature-label {
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            margin-top: 2mm;
        }

        .recommendation-lines {
            margin-top: 2mm;
        }

        .recommendation-line {
            height: 8mm;
            border-bottom: 1px solid #111;
        }

        @media screen {
            .page {
                padding: 0;
            }
        }

        @media print {
            html,
            body {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                font-size: 10px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .page {
                width: 100%;
                max-width: none;
                min-height: 0;
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .print-actions {
                display: none !important;
            }

            .section-heading,
            th {
                background: #f1f1f1 !important;
            }

            .section,
            .document-header,
            .case-meta,
            .signature-area,
            .table-wrap {
                break-inside: avoid;
            }

            table {
                break-inside: auto;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    @php
        $client = $application->client;
        $classifications = $application->special_classifications ?? [];

        if (!is_array($classifications)) {
            $classifications = [];
        }

        $familyMembers = $application->familyMembers ?? collect();

        $money = function ($value) {
            return $value !== null && $value !== ''
                ? number_format((float) $value, 2)
                : '';
        };

        $display = function ($value) {
            return $value !== null && $value !== ''
                ? $value
                : '';
        };

        $isChecked = function ($value) use ($classifications) {
            return in_array($value, $classifications, true);
        };

        $needs = [
            'Medical Assistance',
            'Social Case Study Report',
            'Certificate of Indigency',
            'Special Case',
            'Others',
        ];

        $conditions = [
            'Senior Citizen',
            'Person with Disability',
            'Solo Parent',
            "4P's Member",
            'PhilHealth Member',
            'VC Cards Holder',
            'SC Gamot Handog Holder',
            'GSIS/SSS Active Member',
            'Indigenous People',
            'Others',
        ];
    @endphp

    <main class="page">
        <header class="document-header">
            <img
                src="{{ asset('images/pswdo-logo.jpg') }}"
                alt="PSWDO Logo"
                class="logo"
            >

            <div class="header-text">
                <p class="republic">Republic of the Philippines</p>
                <p class="province">Province of Zamboanga del Sur</p>
                <p class="office">PROVINCIAL SOCIAL WELFARE &amp; DEVELOPMENT OFFICE</p>
                <p class="office-address">Provincial Government Compound, Pagadian City</p>
                <p class="office-address">Tel. No. 2151-847</p>
            </div>

            <img
                src="{{ asset('images/zds-logo.png') }}"
                alt="Zamboanga del Sur Logo"
                class="logo"
            >
        </header>

        <div class="case-meta">
            <div class="meta-item">
                <span class="meta-label">Case No.:</span>
                <span class="line">{{ $application->reference_number }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Date:</span>
                <span class="line">
                    {{ $application->submitted_at?->format('m/d/Y') ?? now()->format('m/d/Y') }}
                </span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Case Referred:</span>
                <span class="line"></span>
            </div>

        </div>

        <h1 class="document-title">GENERAL INTAKE SHEET</h1>

        <section class="section">
            <div class="section-heading">I. Identifying Information</div>

            <div class="field-grid">
                <div class="field span-8">
                    <span class="field-label">Beneficiary's Name:</span>
                    <span class="field-value">{{ $display($client?->full_name) }}</span>
                </div>

                <div class="field span-4">
                    <span class="field-label">Contact No.:</span>
                    <span class="field-value">{{ $display($client?->contact_number) }}</span>
                </div>

                <div class="checkbox-field span-12">
                    <span class="field-label">Needs/Concerns:</span>

                    <div class="checkbox-list">
                        @foreach ($needs as $need)
                            <span class="checkbox-item">
                                <span class="checkbox-box {{ $need === 'Medical Assistance' ? 'checked' : '' }}"></span>
                                {{ $need }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="field span-12">
                    <span class="field-label">Address:</span>
                    <span class="field-value">{{ $display($client?->address) }}</span>
                </div>

                <div class="field span-3">
                    <span class="field-label">Birthday:</span>
                    <span class="field-value">{{ $client?->birthdate?->format('m/d/Y') }}</span>
                </div>

                <div class="field span-2">
                    <span class="field-label">Age:</span>
                    <span class="field-value">{{ $display($client?->age) }}</span>
                </div>

                <div class="field span-3">
                    <span class="field-label">Sex:</span>
                    <span class="field-value">{{ $display($client?->sex) }}</span>
                </div>

                <div class="field span-4">
                    <span class="field-label">Civil Status:</span>
                    <span class="field-value">{{ $display($client?->civil_status) }}</span>
                </div>

                <div class="field span-6">
                    <span class="field-label">Religion:</span>
                    <span class="field-value">{{ $display($client?->religion) }}</span>
                </div>

                <div class="field span-6">
                    <span class="field-label">Birthplace:</span>
                    <span class="field-value">{{ $display($client?->birthplace) }}</span>
                </div>

                <div class="field span-7">
                    <span class="field-label">Educational Attainment:</span>
                    <span class="field-value">{{ $display($client?->educational_attainment) }}</span>
                </div>

                <div class="field span-5">
                    <span class="field-label">Occupation:</span>
                    <span class="field-value">{{ $display($application->occupation) }}</span>
                </div>

                <div class="field span-4">
                    <span class="field-label">Monthly Income:</span>
                    <span class="field-value">
                        {{ $application->income !== null ? '₱ ' . $money($application->income) : '' }}
                    </span>
                </div>

                <div class="field span-8">
                    <span class="field-label">Purpose of Medical Assistance:</span>
                    <span class="field-value">{{ $display($application->medical_assistance_purpose) }}</span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">II. Housing and Other Conditions</div>

            <div class="field-grid">
                <div class="checkbox-field span-12">
                    <span class="field-label">Type of House:</span>

                    <div class="checkbox-list">
                        @foreach (['Concrete', 'Semi-concrete', 'Wood', 'Light Materials', 'Others'] as $option)
                            <span class="checkbox-item">
                                <span class="checkbox-box {{ $application->house_type === $option ? 'checked' : '' }}"></span>
                                {{ $option }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="checkbox-field span-12">
                    <span class="field-label">House Ownership:</span>

                    <div class="checkbox-list">
                        @foreach (['Owned', 'Rental', 'Sharer', 'Informal Settler', 'Others'] as $option)
                            <span class="checkbox-item">
                                <span class="checkbox-box {{ $application->house_ownership === $option ? 'checked' : '' }}"></span>
                                {{ $option }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="checkbox-field span-12">
                    <span class="field-label">Cooking Method:</span>

                    <div class="checkbox-list">
                        @foreach (['LPG', 'Wood', 'Electric', 'Coal', 'Others'] as $option)
                            <span class="checkbox-item">
                                <span class="checkbox-box {{ $application->cooking_method === $option ? 'checked' : '' }}"></span>
                                {{ $option }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="checkbox-field span-12">
                    <span class="field-label">Comfort Room:</span>

                    <div class="checkbox-list">
                        @foreach (['Owned', 'Shared', 'None', 'Others'] as $option)
                            <span class="checkbox-item">
                                <span class="checkbox-box {{ $application->comfort_room === $option ? 'checked' : '' }}"></span>
                                {{ $option }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">III. Expenses per Month</div>

            <div class="expenses-grid">
                <div class="expense-item">
                    <span class="expense-label">Electricity:</span>
                    <span class="expense-value">{{ $money($application->electricity_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">Water:</span>
                    <span class="expense-value">{{ $money($application->water_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">House Rental:</span>
                    <span class="expense-value">{{ $money($application->house_rental_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">Education:</span>
                    <span class="expense-value">{{ $money($application->education_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">Internet:</span>
                    <span class="expense-value">{{ $money($application->internet_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">Food:</span>
                    <span class="expense-value">{{ $money($application->food_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">Clothing:</span>
                    <span class="expense-value">{{ $money($application->clothing_expense) }}</span>
                </div>

                <div class="expense-item">
                    <span class="expense-label">Others:</span>
                    <span class="expense-value">{{ $money($application->other_expense) }}</span>
                </div>

                <div class="field-full">
                    <span class="field-label">Specify Other Expenses:</span>
                    <span class="field-value">{{ $display($application->other_expense_specify) }}</span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">IV. Beneficiary Classification</div>

            <div class="checkbox-list">
                @foreach ($conditions as $condition)
                    <span class="checkbox-item">
                        <span class="checkbox-box {{ $isChecked($condition) ? 'checked' : '' }}"></span>
                        {{ $condition }}
                    </span>
                @endforeach
            </div>
        </section>

        <section class="section">
            <div class="section-heading">V. Family Composition</div>

            <div class="table-wrap">
                <table>
                    <colgroup>
                        <col style="width: 17%">
                        <col style="width: 5%">
                        <col style="width: 6%">
                        <col style="width: 9%">
                        <col style="width: 12%">
                        <col style="width: 16%">
                        <col style="width: 17%">
                        <col style="width: 18%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Civil Status</th>
                            <th>Relationship</th>
                            <th>Educational Attainment</th>
                            <th>Occupation/Income</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>{{ $display($client?->full_name) }}</td>
                            <td>{{ $display($client?->age) }}</td>
                            <td>{{ $display($client?->sex) }}</td>
                            <td>{{ $display($client?->civil_status) }}</td>
                            <td>Beneficiary</td>
                            <td>{{ $display($client?->educational_attainment) }}</td>
                            <td>{{ $display($application->occupation) }}</td>
                            <td></td>
                        </tr>

                        @foreach ($familyMembers as $member)
                            <tr>
                                <td>{{ $display($member->name) }}</td>
                                <td>{{ $display($member->age) }}</td>
                                <td>{{ $display($member->sex) }}</td>
                                <td>{{ $display($member->civil_status) }}</td>
                                <td>{{ $display($member->relationship_to_client) }}</td>
                                <td>{{ $display($member->educational_attainment) }}</td>
                                <td>{{ $display($member->occupation_income) }}</td>
                                <td>{{ $display($member->remarks) }}</td>
                            </tr>
                        @endforeach

                        @for ($i = $familyMembers->count(); $i < 4; $i++)
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">VI. Attestation</div>

            <p class="attestation">
                I hereby attest that all the information I've given is true and correct.
            </p>

            <div class="signature-area">
                <div>
                    <div class="signature-line"></div>
                    <div class="signature-label">CLIENT'S NAME AND SIGNATURE/THUMBMARK</div>
                </div>

                <div>
                    <div class="signature-line"></div>
                    <div class="signature-label">DATE</div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">VII. Worker Recommendation/s</div>

            <div class="recommendation-lines">
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
                <div class="recommendation-line"></div>
            </div>
        </section>
    </main>

    {{-- Automatically open the browser print preview after the page and images load. --}}
    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () {
                window.print();
            }, 400);
        });
    </script>
</body>
</html>
