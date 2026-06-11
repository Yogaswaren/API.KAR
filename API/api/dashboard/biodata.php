<?php
// File di-include dari index.php, fungsi dan variabel sudah tersedia

try {
    $conn = get_db_connection();
    
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $id = intval($_GET['id']);
                $stmt = $conn->prepare("SELECT * FROM biodata WHERE id = ?");
                if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($row = $result->fetch_assoc()) {
                    echo json_encode(['success' => true, 'data' => $row]);
                } else {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Biodata not found']);
                }
                $stmt->close();
            } else {
                $result = $conn->query("SELECT * FROM biodata ORDER BY id DESC");
                if (!$result) throw new Exception('Query failed: ' . $conn->error);
                
                $data = [];
                while ($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }
                echo json_encode(['success' => true, 'data' => $data]);
            }
            break;
            
        case 'POST':
            $no_document = $_POST['no_document'] ?? '';
            $patient_name = $_POST['patient_name'] ?? '';
            $sex = $_POST['sex'] ?? '';
            $date_of_birth = $_POST['date_of_birth'] ?? '';
            $nationality = $_POST['nationality'] ?? '';
            $nationality_doc = $_POST['nationality_doc'] ?? '';
            $disease = $_POST['disease'] ?? '';
            $facility = $_POST['facility'] ?? '';
            $id_type_document = !empty($_POST['id_type_document']) ? intval($_POST['id_type_document']) : null;
            
            if (empty($no_document) || empty($patient_name)) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => 'No dokumen dan nama pasien wajib diisi']);
                exit();
            }
            
            $stmt = $conn->prepare("INSERT INTO biodata (no_document, patient_name, sex, date_of_birth, nationality, nationality_doc, disease, facility, id_type_document) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
            $stmt->bind_param("ssssssssi", $no_document, $patient_name, $sex, $date_of_birth, $nationality, $nationality_doc, $disease, $facility, $id_type_document);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Biodata berhasil ditambahkan']);
            } else {
                throw new Exception('Execute failed: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'PUT':
            parse_str(file_get_contents("php://input"), $_PUT);
            $id = intval($_GET['id'] ?? 0);
            $no_document = $_PUT['no_document'] ?? '';
            $patient_name = $_PUT['patient_name'] ?? '';
            $sex = $_PUT['sex'] ?? '';
            $date_of_birth = $_PUT['date_of_birth'] ?? '';
            $nationality = $_PUT['nationality'] ?? '';
            $nationality_doc = $_PUT['nationality_doc'] ?? '';
            $disease = $_PUT['disease'] ?? '';
            $facility = $_PUT['facility'] ?? '';
            $id_type_document = !empty($_PUT['id_type_document']) ? intval($_PUT['id_type_document']) : null;
            
            if (empty($no_document) || empty($patient_name)) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => 'No dokumen dan nama pasien wajib diisi']);
                exit();
            }
            
            $stmt = $conn->prepare("UPDATE biodata SET no_document = ?, patient_name = ?, sex = ?, date_of_birth = ?, nationality = ?, nationality_doc = ?, disease = ?, facility = ?, id_type_document = ? WHERE id = ?");
            if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
            $stmt->bind_param("ssssssssii", $no_document, $patient_name, $sex, $date_of_birth, $nationality, $nationality_doc, $disease, $facility, $id_type_document, $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Biodata berhasil diupdate']);
            } else {
                throw new Exception('Execute failed: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'DELETE':
            $id = intval($_GET['id'] ?? 0);
            $stmt = $conn->prepare("DELETE FROM biodata WHERE id = ?");
            if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Biodata berhasil dihapus']);
            } else {
                throw new Exception('Execute failed: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>