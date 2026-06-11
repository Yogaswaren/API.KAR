<?php
// File sudah di-include dari api/index.php, jadi langsung pakai $pdo

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // Get single certificate
            if (isset($_GET['id'])) {
                $id = intval($_GET['id']);
                $stmt = $pdo->prepare("
                    SELECT c.*, 
                           b.id as biodata_id,
                           b.no_document, 
                           b.patient_name,
                           b.sex,
                           b.date_of_birth,
                           b.nationality
                    FROM certificates c
                    LEFT JOIN biodata b ON c.id_biodata = b.id
                    WHERE c.id = ?
                ");
                $stmt->execute([$id]);
                $data = $stmt->fetch();
                
                if ($data) {
                    // Format biodata nested
                    $result = [
                        'id' => $data['id'],
                        'id_biodata' => $data['id_biodata'],
                        'vaccine_name' => $data['vaccine_name'],
                        'start_date' => $data['start_date'],
                        'docter' => $data['docter'],
                        'batch_number' => $data['batch_number'],
                        'expired_date' => $data['expired_date'],
                        'next_booster' => $data['next_booster'],
                        'dease_target' => $data['dease_target'],
                        'created_at' => $data['created_at'],
                        'updated_at' => $data['updated_at'],
                        'biodata' => [
                            'id' => $data['biodata_id'],
                            'no_document' => $data['no_document'],
                            'patient_name' => $data['patient_name'],
                            'sex' => $data['sex'],
                            'date_of_birth' => $data['date_of_birth'],
                            'nationality' => $data['nationality']
                        ]
                    ];
                    
                    echo json_encode(['success' => true, 'data' => $result]);
                } else {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Certificate not found']);
                }
            }
            // Get all certificates (with pagination support)
            else {
                $search = $_GET['search'] ?? '';
                $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                $perPage = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
                $offset = ($page - 1) * $perPage;
                
                $whereClause = '';
                $params = [];
                
                if (!empty($search)) {
                    $whereClause = " WHERE b.patient_name LIKE ? OR c.vaccine_name LIKE ? OR c.docter LIKE ?";
                    $searchTerm = "%$search%";
                    $params = [$searchTerm, $searchTerm, $searchTerm];
                }
                
                // Get total count
                $countStmt = $pdo->prepare("
                    SELECT COUNT(*) as total 
                    FROM certificates c
                    LEFT JOIN biodata b ON c.id_biodata = b.id
                    $whereClause
                ");
                $countStmt->execute($params);
                $total = $countStmt->fetch()['total'];
                
                // Get data
                $sql = "
                    SELECT c.*, 
                           b.id as biodata_id,
                           b.no_document, 
                           b.patient_name,
                           b.sex,
                           b.date_of_birth
                    FROM certificates c
                    LEFT JOIN biodata b ON c.id_biodata = b.id
                    $whereClause
                    ORDER BY c.id DESC
                    LIMIT $perPage OFFSET $offset
                ";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $certificates = $stmt->fetchAll();
                
                // Format data
                $results = [];
                foreach ($certificates as $cert) {
                    $results[] = [
                        'id' => $cert['id'],
                        'id_biodata' => $cert['id_biodata'],
                        'vaccine_name' => $cert['vaccine_name'],
                        'start_date' => $cert['start_date'],
                        'docter' => $cert['docter'],
                        'batch_number' => $cert['batch_number'],
                        'expired_date' => $cert['expired_date'],
                        'next_booster' => $cert['next_booster'],
                        'dease_target' => $cert['dease_target'],
                        'biodata' => [
                            'id' => $cert['biodata_id'],
                            'no_document' => $cert['no_document'],
                            'patient_name' => $cert['patient_name'],
                            'sex' => $cert['sex'],
                            'date_of_birth' => $cert['date_of_birth']
                        ]
                    ];
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'data' => $results,
                        'total' => $total,
                        'page' => $page,
                        'per_page' => $perPage
                    ]
                ]);
            }
            break;
            
        case 'POST':
            $id_biodata = !empty($_POST['id_biodata']) ? intval($_POST['id_biodata']) : null;
            $vaccine_name = $_POST['vaccine_name'] ?? null;
            $start_date = $_POST['start_date'] ?? null;
            $docter = $_POST['docter'] ?? null;
            $batch_number = $_POST['batch_number'] ?? null;
            $expired_date = $_POST['expired_date'] ?? null;
            $next_booster = $_POST['next_booster'] ?? null;
            $dease_target = $_POST['dease_target'] ?? null;
            
            if (empty($id_biodata) || empty($start_date)) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => 'Pasien dan tanggal mulai wajib diisi']);
                exit();
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO certificates (id_biodata, vaccine_name, start_date, docter, batch_number, expired_date, next_booster, dease_target) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            if ($stmt->execute([$id_biodata, $vaccine_name, $start_date, $docter, $batch_number, $expired_date, $next_booster, $dease_target])) {
                echo json_encode(['success' => true, 'message' => 'Sertifikat berhasil ditambahkan']);
            } else {
                throw new Exception('Execute failed');
            }
            break;
            
        case 'PUT':
            parse_str(file_get_contents("php://input"), $_PUT);
            
            // Ambil ID dari URL path
            $pathParts = explode('/', trim($path, '/'));
            $id = intval(end($pathParts));
            
            $id_biodata = !empty($_PUT['id_biodata']) ? intval($_PUT['id_biodata']) : null;
            $vaccine_name = $_PUT['vaccine_name'] ?? null;
            $start_date = $_PUT['start_date'] ?? null;
            $docter = $_PUT['docter'] ?? null;
            $batch_number = $_PUT['batch_number'] ?? null;
            $expired_date = $_PUT['expired_date'] ?? null;
            $next_booster = $_PUT['next_booster'] ?? null;
            $dease_target = $_PUT['dease_target'] ?? null;
            
            if (empty($id_biodata) || empty($start_date)) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => 'Pasien dan tanggal mulai wajib diisi']);
                exit();
            }
            
            $stmt = $pdo->prepare("
                UPDATE certificates 
                SET id_biodata = ?, vaccine_name = ?, start_date = ?, docter = ?, 
                    batch_number = ?, expired_date = ?, next_booster = ?, dease_target = ? 
                WHERE id = ?
            ");
            
            if ($stmt->execute([$id_biodata, $vaccine_name, $start_date, $docter, $batch_number, $expired_date, $next_booster, $dease_target, $id])) {
                echo json_encode(['success' => true, 'message' => 'Sertifikat berhasil diupdate']);
            } else {
                throw new Exception('Execute failed');
            }
            break;
            
        case 'DELETE':
            // Ambil ID dari URL path
            $pathParts = explode('/', trim($path, '/'));
            $id = intval(end($pathParts));
            
            $stmt = $pdo->prepare("DELETE FROM certificates WHERE id = ?");
            
            if ($stmt->execute([$id])) {
                echo json_encode(['success' => true, 'message' => 'Sertifikat berhasil dihapus']);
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