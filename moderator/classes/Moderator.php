<?php

require_once "Db.php";


class Moderator extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    public function login($email, $password, $communityId) {
        // Step 1: Find moderator by email
        $sql = "SELECT * FROM moderators WHERE moderator_email = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$email]);
        $mod = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$mod) {
            return false; // email not found
        }

        // Step 2: Verify password
        if (!password_verify($password, $mod['moderator_passwordhash'])) {
            return false; // password mismatch
        }

        // Step 3: Verify moderator belongs to selected community
        if ($mod['moderator_community_id'] != $communityId) {
            return 'community_error'; // moderator not in selected community
        }

        // Step 4: Return moderator data and store in session if all checks pass
        $_SESSION['moderator_online'] = $mod['moderator_id'];
        $_SESSION['current_community'] = $communityId;

        return $mod;
    }

   
   public function fetch_communities(){
        try{
            $sql = "SELECT community_id, community_name FROM communities";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute();
            $communities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $communities;
        }
        catch(PDOException $e){
            //echo $e->getMessage();
            die;
        }
    }



    public function getCommunityMembers($communityId) {
    try {
        $sql = "SELECT 
                    m.member_id,
                    m.member_fullname,
                    m.member_email,
                    ms.membership_role,
                    ms.membership_joined_at
                FROM membership ms
                INNER JOIN members m 
                    ON ms.membership_member_id = m.member_id
                WHERE ms.membership_community_id = :communityId
                ORDER BY m.member_fullname ASC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute(['communityId' => $communityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        //error_log("Error fetching community members: " . $e->getMessage());
        return false;
    }
}

// Search posts by keyword within a specific community
public function searchPosts(string $keyword, int $communityId): array {
    try {
        $sql = "SELECT 
                    p.post_id, 
                    p.post_content, 
                    p.post_status, 
                    p.like_count, 
                    p.dislike_count, 
                    p.post_created_at,
                    m.member_fullname,
                    c.community_name
                FROM posts p
                LEFT JOIN members m ON p.post_member_id = m.member_id
                LEFT JOIN communities c ON p.post_community_id = c.community_id
                WHERE p.post_community_id = :comid
                  AND (
                        p.post_content LIKE :kw 
                        OR m.member_fullname LIKE :kw 
                        OR c.community_name LIKE :kw
                      )
                ORDER BY p.post_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([
            ':kw'   => "%$keyword%",
            ':comid'=> $communityId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

    // Edit post content
    public function editPost(int $postId, string $newContent): bool {
        $sql = "UPDATE posts SET post_content = ? WHERE post_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$newContent, $postId]);
    }

    // Delete post
    public function deletePost(int $postId): bool {
        $sql = "DELETE FROM posts WHERE post_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$postId]);
    }


    // Toggle post status between Active and Inactive
    public function togglePostStatus(int $postId): ?string {
        // Get current status
        $sql = "SELECT post_status FROM posts WHERE post_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$postId]);
        $current = $stmt->fetchColumn();

        if(!$current){
            return null; // post not found
        }

        // Decide new status
        $newStatus = ($current === 'active') ? 'inactive' : 'active';

        // Update
        $sql = "UPDATE posts SET post_status = ? WHERE post_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$newStatus, $postId]);

        return $newStatus;
    }
   
    // Toggle event status between Active and Inactive
    public function toggleEventStatus(int $eventId): ?string {
        // Get current status
        $sql = "SELECT event_status FROM events WHERE event_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$eventId]);
        $current = $stmt->fetchColumn();

        if(!$current){
            return null; // event not found
        }

        // Decide new status
        $newStatus = ($current === 'active') ? 'inactive' : 'active';

        // Update
        $sql = "UPDATE events SET event_status = ? WHERE event_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$newStatus, $eventId]);

        return $newStatus;
    }

     // Edit comment content
    public function editComment(int $commentId, string $newContent): bool {
        $sql = "UPDATE comments SET comment_content = ? WHERE comment_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$newContent, $commentId]);
    }

    // Delete comment
    public function deleteComment(int $commentId): bool {
        $sql = "DELETE FROM comments WHERE comment_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$commentId]);
    }


    // Toggle comment status between Active and Inactive
    public function toggleCommentStatus(int $commentId): ?string {
        // Get current status
        $sql = "SELECT comment_status FROM comments WHERE comment_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$commentId]);
        $current = $stmt->fetchColumn();

        if(!$current){
            return null; // Comment not found
        }

        // Decide new status
        $newStatus = ($current === 'active') ? 'inactive' : 'active';

        // Update
        $sql = "UPDATE comments SET comment_status = ? WHERE comment_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$newStatus, $commentId]);

        return $newStatus;
    }

    // Search comments by keyword within a specific community
public function searchComments(string $keyword, int $communityId): array {
    try {
        $sql = "SELECT 
                    c.comment_id, 
                    c.comment_content, 
                    c.comment_status, 
                    c.comment_created_at,
                    p.post_content,
                    m.member_fullname,
                    cm.community_name
                FROM comments c
                LEFT JOIN members m ON c.comment_member_id = m.member_id
                LEFT JOIN posts p ON c.comment_post_id = p.post_id
                LEFT JOIN communities cm ON p.post_community_id = cm.community_id
                WHERE cm.community_id = :comid
                  AND (
                        c.comment_content LIKE :kw 
                        OR m.member_fullname LIKE :kw 
                        OR p.post_content LIKE :kw
                      )
                ORDER BY c.comment_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([
            ':kw'    => "%$keyword%",
            ':comid' => $communityId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

public function getMembersInCommunity(int $communityId) {
    try {
        $sql = "SELECT m.*, c.community_name, ms.membership_joined_at, ms.membership_status
                FROM membership ms
                INNER JOIN members m 
                    ON ms.membership_member_id = m.member_id
                INNER JOIN communities c 
                    ON ms.membership_community_id = c.community_id
                WHERE ms.membership_community_id = :comid
                  AND ms.membership_role='member'
                ORDER BY ms.membership_joined_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':comid' => $communityId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        //error_log("Database error (getMembersInCommunity): " . $e->getMessage());
        return false;
    }
}

public function getCommunityById(int $id) {
    $sql = "SELECT * FROM communities WHERE community_id = ?";
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


public function getCommunityInfo(int $communityId): array {
    try {
        $sql = "
            SELECT 
                c.community_id,
                c.community_name,
                c.community_description,
                c.community_profile_url,
                mo.moderator_fullname,
                COUNT(cm.membership_member_id) AS member_count
            FROM communities c
            LEFT JOIN moderators mo 
                ON c.community_id = mo.moderator_community_id
            LEFT JOIN membership cm 
                ON c.community_id = cm.membership_community_id
            WHERE c.community_id = :cid
            GROUP BY 
                c.community_id,
                c.community_name,
                c.community_description
        
            LIMIT 1
        ";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':cid' => $communityId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
       return [];
    }
}


public function searchMembers(string $keyword, int $communityId): array {
    try {
        $sql = "SELECT 
                    m.member_id,
                    m.member_username,
                    m.member_fullname,
                    m.member_email,
                    m.membership_status,
                    m.member_avatar_url,
                    mbs.membership_joined_at
                FROM members m
                JOIN membership mbs ON m.member_id = mbs.membership_member_id
                JOIN communities c ON mbs.membership_community_id = c.community_id
                WHERE mbs.membership_community_id = :comid
                  AND (
                        m.member_fullname LIKE :keyword
                        OR m.member_email LIKE :keyword
                        OR m.member_username LIKE :keyword
                      )
                ORDER BY m.member_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([
            ':keyword' => "%$keyword%",
            ':comid'   => $communityId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}



public function suspendMember(int $memberId, int $communityId): bool {
    try {
        $sql = "UPDATE membership 
                SET membership_status = 'inactive', is_member = 0
                WHERE membership_member_id = :mid 
                  AND membership_community_id = :cid 
                  AND membership_status = 'active'";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([
            ':mid' => $memberId,
            ':cid' => $communityId
        ]);

        return $stmt->rowCount() > 0; 
        // true if a row was updated, false if already inactive or not found
    } catch (PDOException $e) {
        error_log("Database error (suspendMember): " . $e->getMessage());
        return false;
    }
}


public function getMemberById(int $id, int $communityId) {
    try {
        $sql = "SELECT m.*, c.community_name
                FROM members m
                INNER JOIN membership ms 
                    ON m.member_id = ms.membership_member_id
                INNER JOIN communities c 
                    ON ms.membership_community_id = c.community_id
                WHERE m.member_id = :id
                  AND ms.membership_community_id = :comid
                  AND ms.is_member = 1
                LIMIT 1";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([
            ':id'    => $id,
            ':comid' => $communityId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error (getMemberById): " . $e->getMessage());
        return null;
    }
}





    // Method to activate a member if inactive
 public function activateMember(int $id): bool {
    try {
        $sql = "UPDATE membership 
                SET membership_status = 'active', is_member = 1
                WHERE membership_member_id = :id 
                  AND membership_status = 'inactive'";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0; 
        // true if updated, false if already active or not found
    } catch (PDOException $e) {
        error_log("Database error (activateMember): " . $e->getMessage());
        return false;
    }
}





 // Fetch details of the logged-in SuperAdmin
public function getCurrentModerator(int $moderatorId) {
    $sql = "SELECT *
            FROM moderators
            WHERE moderator_id = ?";
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$moderatorId]);
    $mod = $stmt->fetch(PDO::FETCH_ASSOC);
    return $mod ?: null;
}

public function getEventsByCommunity($id) {
    try {
        $sql = "SELECT * FROM events WHERE community_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}


// Fetch single event by ID
public function getEventById($eventId, $comId) {
    try {
        $sql = "SELECT * FROM events WHERE event_id = ? AND community_id=?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$eventId, $comId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}


// Update event 
public function updateEvent($id, $title, $desc, $location, $date, $time, $image) {
    try {
        $sql = "UPDATE events SET 
                    event_title = :title,
                    event_description = :desc,
                    event_location = :loc,
                    event_date = :date,
                    event_time = :time,
                    event_image = :img
                WHERE event_id = :id";

        $stmt = $this->dbconn->prepare($sql);

        return $stmt->execute([
            ':title' => $title,
            ':desc'  => $desc,
            ':loc'   => $location,
            ':date'  => $date,
            ':time'  => $time,
            ':img'   => $image,
            ':id'    => $id
        ]);

    } catch (PDOException $e) {
        return false;
    }
}


// Delete event
public function deleteEvent($id) {
    try {
        $sql = "DELETE FROM events WHERE event_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Delete report
public function deleteReport($id) {
    try {
        $sql = "DELETE FROM reports WHERE report_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}

public function getAllPostsInCommunity($communityId) {
    try {
        $sql = "SELECT 
                    p.post_id,
                    p.post_content,
                    p.post_status,
                    p.like_count,
                    p.dislike_count,
                    p.post_created_at,
                    m.member_fullname,
                    c.community_name
                FROM posts p
                LEFT JOIN members m ON p.post_member_id = m.member_id
                LEFT JOIN communities c ON p.post_community_id = c.community_id
                WHERE p.post_community_id = ?
                ORDER BY p.post_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$communityId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

public function getAllCommentsInCommunity($communityId) {
    try {
        $sql = "SELECT 
                    c.comment_id,
                    c.comment_content,
                    c.comment_status,
                    c.comment_created_at,
                    p.post_id,
                    p.post_content,
                    m.member_fullname,
                    cm.community_name
                FROM comments c
                LEFT JOIN posts p ON c.comment_post_id = p.post_id
                LEFT JOIN members m ON c.comment_member_id = m.member_id
                LEFT JOIN communities cm ON p.post_community_id = cm.community_id
                WHERE cm.community_id = ?
                ORDER BY c.comment_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$communityId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

public function getAllReportsInCommunity($communityId) {
    try {
        $sql = "SELECT 
                    r.report_id,
                    r.report_reason,
                    
                    r.report_status,
                    r.report_target_type,
                    r.report_created_at,
                    m.member_fullname,
                    p.post_content,
                    c.comment_content,
                    cm.community_name
                FROM reports r
                LEFT JOIN members m ON r.reported_by = m.member_id
                LEFT JOIN posts p ON r.report_target_id = p.post_id
                LEFT JOIN comments c ON r.report_target_id = c.comment_id
                LEFT JOIN communities cm ON r.report_community_id = cm.community_id
                WHERE r.report_community_id = ?
                ORDER BY r.report_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$communityId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo $e->getMessage();
        return [];
    }
}

public function getCommunityStats(int $communityId): array {
    try {
        $stats = [];

        $queries = [
            'posts'   => "SELECT COUNT(*) AS total FROM posts WHERE post_community_id = :comid",
            'comments'=> "SELECT COUNT(*) AS total FROM comments WHERE comment_community_id = :comid",
            'members' => "SELECT COUNT(*) AS total FROM membership WHERE membership_community_id = :comid",
            'reports' => "SELECT COUNT(*) AS total FROM reports WHERE report_community_id = :comid AND report_status = 'pending'"
        ];

        foreach ($queries as $key => $sql) {
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([':comid' => $communityId]);
            $stats[$key] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
        }

        return $stats;

    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return ['posts'=>0,'comments'=>0,'members'=>0,'reports'=>0];
    }
}



    public function toggleReportStatus(int $reportId): ?string {
        // Get current status
        $sql = "SELECT report_status FROM reports WHERE report_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$reportId]);
        $current = $stmt->fetchColumn();

        if(!$current) return null;

        $newStatus = ($current === 'pending') ? 'resolved' : 'pending';

        $update = $this->dbconn->prepare("UPDATE reports SET report_status = ? WHERE report_id = ?");
        $update->execute([$newStatus, $reportId]);

        return $newStatus;
    }


public function updateCommunity(int $communityId, string $name, string $description, ?string $profilePic): bool {
    try {
        $sql = "UPDATE communities 
                SET community_name = :name,
                    community_description = :description,
                    community_profile_url = :profilePic
                WHERE community_id = :comid";

        $stmt = $this->dbconn->prepare($sql);

        return $stmt->execute([
            ':name'       => $name,
            ':description'=> $description,
            ':profilePic' => $profilePic,
            ':comid'      => $communityId
        ]);

    } catch (PDOException $e) {
        return false;
    }
}




public function createEvent(
    string $title,
    string $description,
    string $location,
    string $date,
    string $time,
    int $moderatorId,
    int $communityId,
    ?string $eventImage = null
)
: bool {
    try {
        
        if ($eventImage !== null) {
            $sql = "INSERT INTO events 
                        (event_title, event_description, event_location, event_date, event_time, event_image, created_by, community_id) 
                    VALUES 
                        (:title, :description, :location, :date, :time, :image, :modid, :comid)";
            $stmt = $this->dbconn->prepare($sql);
            return $stmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':location'    => $location,
                ':date'        => $date,
                ':time'        => $time,
                ':modid'       => $moderatorId,
                ':comid'       => $communityId,
                ':image'       => $eventImage   
            ]);
        } else {
            $sql = "INSERT INTO events 
                        (event_title, event_description, event_location, event_date, event_time, created_by, community_id) 
                    VALUES 
                        (:title, :description, :location, :date, :time, :modid, :comid)";
            $stmt = $this->dbconn->prepare($sql);
            return $stmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':location'    => $location,
                ':date'        => $date,
                ':time'        => $time,
                ':modid'       => $moderatorId,
                ':comid'       => $communityId
                  
            ]);
        }
    } catch (PDOException $e) {
        // Optional: log error for debugging
        // error_log("Database error (createEvent): " . $e->getMessage());
        return false;
    }
}


public function check_email($email){
        try{
            $sql = "SELECT * FROM moderators WHERE moderator_email=?";
            $stmt = $this->dbconn->prepare($sql);
           
            $stmt->execute([$email]);
            $total = $stmt->rowCount(); 
            return $total;
        }
        catch(PDOException $e){
            echo $e->getMessage(); die();
            return false;
      }
    }

     public function reset_password($email, $new_password){
        try{
            // confirm moderator exists
            $sql = "SELECT moderator_id FROM moderators WHERE moderator_email = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$email]);
            $su = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$su){
                $_SESSION['errormsg'] = "Email not found";
                return false;
            }

            // hash new password and update
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $sql2 = "UPDATE moderators SET moderator_passwordhash = ? WHERE moderator_id = ?";
            $stmt = $this->dbconn->prepare($sql2);
            $res = $stmt->execute([$hashed, $su['moderator_id']]);

            return $res;
        }
        catch(PDOException $e){
            return false;
        }
    }


public function logout(){
        unset($_SESSION['moderator_online']);
        session_unset();
        session_destroy();
    }


 // Get attendees from event_registrations
    public function getRegistrations(int $eventId): array {
        $sql = "SELECT m.member_fullname, m.member_email, r.registered_at
                FROM event_registrations r
                JOIN members m ON r.member_id = m.member_id
                WHERE r.event_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$eventId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateProfilePic(int $modId, array $file): array {
        if($file['error'] !== UPLOAD_ERR_OK){
            return ['success'=>false, 'message'=>'File upload error.'];
        }

        $fileTmpPath = $file['tmp_name'];
        $fileName    = $file['name'];
        $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExts = ['jpg','jpeg','png','gif'];
        if(!in_array($fileExt, $allowedExts)){
            return ['success'=>false, 'message'=>'Invalid file type. Only JPG, PNG, GIF allowed.'];
        }

        // Ensure upload directory exists
        $uploadDir = "../uploads/profile_pics/";
        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0755, true);
        }

        // Unique filename
        $newFileName = "moderator_".$modId."_".time().".".$fileExt;
        $destPath = $uploadDir.$newFileName;

        if(move_uploaded_file($fileTmpPath, $destPath)){
            // Save relative path in DB
            $sql = "UPDATE moderators SET moderator_avatar_url = ? WHERE moderator_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$destPath, $modId]);

            return ['success'=>true, 'message'=>'Profile picture updated successfully.'];
        } else {
            return ['success'=>false, 'message'=>'Error moving uploaded file.'];
        }
    }








}








// $s = new SuperAdmin;

// $communities=$s->getAllCommunities();

// echo "<pre>";
// print_r($communities);
// echo "<pre>";






?>
