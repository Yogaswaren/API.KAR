<?php
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 3600');
header('Content-Type: application/json');
header('Access-Control-Allow-Credentials: true');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// ============================================
// ✅ HELPER FUNCTION: Format Date with Ordinal
// ============================================
function formatDateWithOrdinal($date) {
    if (empty($date)) return null;
    
    $timestamp = strtotime($date);
    if (!$timestamp) return $date;
    
    $day = (int)date('j', $timestamp);
    $month = date('F', $timestamp);
    $year = date('Y', $timestamp);
    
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

// ============================================
// Public API: GET Certificate (No Auth Required)
// ============================================
if (preg_match('#/api/v1/get/certificate#', $path) && $method === 'GET') {
    try {
        $no_document = $_GET['no_document'] ?? '';
        
        if (empty($no_document)) {
            http_response_code(400);
            echo json_encode([
                'success' => false, 
                'message' => 'No document number provided'
            ]);
            exit;
        }

        // Cari biodata
        $stmt = $pdo->prepare("
            SELECT 
                id, no_document, patient_name, sex, date_of_birth,
                nationality, nationality_doc
            FROM biodata 
            WHERE no_document = ?
            LIMIT 1
        ");
        
        $stmt->execute([$no_document]);
        $biodata = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$biodata) {
            http_response_code(404);
            echo json_encode([
                'success' => false, 
                'message' => 'Document not found',
                'no_document' => $no_document
            ]);
            exit;
        }
        
        // Ambil sertifikat
        $stmtCert = $pdo->prepare("
            SELECT 
                vaccine_name, start_date, docter, batch_number,
                expired_date, next_booster, dease_target
            FROM certificates 
            WHERE id_biodata = ?
            ORDER BY start_date DESC
        ");
        
        $stmtCert->execute([$biodata['id']]);
        $certificates = $stmtCert->fetchAll(PDO::FETCH_ASSOC);
        
        // ✅ FORMAT TANGGAL DAN TAMBAHKAN FACILITY
        foreach ($certificates as &$cert) {
            $cert['facility'] = 'Klinik Medika Center';
            $cert['start_date'] = formatDateWithOrdinal($cert['start_date']);
            $cert['expired_date'] = formatDateWithOrdinal($cert['expired_date']);
            $cert['next_booster'] = formatDateWithOrdinal($cert['next_booster']);
        }
        
        // ✅ FORMAT DATE OF BIRTH
        $dateOfBirth = formatDateWithOrdinal($biodata['date_of_birth']);
        
        // ✅ FIXED: URL QR CODE YANG BENAR
        $qrUrl = 'https://sinkarkes.kemkeesgo.my.id/welcome/check_document.php?no_document=' . urlencode($no_document);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'no_document' => $biodata['no_document'],
                'patient_name' => $biodata['patient_name'],
                'sex' => $biodata['sex'],
                'date_of_birth' => $dateOfBirth,
                'nationality' => $biodata['nationality'] ?? 'Indonesia',
                'nationality_doc' => $biodata['nationality_doc'] ?? $biodata['no_document'],
                'url_qr_code' => $qrUrl,
                'certificate' => $certificates
            ]
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Type Document API
if (preg_match('#/api/dashboard/type/document#', $path)) {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    include __DIR__ . '/dashboard/type/document.php';
    exit;
}

// Biodata API - INLINE
if (preg_match('#/api/dashboard/biodata#', $path)) {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    try {
        switch ($method) {
            case 'GET':
                if (isset($_GET['id'])) {
                    $id = intval($_GET['id']);
                    $stmt = $pdo->prepare("SELECT * FROM biodata WHERE id = ?");
                    $stmt->execute([$id]);
                    $row = $stmt->fetch();
                    
                    if ($row) {
                        echo json_encode(['success' => true, 'data' => $row]);
                    } else {
                        http_response_code(404);
                        echo json_encode(['success' => false, 'message' => 'Biodata not found']);
                    }
                } else {
                    $stmt = $pdo->query("SELECT * FROM biodata ORDER BY id DESC");
                    $data = $stmt->fetchAll();
                    echo json_encode(['success' => true, 'data' => $data]);
                }
                break;
                
            case 'POST':
                $no_document = $_POST['no_document'] ?? '';
                $patient_name = $_POST['patient_name'] ?? '';
                $sex = $_POST['sex'] ?? 'MALE';
                if (empty($sex)) $sex = 'MALE';
                $date_of_birth = $_POST['date_of_birth'] ?? null;
                $nationality = $_POST['nationality'] ?? '-';
                if (empty($nationality)) $nationality = '-';
                $nationality_doc = $_POST['nationality_doc'] ?? '';
                $disease = $_POST['disease'] ?? '-';
                if (empty($disease)) $disease = '-';
                $facility = $_POST['facility'] ?? '-';
                if (empty($facility)) $facility = '-';
                $id_type_document = !empty($_POST['id_type_document']) ? intval($_POST['id_type_document']) : null;
                
                if (empty($no_document) || empty($patient_name)) {
                    http_response_code(422);
                    echo json_encode(['success' => false, 'message' => 'No dokumen dan nama pasien wajib diisi']);
                    exit();
                }
                
                $stmt = $pdo->prepare("INSERT INTO biodata (no_document, patient_name, sex, date_of_birth, nationality, nationality_doc, disease, facility, id_type_document) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$no_document, $patient_name, $sex, $date_of_birth, $nationality, $nationality_doc, $disease, $facility, $id_type_document])) {
                    echo json_encode(['success' => true, 'message' => 'Biodata berhasil ditambahkan']);
                } else {
                    throw new Exception('Execute failed');
                }
                break;
                
            case 'PUT':
                parse_str(file_get_contents("php://input"), $_PUT);
                $id = intval($_GET['id'] ?? 0);
                $no_document = $_PUT['no_document'] ?? '';
                $patient_name = $_PUT['patient_name'] ?? '';
                $sex = $_PUT['sex'] ?? 'MALE';
                if (empty($sex)) $sex = 'MALE';
                $date_of_birth = $_PUT['date_of_birth'] ?? null;
                $nationality = $_PUT['nationality'] ?? '-';
                if (empty($nationality)) $nationality = '-';
                $nationality_doc = $_PUT['nationality_doc'] ?? '';
                $disease = $_PUT['disease'] ?? '-';
                if (empty($disease)) $disease = '-';
                $facility = $_PUT['facility'] ?? '-';
                if (empty($facility)) $facility = '-';
                $id_type_document = !empty($_PUT['id_type_document']) ? intval($_PUT['id_type_document']) : null;
                
                if (empty($no_document) || empty($patient_name)) {
                    http_response_code(422);
                    echo json_encode(['success' => false, 'message' => 'No dokumen dan nama pasien wajib diisi']);
                    exit();
                }
                
                $stmt = $pdo->prepare("UPDATE biodata SET no_document = ?, patient_name = ?, sex = ?, date_of_birth = ?, nationality = ?, nationality_doc = ?, disease = ?, facility = ?, id_type_document = ? WHERE id = ?");
                
                if ($stmt->execute([$no_document, $patient_name, $sex, $date_of_birth, $nationality, $nationality_doc, $disease, $facility, $id_type_document, $id])) {
                    echo json_encode(['success' => true, 'message' => 'Biodata berhasil diupdate']);
                } else {
                    throw new Exception('Execute failed');
                }
                break;
                
            case 'DELETE':
                $id = intval($_GET['id'] ?? 0);
                $stmt = $pdo->prepare("DELETE FROM biodata WHERE id = ?");
                
                if ($stmt->execute([$id])) {
                    echo json_encode(['success' => true, 'message' => 'Biodata berhasil dihapus']);
                } else {
                    throw new Exception('Execute failed');
                }
                break;
                
            default:
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Certificate API
if (preg_match('#/api/dashboard/certificate#', $path)) {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    include __DIR__ . '/dashboard/certificate.php';
    exit;
}

// GET /api/dashboard/summary
if (preg_match('#/api/dashboard/summary#', $path) && $method === 'GET') {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    try {
        // Query daily biodata counts
        $stmtBio = $pdo->query("
            SELECT DATE(created_at) as date, COUNT(*) as count 
            FROM biodata 
            GROUP BY DATE(created_at) 
            ORDER BY DATE(created_at) DESC 
            LIMIT 7
        ");
        $bioDaily = $stmtBio->fetchAll(PDO::FETCH_ASSOC);

        // Query daily certificate counts
        $stmtCert = $pdo->query("
            SELECT DATE(created_at) as date, COUNT(*) as count 
            FROM certificates 
            GROUP BY DATE(created_at) 
            ORDER BY DATE(created_at) DESC 
            LIMIT 7
        ");
        $certDaily = $stmtCert->fetchAll(PDO::FETCH_ASSOC);

        // Merge daily summaries
        $summary = [];
        foreach ($bioDaily as $b) {
            $date = $b['date'];
            $summary[$date] = [
                'date' => $date,
                'biodata' => (int)$b['count'],
                'certificates' => 0
            ];
        }
        foreach ($certDaily as $c) {
            $date = $c['date'];
            if (!isset($summary[$date])) {
                $summary[$date] = [
                    'date' => $date,
                    'biodata' => 0,
                    'certificates' => 0
                ];
            }
            $summary[$date]['certificates'] = (int)$c['count'];
        }

        // Sort by date descending
        usort($summary, function($a, $b) {
            return strcmp($b['date'], $a['date']);
        });

        echo json_encode([
            'success' => true,
            'data' => $summary
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// GET /api/me
if (preg_match('#/api/me#', $path) && $method === 'GET') {
    if (is_logged_in()) {
        $user = get_logged_in_user();
        echo json_encode(['success' => true, 'data' => ['user' => $user]]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    }
    exit;
}

// POST /api/logout
if (preg_match('#/api/logout#', $path) && $method === 'POST') {
    $_SESSION = [];
    session_destroy();
    setcookie('sinkarkes_user', '', time() - 3600, "/");
    setcookie('sinkarkes_logged_in', '', time() - 3600, "/");
    echo json_encode(['success' => true, 'message' => 'Logout berhasil']);
    exit;
}

// POST /api (login)
if ($method === 'POST' && !preg_match('#/api/(me|logout|dashboard|v1)#', $path)) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email dan password wajib diisi']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            echo json_encode([
                'success' => true,
                'message' => 'Login berhasil!',
                'name' => $user['name']
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Email atau password salah']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

// Default
http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed', 'path' => $path]);
?>