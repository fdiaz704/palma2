<?php
require_once './modelo/Database.php';

try {
    $conn = Database::getConnection();

    $device_id = $_GET['device_id'] ?? '';
    $start_date = $_GET['start_date'] ?? '';
    $end_date = $_GET['end_date'] ?? '';
    $group_by = $_GET['group_by'] ?? 'day';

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

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="estadisticas_aforadores.xls"');

    echo "Grupo\tTotal\n";
    foreach ($results as $row) {
        echo "{$row['group_label']}\t{$row['total']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
