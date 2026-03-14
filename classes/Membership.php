<?php

require_once "Db.php";

class Membership extends Db{

    private $dbconn;

     public function __construct(){
        $this->dbconn = $this->connect();
    }


    // Count how many communities a user belongs to
    public function getCommunityCount($memberId) {
        $sql = "SELECT COUNT(*) FROM membership WHERE membership_member_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$memberId]);
        return $stmt->fetchColumn();
    }


    // Add user to a community
    public function joinCommunity(int $memberId, int $communityId) {
        try {
            $sql = "INSERT INTO membership (membership_member_id, membership_community_id, membership_status, is_member) 
                    VALUES (:uid, :cid, 'active', 1)";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([':uid' => $memberId, ':cid' => $communityId]);
            return true;
        } catch (PDOException $e) {
            // Handle duplicate entry (user already in community)
            if ($e->getCode() == "23000") {
                return "already_member";
            }
            return false;
        }
    }

    // Remove user from a community (leave)
    public function leaveCommunity(int $memberId, int $communityId) {
    // Check how many communities user belongs to
    $count = $this->getCommunityCount($memberId);

    if ($count <= 1) {
        return "only_one"; // cannot leave if only in one community
    }

    // Delete membership record
    $sql = "DELETE FROM membership 
            WHERE membership_member_id = :uid 
            AND membership_community_id = :cid";

    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([
        ':uid' => $memberId,
        ':cid' => $communityId
    ]);

    if ($stmt->rowCount() > 0) {
        return true; // successfully deleted
    }

    return false; // no record found
}


    public function isModerator($user_id, $community_id) {
    $sql = "SELECT COUNT(*) 
            FROM membership 
            WHERE membership_member_id = ? 
            AND membership_community_id = ?
            AND membership_role = 'moderator'
            AND is_member = 1";

    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$user_id, $community_id]);

    return $stmt->fetchColumn() > 0;
}

   

    
   

      
    
    

    
    


}
