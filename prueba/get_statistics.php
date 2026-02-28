<?php
require_once './modelo/Database.php';

try {
    $conn = Database::getConnection();
    $data = json_decode(file_get_contents('php://input'), true);

    $device_id = $data['device_id'] ?? '';
    $start_date = $data['start_date'] ?? '';
    $end_date = $data['end_date'] ?? '';
    $group_by = $data['group_by'] ?? 'day';

    $group_column = $group_by === 'day' ? 'day' : 'DATE_FORMAT(day, "%Y-%m")';

    $query = "
        SELECT $group_column AS group_label, SUM(count_total) AS total
        FROM Aforador_day
        WHERE (:device_id = '' OR device_id = :device_id)
        AND (:start_date = '' OR day >= :start_date)
        AND (:end_date = '' OR day <= :end_date)
        GROUP BY group_label
        ORDER BY group_label ASC";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':device_id', $device_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $labels = array_column($results, 'group_label');
    $values = array_column($results, 'total');

    header('Content-Type: application/json');
    echo json_encode(['labels' => $labels, 'values' => $values]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
