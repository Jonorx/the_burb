<?php
session_start();
require_once "../classes/SuperAdmin.php";

$reportId = (int)($_POST['report_id'] ?? 0);

$report = new SuperAdmin;
$newStatus = $report->toggleReportStatus($reportId);

if($newStatus){
    echo json_encode(['success' => true, 'new_status' => $newStatus]);
} else {
    echo json_encode(['success' => false, 'error' => 'Report not found']);
}
exit;
