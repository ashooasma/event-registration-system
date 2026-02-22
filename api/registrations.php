<?php
require_once '../config/database.php';

setJSONHeaders();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // GET /api/registrations.php?event_id=1
    if (!isset($_GET['event_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'event_id is required'
        ]);
        exit;
    }

    $event_id = intval($_GET['event_id']);
    $conn = getDBConnection();

    // Check event exists
    $checkSql = "SELECT * FROM events WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $event_id);
    $checkStmt->execute();
    $eventResult = $checkStmt->get_result();

    if ($eventResult->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Event not found'
        ]);
        $checkStmt->close();
        $conn->close();
        exit;
    }

    $checkStmt->close();

    // Get registrations
    $sql = "SELECT id, participant_name, email, phone, registration_date 
            FROM registrations 
            WHERE event_id = ?
            ORDER BY registration_date DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $registrations = [];
    while ($row = $result->fetch_assoc()) {
        $registrations[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => $registrations
    ]);

    $stmt->close();
    $conn->close();
} 
elseif ($method === 'POST') {
    // POST /api/registrations.php
    $conn = getDBConnection();
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['event_id']) || empty($input['participant_name']) ||
        empty($input['email']) || empty($input['phone'])) {
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required'
        ]);
        exit;
    }

    $event_id = intval($input['event_id']);
    $name = trim($input['participant_name']);
    $email = trim($input['email']);
    $phone = trim($input['phone']);

    // Check event & capacity
    $eventSql = "SELECT e.*, 
                (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) AS registered_count
                FROM events e WHERE e.id = ?";
    $eventStmt = $conn->prepare($eventSql);
    $eventStmt->bind_param("i", $event_id);
    $eventStmt->execute();
    $eventResult = $eventStmt->get_result();

    if ($eventResult->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Event not found'
        ]);
        $eventStmt->close();
        $conn->close();
        exit;
    }

    $event = $eventResult->fetch_assoc();
    $eventStmt->close();

    if ($event['registered_count'] >= $event['max_capacity']) {
        echo json_encode([
            'success' => false,
            'message' => 'Event is fully booked'
        ]);
        $conn->close();
        exit;
    }

    // Optional: prevent duplicate email for same event
    $dupSql = "SELECT id FROM registrations WHERE event_id = ? AND (email = ? OR phone = ?)";
    $dupStmt = $conn->prepare($dupSql);
    $dupStmt->bind_param("iss", $event_id, $email, $phone);
    $dupStmt->execute();
    $dupResult = $dupStmt->get_result();

    if ($dupResult->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'You have already registered for this event with this email or phone'
        ]);
        $dupStmt->close();
        $conn->close();
        exit;
    }

    $dupStmt->close();

    // Insert registration
    $insertSql = "INSERT INTO registrations (event_id, participant_name, email, phone)
                  VALUES (?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("isss", $event_id, $name, $email, $phone);

    if ($insertStmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to register: ' . $conn->error
        ]);
    }

    $insertStmt->close();
    $conn->close();
}
else {
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
