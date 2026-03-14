<?php
require_once "Db.php";

class Report extends Db {
    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

 
  
    private function reportExists(string $type, int $targetId, int $userId, int $communityId): bool {
        $sql = "SELECT report_id 
                FROM reports 
                WHERE report_target_type = ? 
                  AND report_target_id = ? 
                  AND reported_by = ? 
                  AND report_community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$type, $targetId, $userId, $communityId]);
        return (bool) $stmt->fetch();
    }

    
    private function insertReport(string $type, int $targetId, int $userId, int $communityId, ?string $reason): bool {
        $sql = "INSERT INTO reports 
                   (report_target_type, report_target_id, reported_by, 
                    report_reason, report_created_at, report_community_id)
                VALUES (?, ?, ?, ?, NOW(), ?)";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$type, $targetId, $userId, $reason, $communityId]);
    }

    public function reportItem(string $type, int $targetId, int $userId, int $communityId, ?string $reason = null): bool {
        if ($this->reportExists($type, $targetId, $userId, $communityId)) {
            return false; // already reported
        }
        return $this->insertReport($type, $targetId, $userId, $communityId, $reason);
    }
}



   



    
