<?php
// File ini di-include dari api/index.php
// $pdo, $method, $path sudah tersedia dari parent
// Session & auth sudah di-check oleh parent

// Parse ID dari query string
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

try {
    // GET - List semua atau detail
    if ($method === 'GET') {
        if ($id) {
            // GET detail
            $stmt = $pdo->prepare('SELECT * FROM type_documents WHERE id = ?');
            $stmt->execute([$id]);
            $document = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($document) {
                echo json_encode([
                    'success' => true,
                    'data' => $document
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Tipe dokumen tidak ditemukan'
                ]);
            }
        } else {
            // GET list
            $stmt = $pdo->query('SELECT * FROM type_documents ORDER BY created_at DESC');
            $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $documents
            ]);
        }
        exit;
    }
    
    // POST - Create
    if ($method === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        // Validation
        $errors = [];
        
        if (empty($name)) {
            $errors['name'] = ['Nama dokumen wajib diisi'];
        }
        
        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Validation error',
                'data' => $errors
            ]);
            exit;
        }
        
        // Check duplicate
        $stmt = $pdo->prepare('SELECT id FROM type_documents WHERE name = ?');
        $stmt->execute([$name]);
        if ($stmt->fetch()) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Validation error',
                'data' => ['name' => ['Nama dokumen sudah ada']]
            ]);
            exit;
        }
        
        // Insert
        $stmt = $pdo->prepare('
            INSERT INTO type_documents (name, description, created_at, updated_at) 
            VALUES (?, ?, NOW(), NOW())
        ');
        
        $stmt->execute([$name, $description]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Tipe dokumen berhasil ditambahkan',
            'data' => [
                'id' => $pdo->lastInsertId()
            ]
        ]);
        exit;
    }
    
    // PUT - Update
    if ($method === 'PUT') {
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
            exit;
        }
        
        parse_str(file_get_contents('php://input'), $data);
        
        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        
        // Validation
        $errors = [];
        
        if (empty($name)) {
            $errors['name'] = ['Nama dokumen wajib diisi'];
        }
        
        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Validation error',
                'data' => $errors
            ]);
            exit;
        }
        
        // Check if exists
        $stmt = $pdo->prepare('SELECT id FROM type_documents WHERE id = ?');
        $stmt->execute([$id]);
        
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Tipe dokumen tidak ditemukan'
            ]);
            exit;
        }
        
        // Check duplicate (exclude current)
        $stmt = $pdo->prepare('SELECT id FROM type_documents WHERE name = ? AND id != ?');
        $stmt->execute([$name, $id]);
        if ($stmt->fetch()) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Validation error',
                'data' => ['name' => ['Nama dokumen sudah ada']]
            ]);
            exit;
        }
        
        // Update
        $stmt = $pdo->prepare('
            UPDATE type_documents 
            SET name = ?, description = ?, updated_at = NOW()
            WHERE id = ?
        ');
        
        $stmt->execute([$name, $description, $id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Tipe dokumen berhasil diupdate'
        ]);
        exit;
    }
    
    // DELETE
    if ($method === 'DELETE') {
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
            exit;
        }
        
        // Check if exists
        $stmt = $pdo->prepare('SELECT id FROM type_documents WHERE id = ?');
        $stmt->execute([$id]);
        
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Tipe dokumen tidak ditemukan'
            ]);
            exit;
        }
        
        // Check if used in biodata
        $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM biodata WHERE id_type_document = ?');
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Tipe dokumen tidak dapat dihapus karena masih digunakan'
            ]);
            exit;
        }
        
        // Delete
        $stmt = $pdo->prepare('DELETE FROM type_documents WHERE id = ?');
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Tipe dokumen berhasil dihapus'
        ]);
        exit;
    }
    
    // Method not allowed
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}