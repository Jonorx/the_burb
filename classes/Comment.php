<?php
require_once "Db.php";

class Comment extends Db {
    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    // Add a new comment
    public function addComment(int $postId, int $memberId, string $content, int $comId): bool {
        $sql = "INSERT INTO comments(comment_post_id, comment_member_id, comment_content, comment_community_id) VALUES(?,?,?,?)";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$postId, $memberId, $content, $comId]);
    }

    
    public function deleteComment(int $commentId, int $memberId): bool {
        $sql = "DELETE FROM comments WHERE comment_id=? AND comment_member_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$commentId, $memberId]);
        return $stmt->rowCount() > 0;
    }

    // Get all comments for a post
public function getComments(int $postId, int $limit = 10, int $offset = 0): array {
    
    $limit  = (int)$limit;
    $offset = (int)$offset;

    $sql = "SELECT comment_id, comment_content, comment_created_at,
                   member_id, member_fullname
            FROM comments
            JOIN members ON comment_member_id = member_id
            WHERE comment_post_id=? AND comment_status='active'
            ORDER BY comment_created_at DESC
            LIMIT $limit OFFSET $offset";

    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$postId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getCommentById(int $commentId): ?array {
    $sql = "SELECT comment_id, comment_content, comment_created_at,
                   comment_post_id, comment_member_id,
                   member_fullname
            FROM comments
            JOIN members ON comment_member_id = member_id
            WHERE comment_id = ?";
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$commentId]);
    $comment = $stmt->fetch(PDO::FETCH_ASSOC);

    return $comment ?: null; 
}

 public function countComments($post_id) {
        $sql = "SELECT COUNT(*) AS total FROM comments WHERE comment_post_id = ? AND comment_status='active'";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$post_id]);

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return $row['total'];
        }
        return 0;
}





    
}
