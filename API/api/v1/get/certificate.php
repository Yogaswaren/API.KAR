<?php
// ======================================================
// 📰 HEADER CORS & RESPONSE FORMAT
// ======================================================
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight request (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ======================================================
// 📌 DATABASE CONNECTION
// ======================================================
require_once __DIR__ . '/../../config/database.php';

if (!isset($pdo) || !$pdo) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// ======================================================
// 🧾 VALIDASI INPUT
// ======================================================
$no_document = $_GET['no_document'] ?? '';
if (empty($no_document)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Parameter "no_document" is required']);
    exit;
}

// ======================================================
// 🗓️ FORMAT TANGGAL KE "10th October 2025"
// ======================================================
function formatDateWithOrdinal($date) {
    if (empty($date)) return null;
    
    $timestamp = strtotime($date);
    if (!$timestamp) return $date;
    
    $day = (int)date('j', $timestamp); // Tanggal tanpa leading zero
    $month = date('F', $timestamp);    // Nama bulan penuh
    $year = date('Y', $timestamp);     // Tahun 4 digit
    
    // Tentukan suffix (st, nd, rd, th)
    $suffix = 'th';
    if ($day === 1 || $day === 21 || $day === 31) {
        $suffix = 'st';
    } elseif ($day === 2 || $day === 22) {
        $suffix = 'nd';
    } elseif ($day === 3 || $day === 23) {
        $suffix = 'rd';
    }
    
    return "{$day}{$suffix} {$month} {$year}";
}

try {
    // ======================================================
    // 📋 AMBIL DATA BIODATA
    // ======================================================
    $stmt = $pdo->prepare("SELECT * FROM biodata WHERE no_document = ?");
    $stmt->execute([$no_document]);
    $biodata = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$biodata) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Document not found']);
        exit;
    }

    // ======================================================
    // 💉 AMBIL DATA SERTIFIKAT
    // ======================================================
    $stmt = $pdo->prepare("
        SELECT 
            vaccine_name,
            start_date,
            docter,
            batch_number,
            expired_date,
            next_booster,
            dease_target as disease_target,
            facility
        FROM certificates
        WHERE id_biodata = ?
        ORDER BY start_date DESC
    ");
    $stmt->execute([$biodata['id']]);
    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ======================================================
    // ✅ FORMAT SEMUA TANGGAL
    // ======================================================
    foreach ($certificates as &$cert) {
        $cert['start_date']    = formatDateWithOrdinal($cert['start_date']);
        $cert['expired_date']  = formatDateWithOrdinal($cert['expired_date']);
        $cert['next_booster']  = formatDateWithOrdinal($cert['next_booster']);
    }

    // ======================================================
    // 🔗 QR CODE URL (FIXED URL)
    // ======================================================
   // Force no cache
opcache_invalidate(__FILE__, true);
$url_qr_code = 'https://sinkarkes.kemkeesgo.my.id/welcome/check_document.php?no_document=' . urlencode($biodata['no_document']);
    // ======================================================
    // 🧠 RESPONSE JSON
    // ======================================================
    $response = [
        'success' => true,
        'data' => [
            'no_document'      => $biodata['no_document'],
            'patient_name'     => trim($biodata['patient_name']),
            'sex'              => strtoupper($biodata['sex'] ?? '-'),
            'date_of_birth'    => formatDateWithOrdinal($biodata['date_of_birth']), // ✅ FIXED
            'nationality'      => ucfirst(strtolower($biodata['nationality'] ?? '-')),
            'nationality_doc'  => $biodata['nationality_doc'] ?? '-',
            'url_qr_code'      => $url_qr_code,
            'certificate'      => $certificates
        ]
    ];

    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal server error',
        'error'   => $e->getMessage()
    ]);
}