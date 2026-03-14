<?php

require_once "Db.php";


class Reaction extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    // Add or change a reaction
    public function react(int $postId, int $memberId, string $type): bool {
        if (!in_array($type, ['like', 'dislike'])) return false;

        // Check existing reaction
        $sql = "SELECT reaction_type FROM reactions WHERE reaction_post_id=? AND reaction_member_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$postId, $memberId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$existing) {
            // Insert new reaction
            $sql1 =  "INSERT INTO reactions(reaction_post_id, reaction_member_id, reaction_type) VALUES(?,?,?)";
            $ins = $this->dbconn->prepare($sql1);
            $ok = $ins->execute([$postId, $memberId, $type]);
            if ($ok) $this->updateCounts($postId, $type, +1);
            return $ok;
        }

        if ($existing['reaction_type'] === $type) {
            // Toggle off (same button clicked again)
            $sql2 =  "DELETE FROM reactions WHERE reaction_post_id=? AND reaction_member_id=?";
            $del = $this->dbconn->prepare($sql2);
            $ok = $del->execute([$postId, $memberId]);
            if ($ok) $this->updateCounts($postId, $type, -1);
            return $ok;
        }

        // Switch reaction (like -> dislike or vice versa)
        $sql3 = "UPDATE reactions SET reaction_type=? WHERE reaction_post_id=? AND reaction_member_id=?";
        $upd = $this->dbconn->prepare($sql3);
        $ok = $upd->execute([$type, $postId, $memberId]);
        if ($ok) {
            $this->updateCounts($postId, $type, +1);
            $this->updateCounts($postId, $existing['reaction_type'], -1);
        }
        return $ok;
    }

    // Get counts + current user's reaction
    public function getStatus(int $postId, int $memberId): array {
       
        $counts = $this->getCounts($postId);

        $sql = "SELECT reaction_type FROM reactions WHERE reaction_post_id=? AND reaction_member_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$postId, $memberId]);
        $userReaction = $stmt->fetchColumn();

        return [
            'like_count' => (int)$counts['like_count'],
            'dislike_count' => (int)$counts['dislike_count'],
            'user_reaction' => $userReaction ?: null
        ];
    }

    
    public function getCounts(int $postId): array {
        $sql = "SELECT
                  SUM(reaction_type='like') AS like_count,
                  SUM(reaction_type='dislike') AS dislike_count
                FROM reactions
                WHERE reaction_post_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$postId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return [
            'like_count' => (int)($row['like_count'] ?? 0),
            'dislike_count' => (int)($row['dislike_count'] ?? 0)
        ];
    }
   
    public function getLikesCount(int $postId) {
        $sql = "SELECT
                  SUM(reaction_type='like') AS like_count
                FROM reactions
                WHERE reaction_post_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$postId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['like_count'] ?? 0);
    }
   
    public function getDislikesCount(int $postId) {
        $sql = "SELECT
                  SUM(reaction_type='dislike') AS dislike_count
                FROM reactions
                WHERE reaction_post_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$postId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['dislike_count'] ?? 0);
    }

    
    protected function updateCounts(int $postId, string $type, int $change): void {
      $col = $type === 'like' ? 'like_count' : 'dislike_count';
      $sql = "UPDATE posts SET {$col} = {$col} + ? WHERE post_id = ?";
      $stmt = $this->dbconn->prepare($sql);
      $stmt->execute([$change, $postId]);
    }

    // Check if user has reacted to a post 
    public function getUserReaction($postId, $userId) { 
        $sql = "SELECT reaction_type FROM reactions WHERE reaction_post_id = :post_id AND reaction_member_id = :user_id LIMIT 1"; 
        $stmt = $this->dbconn->prepare($sql); 
        $stmt->execute([ ':post_id' => $postId, ':user_id' => $userId ]); 
        $reaction = $stmt->fetchColumn(); 
        return $reaction ?: null; 
    }

  
}
  
  


   
  