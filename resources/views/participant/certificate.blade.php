<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official TOEFL Certificate - {{ $participant->name }}</title>
    <style>
        @page {
            size: 216mm 135mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fdfcf8;
            color: #1e293b;
            font-size: 7.8pt;
            line-height: 1.2;
            position: relative;
        }

        /* Full-Page Vector Guilloche Security Mesh */
        .guilloche-layer {
            position: fixed;
            top: 4mm;
            left: 4.5mm;
            width: 207mm;
            height: 127mm;
            z-index: -20;
        }

        /* Centered Soft Emblem Watermark */
        .center-watermark {
            position: fixed;
            top: 54mm;
            left: 66mm;
            width: 84mm;
            text-align: center;
            z-index: -15;
            opacity: 0.05;
        }

        .center-watermark img {
            width: 82mm;
            height: auto;
        }

        /* Decorative Double Border Frame */
        .outer-frame {
            position: fixed;
            top: 3.2mm;
            left: 3.8mm;
            right: 3.8mm;
            bottom: 3.2mm;
            border: 2.2pt solid #122952;
            z-index: -5;
        }

        .inner-frame {
            position: fixed;
            top: 4.8mm;
            left: 5.4mm;
            right: 5.4mm;
            bottom: 4.8mm;
            border: 0.9pt solid #b88a2e;
            z-index: -5;
        }

        /* 4 Refined Corner Filigree Ornaments */
        .corner-ornament {
            position: fixed;
            width: 8.5mm;
            height: 8.5mm;
            z-index: 2;
        }

        .corner-tl { top: 5.2mm; left: 5.8mm; }
        .corner-tr { top: 5.2mm; right: 5.8mm; }
        .corner-bl { bottom: 5.2mm; left: 5.8mm; }
        .corner-br { bottom: 5.2mm; right: 5.8mm; }

        /* Main Content Safe Area inside Inner Frame */
        .cert-wrapper {
            padding: 6.2mm 9.5mm 4mm 9.5mm;
            position: relative;
            z-index: 5;
        }

        /* Header Section */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-logo-cell {
            width: 50mm;
            vertical-align: middle;
            text-align: left;
            padding-right: 2mm;
        }

        .header-logo {
            width: 48mm;
            height: auto;
            display: block;
        }

        .header-text-cell {
            vertical-align: middle;
            text-align: center;
            padding-right: 6mm;
        }

        .header-ministry {
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 0.6px;
            color: #334155;
            text-transform: uppercase;
        }

        .header-univ {
            font-family: 'Times New Roman', 'Times', Georgia, serif;
            font-size: 13pt;
            font-weight: bold;
            color: #122952;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0.4mm 0 0.2mm 0;
        }

        .header-unit {
            font-size: 8.8pt;
            font-weight: bold;
            color: #9a6f1d;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .header-address {
            font-size: 6.4pt;
            color: #475569;
            margin-top: 0.4mm;
        }

        /* Double Gold-Navy Header Divider */
        .header-divider-top {
            border-bottom: 1.5pt solid #122952;
            margin-top: 1.4mm;
        }

        .header-divider-bottom {
            border-bottom: 0.7pt solid #b88a2e;
            margin-top: 0.6mm;
            margin-bottom: 1.8mm;
        }

        /* Certificate Title Banner */
        .title-block {
            text-align: center;
            margin-bottom: 1.8mm;
        }

        .cert-title {
            font-family: 'Times New Roman', 'Times', Georgia, serif;
            font-size: 12.8pt;
            font-weight: bold;
            color: #122952;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .cert-subtitle {
            font-size: 6.6pt;
            letter-spacing: 1.5px;
            color: #9a6f1d;
            text-transform: uppercase;
            font-weight: bold;
            margin-top: 0.3mm;
        }

        /* Middle Section: Biodata + Photo */
        .bio-photo-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2.2mm;
        }

        .bio-col {
            width: 77%;
            vertical-align: top;
            padding-right: 4mm;
        }

        .photo-col {
            width: 23%;
            vertical-align: top;
            text-align: right;
        }

        .bio-table {
            width: 100%;
            border-collapse: collapse;
        }

        .bio-table td {
            padding: 0.65mm 0;
            vertical-align: top;
            font-size: 7.9pt;
        }

        .bio-label {
            width: 33mm;
            color: #475569;
            font-weight: bold;
            white-space: nowrap;
        }

        .bio-colon {
            width: 3.5mm;
            color: #9a6f1d;
            font-weight: bold;
            text-align: center;
        }

        .bio-value {
            color: #0f172a;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Photo Box (well-padded away from header & edge) */
        .photo-wrapper {
            display: inline-block;
            text-align: center;
            margin-top: 0.4mm;
        }

        .photo-frame {
            width: 20.5mm;
            height: 27mm;
            padding: 1.5px;
            background: #ffffff;
            border: 1.2pt solid #122952;
            margin: 0 auto;
        }

        .photo-frame-inner {
            width: 100%;
            height: 100%;
            border: 0.6pt solid #b88a2e;
            overflow: hidden;
            background: #f8fafc;
        }

        .photo-frame-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            border: 0.9pt dashed #94a3b8;
            background: #f1f5f9;
            text-align: center;
            padding-top: 9mm;
            font-size: 6.8pt;
            color: #64748b;
            font-weight: bold;
        }

        .serial-pill {
            margin-top: 1.1mm;
            font-size: 6.4pt;
            font-weight: bold;
            color: #122952;
            background-color: #f1f5f9;
            border: 0.6pt solid #cbd5e1;
            padding: 0.5mm 1.6mm;
            display: inline-block;
            letter-spacing: 0.2px;
        }

        /* Bottom Section: QR | Scores & Dates | Signatory + Digital Stamp */
        .bottom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .qr-col {
            width: 23%;
            vertical-align: top;
            padding-right: 2.5mm;
        }

        .qr-card {
            border: 0.8pt solid #cbd5e1;
            background-color: #ffffff;
            padding: 1.8mm 1.5mm;
            text-align: center;
        }

        .qr-card-title {
            font-size: 6pt;
            font-weight: bold;
            letter-spacing: 0.7px;
            color: #122952;
            text-transform: uppercase;
            margin-bottom: 1mm;
        }

        .qr-card img {
            width: 19.5mm;
            height: 19.5mm;
            display: block;
            margin: 0 auto;
        }

        .qr-caption {
            font-size: 5.9pt;
            color: #475569;
            line-height: 1.15;
            margin-top: 1mm;
        }

        .score-col {
            width: 45%;
            vertical-align: top;
            padding: 0 2mm;
        }

        .score-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.7pt;
            border: 0.9pt solid #122952;
            background-color: #ffffff;
        }

        .score-table th {
            background-color: #122952;
            color: #ffffff;
            font-size: 6.7pt;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 1.1mm 2mm;
            text-align: left;
            border-bottom: 1.1pt solid #b88a2e;
        }

        .score-table th.score-head-val {
            text-align: center;
            width: 15mm;
        }

        .score-table td {
            padding: 1.05mm 2mm;
            border-bottom: 0.5pt solid #cbd5e1;
            color: #1e293b;
        }

        .score-table tr.alt-row td {
            background-color: #f8fafc;
        }

        .score-val {
            font-weight: bold;
            text-align: center;
            color: #122952;
            border-left: 0.5pt solid #cbd5e1;
        }

        .score-table tr.total-row td {
            background-color: #eff4fb;
            border-top: 0.9pt solid #122952;
            border-bottom: none;
            font-weight: bold;
            color: #122952;
            font-size: 8.1pt;
            padding: 1.2mm 2mm;
        }

        .score-table tr.total-row td.total-val {
            background-color: #122952;
            color: #f8d277;
            font-size: 9pt;
            text-align: center;
        }

        /* Integrated Test Date & Valid Until Strip under Score Table */
        .date-strip {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.4mm;
            border: 0.7pt solid #cbd5e1;
            background-color: #ffffff;
        }

        .date-strip td {
            width: 50%;
            text-align: center;
            padding: 0.85mm 1.5mm;
            border-right: 0.6pt solid #cbd5e1;
        }

        .date-strip td:last-child {
            border-right: none;
        }

        .date-strip-label {
            font-size: 5.9pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: bold;
        }

        .date-strip-val {
            font-size: 7.5pt;
            font-weight: bold;
            color: #122952;
            margin-top: 0.2mm;
        }

        /* Signatory & Official Digital Stamp Column */
        .sign-col {
            width: 32%;
            vertical-align: top;
            text-align: center;
            padding-left: 2mm;
        }

        .sign-location {
            font-size: 7.2pt;
            color: #334155;
            margin-bottom: 0.3mm;
        }

        .sign-title {
            font-size: 7.5pt;
            font-weight: bold;
            color: #122952;
            margin-bottom: 0;
        }

        .sign-stage {
            position: relative;
            height: 16.5mm;
            width: 100%;
        }

        .sign-image {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 0.6mm;
            width: 26mm;
            max-height: 15mm;
            height: auto;
            z-index: 8;
        }

        .sign-name {
            font-family: 'Times New Roman', 'Times', Georgia, serif;
            font-size: 8.3pt;
            font-weight: bold;
            color: #122952;
            text-decoration: underline;
            line-height: 1.15;
            word-wrap: break-word;
        }

        .sign-nip {
            font-size: 7.2pt;
            color: #475569;
            margin-top: 0.3mm;
        }

        /* Compact Footer Legal Note & Anti-Forgery Warning (Bilingual ID & EN) */
        .footer-bar {
            position: fixed;
            left: 15.5mm;
            right: 15.5mm;
            bottom: 5.5mm;
            border-top: 0.6pt solid #d4b97c;
            padding-top: 0.8mm;
            text-align: center;
        }

        .footer-usage {
            font-size: 6.1pt;
            color: #475569;
            font-style: italic;
            line-height: 1.15;
            margin-bottom: 0.5mm;
        }

        .footer-legal {
            font-size: 5.4pt;
            color: #7f1d1d;
            line-height: 1.15;
        }

        .footer-legal-en {
            font-size: 5.2pt;
            color: #64748b;
            font-style: italic;
            line-height: 1.15;
            margin-top: 0.2mm;
        }
    </style>
</head>

<body>
    @php
        // 1. Pre-encode UHO Logo ONCE for header + center watermark
        $logoFilePath = public_path('logo-uho-diktisaintek-text-biru.png');
        $logoDataUri = file_exists($logoFilePath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoFilePath))
            : null;

        // 2. Crisp Vector Guilloche Security Mesh SVG (DomPDF-native <path> waves)
        $gPaths = '';
        for ($y = 14; $y <= 360; $y += 22) {
            $gPaths .= '<path d="M0 ' . $y . ' Q75 ' . ($y - 12) . ' 150 ' . $y . ' T300 ' . $y . ' T450 ' . $y . ' T600 ' . $y . '" fill="none" stroke="#122952" stroke-width="0.6" stroke-opacity="0.045"/>';
            $gPaths .= '<path d="M0 ' . ($y + 11) . ' Q75 ' . ($y + 23) . ' 150 ' . ($y + 11) . ' T300 ' . ($y + 11) . ' T450 ' . ($y + 11) . ' T600 ' . ($y + 11) . '" fill="none" stroke="#b88a2e" stroke-width="0.6" stroke-opacity="0.06"/>';
        }
        $guillocheSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="370" viewBox="0 0 600 370">' . $gPaths . '</svg>';
        $guillocheUri = 'data:image/svg+xml;base64,' . base64_encode($guillocheSvg);

        // 3. Corner Filigree SVG Ornament (4 orientations)
        $makeCornerSvg = function (string $transform = ''): string {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36">'
                . '<g' . ($transform ? ' transform="' . $transform . '"' : '') . '>'
                . '<path d="M1 1 L32 1 L32 3.8 L3.8 3.8 L3.8 32 L1 32 Z" fill="#122952"/>'
                . '<path d="M6 6 L23 6 L23 7.8 L7.8 7.8 L7.8 23 L6 23 Z" fill="#b88a2e"/>'
                . '<rect x="10.5" y="10.5" width="3.8" height="3.8" fill="#b88a2e"/>'
                . '</g></svg>';
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        };
        $cornerTL = $makeCornerSvg();
        $cornerTR = $makeCornerSvg('translate(36,0) scale(-1,1)');
        $cornerBL = $makeCornerSvg('translate(0,36) scale(1,-1)');
        $cornerBR = $makeCornerSvg('translate(36,36) scale(-1,-1)');

        // 4. Resolve Participant Photo & Exact MIME Type
        $photoFullPath = null;
        $photoMime = 'image/jpeg';
        if ($participant->photo_path) {
            if (file_exists(storage_path('app/private/' . $participant->photo_path))) {
                $photoFullPath = storage_path('app/private/' . $participant->photo_path);
            } elseif (file_exists(storage_path('app/public/' . $participant->photo_path))) {
                $photoFullPath = storage_path('app/public/' . $participant->photo_path);
            }
        }
        if ($photoFullPath) {
            $photoInfo = @getimagesize($photoFullPath);
            if (!empty($photoInfo['mime'])) {
                $photoMime = $photoInfo['mime'];
            } elseif (strtolower(pathinfo($photoFullPath, PATHINFO_EXTENSION)) === 'png') {
                $photoMime = 'image/png';
            }
        }

        // 6. Resolve Certificate Signer & Signature Image (Null-Safe)
        $testDate = optional($participant->schedule)->date;
        $signer = \App\Models\CertificateSigner::getSignerForDate($testDate);
        $signerTitle = $signer ? $signer->title : \App\Models\Setting::get('certificate_signer_title', 'Head of UPA Bahasa UHO,');
        $scheduleSigName = optional($participant->schedule)->signature_name;
        $scheduleSigNip = optional($participant->schedule)->signature_nip;
        $signerName = !empty($scheduleSigName)
            ? $scheduleSigName
            : ($signer ? $signer->name : \App\Models\Setting::get('certificate_signer_name', 'Ir. Uniadi Mangidi, S.T., M.T., M.Eng.Sc'));
        $signerNip = !empty($scheduleSigNip)
            ? $scheduleSigNip
            : ($signer ? $signer->nip : \App\Models\Setting::get('certificate_signer_nip', '19750614 200212 1 002'));
        $signatureFilePath = $signer ? $signer->getSignaturePath() : \App\Models\Setting::getSignaturePath();
        $signatureMime = 'image/png';
        if ($signatureFilePath && file_exists($signatureFilePath)) {
            $sigExt = strtolower(pathinfo($signatureFilePath, PATHINFO_EXTENSION));
            if (in_array($sigExt, ['jpg', 'jpeg'])) {
                $signatureMime = 'image/jpeg';
            }
        }

        // 7. Full-English Academic Labels for Consistent Certificate Wording
        $levelMapEn = [
            'diploma' => ['display' => 'DIPLOMA III (D3)', 'full' => 'Diploma III (D3)', 'exam' => 'final project'],
            'undergraduate' => ['display' => 'BACHELOR (S1)', 'full' => 'Bachelor (S1)', 'exam' => 'undergraduate thesis'],
            'master' => ['display' => 'MASTER (S2)', 'full' => 'Master (S2)', 'exam' => "master's thesis"],
            'doctorate' => ['display' => 'DOCTORAL (S3)', 'full' => 'Doctoral (S3)', 'exam' => 'dissertation'],
            'general' => ['display' => 'GENERAL PARTICIPANT', 'full' => 'General Participant', 'exam' => ''],
        ];
        $lvlInfo = $levelMapEn[$participant->academic_level] ?? [
            'display' => strtoupper((string) $participant->academic_level_display),
            'full' => (string) $participant->academic_level_full,
            'exam' => 'final',
        ];

        $certTitle = $participant->isGeneral()
            ? 'CERTIFICATE OF TOEFL EQUIVALENT SCORE'
            : (in_array($participant->academic_level, ['master', 'doctorate'])
                ? 'CERTIFICATE OF TOEFL-EQUIVALENT SCORE'
                : 'CERTIFICATE OF TOEFL-LIKE SCORE');

        $qrcode = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(110)->margin(0)->generate($verificationUrl));
    @endphp

    <!-- Vector Guilloche Security Mesh Background -->
    <img src="{{ $guillocheUri }}" class="guilloche-layer" alt="">

    <!-- Centered Soft Watermark Emblem -->
    @if($logoDataUri)
        <div class="center-watermark">
            <img src="{{ $logoDataUri }}" alt="Watermark">
        </div>
    @endif

    <!-- Decorative Double Border Frame & 4 Corner Ornaments -->
    <div class="outer-frame"></div>
    <div class="inner-frame"></div>
    <img src="{{ $cornerTL }}" class="corner-ornament corner-tl" alt="">
    <img src="{{ $cornerTR }}" class="corner-ornament corner-tr" alt="">
    <img src="{{ $cornerBL }}" class="corner-ornament corner-bl" alt="">
    <img src="{{ $cornerBR }}" class="corner-ornament corner-br" alt="">

    <div class="cert-wrapper">
        <!-- Official University Header -->
        <table class="header-table">
            <tr>
                <td class="header-logo-cell">
                    @if($logoDataUri)
                        <img src="{{ $logoDataUri }}" alt="Halu Oleo University Logo" class="header-logo">
                    @endif
                </td>
                <td class="header-text-cell">
                    <div class="header-ministry">Ministry of Higher Education, Science, and Technology</div>
                    <div class="header-univ">Halu Oleo University</div>
                    <div class="header-unit">UPA Bahasa (Language Center)</div>
                    <div class="header-address">
                        Kampus Hijau Bumi Tridharma, Kendari 93232 &bull; Phone/Fax: (0401) 3195241 &bull; Email: upabahasa@uho.ac.id
                    </div>
                </td>
            </tr>
        </table>
        <div class="header-divider-top"></div>
        <div class="header-divider-bottom"></div>

        <!-- Certificate Title -->
        <div class="title-block">
            <div class="cert-title">{{ $certTitle }}</div>
            <div class="cert-subtitle">Official Score Report &bull; This is to Certify That</div>
        </div>

        <!-- Biodata (Aligned with Colons) + Framed Photo & Serial Number -->
        <table class="bio-photo-table">
            <tr>
                <td class="bio-col">
                    <table class="bio-table">
                        <tr>
                            <td class="bio-label">Name</td>
                            <td class="bio-colon">:</td>
                            <td class="bio-value">{{ $participant->name }}</td>
                        </tr>
                        <tr>
                            <td class="bio-label">Place, Date of Birth</td>
                            <td class="bio-colon">:</td>
                            <td class="bio-value">
                                {{ $participant->birth_place ? $participant->birth_place . ', ' : '' }}<span style="text-transform: none;">{{ $participant->birth_date ? $participant->birth_date->format('F jS, Y') : '-' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="bio-label">{{ $participant->isGeneral() ? 'Category' : 'Faculty' }}</td>
                            <td class="bio-colon">:</td>
                            <td class="bio-value">
                                {{ $participant->isGeneral() ? 'GENERAL PARTICIPANT' : (is_object($participant->faculty) ? $participant->faculty->name : ($participant->faculty ?? '-')) }}
                            </td>
                        </tr>
                        <tr>
                            <td class="bio-label">{{ $participant->isGeneral() ? 'Institution / Affiliation' : 'Study Program' }}</td>
                            <td class="bio-colon">:</td>
                            <td class="bio-value">
                                @if($participant->isGeneral())
                                    {{ $participant->institution ?? $participant->major ?? 'GENERAL' }}
                                @else
                                    {{ $lvlInfo['display'] }} &mdash; {{ is_object($participant->studyProgram) ? $participant->studyProgram->name : ($participant->major ?? '-') }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bio-label">{{ $participant->isGeneral() ? "Participant's ID / NIK" : "NIM / Student ID" }}</td>
                            <td class="bio-colon">:</td>
                            <td class="bio-value">{{ $participant->nim }}</td>
                        </tr>
                        <tr>
                            <td class="bio-label">Gender</td>
                            <td class="bio-colon">:</td>
                            <td class="bio-value">{{ in_array(strtolower((string) $participant->gender), ['male', 'l']) ? 'MALE' : 'FEMALE' }}</td>
                        </tr>
                    </table>
                </td>
                <td class="photo-col">
                    <div class="photo-wrapper">
                        <div class="photo-frame">
                            <div class="photo-frame-inner">
                                @if($photoFullPath)
                                    <img src="data:{{ $photoMime }};base64,{{ base64_encode(file_get_contents($photoFullPath)) }}" alt="Participant Photo">
                                @else
                                    <div class="photo-placeholder">PHOTO<br>3 &times; 4</div>
                                @endif
                            </div>
                        </div>
                        <div class="serial-pill">No: {{ $participant->id }}/{{ $participant->nim }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Balanced 3-Column Footer Body: QR Verification | Score Report & Validity | Signatory + Official Stamp -->
        <table class="bottom-table">
            <tr>
                <td class="qr-col">
                    <div class="qr-card">
                        <div class="qr-card-title">Digital Verification</div>
                        <img src="data:image/svg+xml;base64,{{ $qrcode }}" alt="Verification QR Code">
                        <div class="qr-caption">
                            Scan QR code to verify<br>certificate authenticity
                        </div>
                    </div>
                </td>

                <td class="score-col">
                    <table class="score-table">
                        <thead>
                            <tr>
                                <th>Test Section</th>
                                <th class="score-head-val">Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Listening Comprehension</td>
                                <td class="score-val">{{ $participant->listening_score_pbt ?? '-' }}</td>
                            </tr>
                            <tr class="alt-row">
                                <td>Structure and Written Expression</td>
                                <td class="score-val">{{ $participant->structure_score_pbt ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Reading Comprehension</td>
                                <td class="score-val">{{ $participant->reading_score_pbt ?? '-' }}</td>
                            </tr>
                            <tr class="total-row">
                                <td>TOTAL SCORE</td>
                                <td class="total-val">{{ $participant->test_score ? (int) round($participant->test_score) : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="date-strip">
                        <tr>
                            <td>
                                <div class="date-strip-label">Test Date</div>
                                <div class="date-strip-val">{{ $testDate ? $testDate->format('F jS, Y') : '-' }}</div>
                            </td>
                            <td>
                                <div class="date-strip-label">Valid Until</div>
                                <div class="date-strip-val">{{ $testDate ? $testDate->copy()->addYears(2)->format('F jS, Y') : '-' }}</div>
                            </td>
                        </tr>
                    </table>
                </td>

                <td class="sign-col">
                    <div class="sign-location">Kendari, {{ $testDate ? $testDate->format('F jS, Y') : now()->format('F jS, Y') }}</div>
                    <div class="sign-title">{{ $signerTitle }}</div>

                    <div class="sign-stage">
                        @if($signatureFilePath && file_exists($signatureFilePath))
                            <img src="data:{{ $signatureMime }};base64,{{ base64_encode(file_get_contents($signatureFilePath)) }}"
                                class="sign-image" alt="Authorized Signature">
                        @endif
                    </div>

                    <div class="sign-name">{{ $signerName }}</div>
                    <div class="sign-nip">NIP. {{ $signerNip }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Compact Official Footnote & Bilingual Legal Anti-Forgery Warning -->
    <div class="footer-bar">
        <div class="footer-usage">
            @if($participant->isGeneral())
                * Officially issued by UPA Bahasa (Language Center), Halu Oleo University, as a valid score report for general test participants.
            @else
                * Valid exclusively as an official requirement for the {{ $lvlInfo['exam'] }} examination for {{ $lvlInfo['full'] }} students at Halu Oleo University.
            @endif
        </div>
        <div class="footer-legal">
            <strong>PERINGATAN:</strong> Dokumen elektronik ini dilindungi hukum. Pemalsuan atau manipulasi isi sertifikat diancam pidana penjara maksimal 12 tahun berdasarkan Pasal 35 jo. Pasal 51 ayat (1) UU ITE dan UU No. 1 Tahun 2023 (KUHP Nasional).
        </div>
        <div class="footer-legal-en">
            <strong>WARNING:</strong> This electronic document is legally protected. Forgery or manipulation of this certificate is punishable by up to 12 years imprisonment under Article 35 in conjunction with Article 51(1) of the ITE Law and Law No. 1 of 2023 (National Criminal Code).
        </div>
    </div>
</body>

</html>
