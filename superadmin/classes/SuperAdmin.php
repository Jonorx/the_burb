<?php

require_once "Db.php";


class SuperAdmin extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    public function login_superadmin($email, $password){
        try{
            $sql = "SELECT * FROM superadmins WHERE email = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt -> execute([$email]);
            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if($record){
                $saved_hash = $record['password_hash'];
                $rsp = password_verify($password, $saved_hash);
                if($rsp){
                    // keep id in session
                    $_SESSION['superadmin_online'] = $record["superadmin_id"];
                    return true; //password and email are correct
                }
                else{
                    $_SESSION['errormsg'] = "Incorrect password";
                    return false;
                }
            }else{//invalid email
                $_SESSION['errormsg'] = "Invalid Email";
                return false;
            }
        }
        catch(PDOException $e){
            //echo $e->getMessage();
            return false;
        }
    }

    public function check_email($email){
        try{
            $sql = "SELECT * FROM superadmins WHERE email=?";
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

    public function logout(){
        unset($_SESSION['superadmin_online']);
        session_unset();
        session_destroy();
    }

    public function reset_password($email, $new_password){
        try{
            // confirm superadmin exists
            $sql = "SELECT superadmin_id FROM superadmins WHERE email = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$email]);
            $su = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$su){
                $_SESSION['errormsg'] = "Email not found";
                return false;
            }

            // hash new password and update
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $sql2 = "UPDATE superadmins SET password_hash = ? WHERE superadmin_id = ?";
            $stmt = $this->dbconn->prepare($sql2);
            $res = $stmt->execute([$hashed, $su['superadmin_id']]);

            return $res;
        }
        catch(PDOException $e){
            return false;
        }
    }

    // Fetch all posts with author and community info
    public function getAllPosts(){
        $sql = "SELECT post_id, post_content, post_status, like_count, dislike_count, post_created_at, member_fullname, community_name FROM posts LEFT JOIN members ON post_member_id = member_id LEFT JOIN communities ON post_community_id = community_id ORDER BY community_name ASC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch all comments with post + user info
    public function getAllComments(){
        $sql = "SELECT comment_id, comment_content, comment_status, comment_created_at, post_id,
                post_content, member_fullname FROM comments LEFT JOIN posts ON comment_post_id = post_id
                LEFT JOIN members ON comment_member_id = member_id ORDER BY comment_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllCommunitiesInfo() {
    try {
        // Basic community info
        $sql = "SELECT community_id, community_name, community_description, community_profile_url, community_status, community_creation_at, mm.membership_role, mo.moderator_fullname,
                       COUNT(mm.membership_member_id) AS total_members
                FROM communities c
                LEFT JOIN membership mm ON c.community_id = mm.membership_community_id
                LEFT JOIN members m ON m.member_id = mm.membership_member_id
                LEFT JOIN moderators mo ON c.community_id = mo.moderator_community_id
                GROUP BY c.community_id
                ORDER BY c.community_creation_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();
        $communities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $communities;

    } catch (PDOException $e) {
        echo $e->getMessage();   
    }
}



    // Fetch details of the logged-in SuperAdmin
    public function getCurrentSuperAdmin(int $superadminId) {
        $sql = "SELECT superadmin_id, username, email, profile_pic_url, created_at
                FROM superadmins
                WHERE superadmin_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$superadminId]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        return $admin ?: null;
    }

    public function updateProfilePic(int $superadminId, array $file): array {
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
        $newFileName = "superadmin_".$superadminId."_".time().".".$fileExt;
        $destPath = $uploadDir.$newFileName;

        if(move_uploaded_file($fileTmpPath, $destPath)){
            // Save relative path in DB
            $sql = "UPDATE superadmins SET profile_pic_url = ? WHERE superadmin_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$destPath, $superadminId]);

            return ['success'=>true, 'message'=>'Profile picture updated successfully.'];
        } else {
            return ['success'=>false, 'message'=>'Error moving uploaded file.'];
        }
    }


    // Search posts by keyword (content, author, community)
    public function searchPosts(string $keyword): array {
        $sql = "SELECT post_id, 
                       post_content, 
                       post_status, 
                       like_count, 
                       dislike_count, 
                       post_created_at,
                       member_fullname,
                       community_name
                FROM posts
                LEFT JOIN members ON post_member_id = member_id
                LEFT JOIN communities ON post_community_id = community_id
                WHERE post_content LIKE :kw 
                   OR member_fullname LIKE :kw 
                   OR community_name LIKE :kw
                ORDER BY post_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':kw' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

   

    // Search comments by keyword (content, author, referenced post)
    public function searchComments(string $keyword): array {
        $sql = "SELECT comment_id, 
                       comment_content, 
                       comment_status, 
                       comment_created_at,
                       post_content,
                       member_fullname
                FROM comments
                LEFT JOIN members ON comment_member_id = member_id
                LEFT JOIN posts ON comment_post_id = post_id
                WHERE comment_content LIKE :kw 
                   OR member_fullname LIKE :kw 
                   OR post_content LIKE :kw
                ORDER BY comment_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':kw' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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


    public function getAllMembers() {
    try {
        $sql = "SELECT 
                    m.member_id, 
                    m.member_fullname, 
                    m.member_username, 
                    m.member_email, 
                    m.member_avatar_url, 
                    m.member_status, 
                    m.member_created_at,

                    -- All communities + roles combined
                    GROUP_CONCAT(
                        DISTINCT CONCAT(c.community_name, ' (', ms.membership_role, ')')
                        SEPARATOR ', '
                    ) AS community_roles,

                    
                    GROUP_CONCAT(DISTINCT c.community_name SEPARATOR ', ') AS communities,

                   
                    GROUP_CONCAT(DISTINCT ms.membership_role SEPARATOR ', ') AS roles,

                    
                    GROUP_CONCAT(DISTINCT ms.membership_status SEPARATOR ', ') AS membership_statuses

                FROM members m
                LEFT JOIN membership ms 
                    ON m.member_id = ms.membership_member_id
                LEFT JOIN communities c 
                    ON ms.membership_community_id = c.community_id

                GROUP BY m.member_id
                ORDER BY m.member_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        return false;
    }
}



    public function getMemberById($id) {
        try {
            $sql = "SELECT *
                    FROM members
                    WHERE member_id = :id
                    LIMIT 1";

            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return null;
        }
    }

    public function updateMember($id, $fullname, $email, $status, $bio, $dob) {
        try {
            $sql = "UPDATE members 
                    SET member_fullname = :fullname,
                        member_email = :email,
                      
                        member_status = :status,
                        member_bio = :bio,
                        member_dob = :dob
                    WHERE member_id = :id";

            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([
                'fullname' => $fullname,
                'email'    => $email,
                
                'status'   => $status,
                'bio'      => $bio,
                'dob'      => $dob,
                'id'       => $id
            ]);

            return $stmt->rowCount() > 0; 
        } catch (PDOException $e) {
            return false;
        }

    }


    public function setModerator($member_id, $community_id) {
    try {

        // 1. Check if user is a member of the community
        $sql = "SELECT * FROM membership 
                WHERE membership_member_id = ? 
                AND membership_community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$member_id, $community_id]);
        $membership = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$membership) {
            return [
                "status" => "error",
                "message" => "User must be a member of this community before becoming a moderator."
            ];
        }

        // 2. Check if user already moderates ANY community
        $sql = "SELECT moderator_id FROM moderators 
                WHERE moderator_email = (
                    SELECT member_email FROM members WHERE member_id = ?
                )";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$member_id]);

        if ($stmt->fetch()) {
            return [
                "status" => "error",
                "message" => "This user is already a moderator of another community."
            ];
        }

        // 3. Check if community already has a moderator
        $sql = "SELECT moderator_id FROM moderators 
                WHERE moderator_community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$community_id]);

        if ($stmt->fetch()) {
            return [
                "status" => "error",
                "message" => "This community already has a moderator."
            ];
        }

        // 4. Fetch member details to insert into moderators table
        $sql = "SELECT member_fullname, member_email, member_password_hash, member_avatar_url 
                FROM members WHERE member_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$member_id]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
            return [
                "status" => "error",
                "message" => "Member not found."
            ];
        }

        // 5. Insert into moderators table
        $sql = "INSERT INTO moderators 
                (moderator_fullname, moderator_email, moderator_passwordhash, moderator_community_id, moderator_avatar_url)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([
            $member['member_fullname'],
            $member['member_email'],
            $member['member_password_hash'], // same password as member
            $community_id,
            $member['member_avatar_url']
        ]);

        // 6. Update community owner
        $sql = "UPDATE communities 
                SET community_owner_id = ? 
                WHERE community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$member_id, $community_id]);

        // 7. Update membership role
        $sql = "UPDATE membership 
                SET membership_role = 'moderator'
                WHERE membership_member_id = ? 
                AND membership_community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$member_id, $community_id]);

        return [
            "status" => "success",
            "message" => "Moderator assigned successfully."
        ];

    } catch (PDOException $e) {
        return [
            "status" => "error",
            "message" => $e->getMessage() 
        ];
    }
}


public function removeModerator($member_id, $community_id) {
    try {

        // 1. Check if user is moderator of this community
        $moderatorCommunities = $this->getModeratorCommunities($member_id);

        if (!in_array($community_id, $moderatorCommunities)) {
            return [
                "status" => "error",
                "message" => "This user is not a moderator of this community."
            ];
        }

        // 2. Remove moderator from moderators table
        $sql = "DELETE FROM moderators 
                WHERE moderator_community_id = ? 
                AND moderator_email = (
                    SELECT member_email FROM members WHERE member_id = ?
                )";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$community_id, $member_id]);

        // 3. Reset membership role
        $sql = "UPDATE membership 
                SET membership_role = 'member'
                WHERE membership_member_id = ? 
                AND membership_community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$member_id, $community_id]);

        // Reset owner if this moderator was the owner
        $sql = "UPDATE communities 
                SET community_owner_id = NULL
                WHERE community_id = ? 
                AND community_owner_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$community_id, $member_id]);

        return [
            "status" => "success",
            "message" => "Moderator removed successfully."
        ];

    } catch (PDOException $e) {
        return [
            "status" => "error",
            "message" => $e->getMessage()
        ];
    }
}


public function getModeratorCommunities($user_id){
        try{
           
            $sql = "SELECT membership_community_id 
        FROM membership 
        WHERE membership_member_id = ? 
        AND membership_role = 'moderator'";
$stmt = $this->dbconn->prepare($sql);
$stmt->execute([$user_id]);
return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }
        catch(PDOException $e){
            echo $e->getMessage();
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
public function activate_member($member_id){
    try {
        $sql = "UPDATE members 
                SET member_status = 'active' 
                WHERE member_id = ?";

        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$member_id]);

    } catch (PDOException $e) {
        return false;
    }
}




    public function suspendMember($id) {
        try {
            $sql = "UPDATE members 
                    SET member_status = 'inactive' 
                    WHERE member_id = :id";

            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteMember($id) {
        try {
            $sql = "DELETE FROM members WHERE member_id = :id";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $stmt->rowCount() > 0; // true if deleted
        } catch (PDOException $e) {
            return false;
        }
    }

    public function searchMembers($keyword) {
    try {
        $sql = "SELECT 
                    m.member_id,
                    m.member_username,
                    m.member_fullname,
                    m.member_email,
                    m.member_status,
                    m.member_created_at,
                    m.member_avatar_url,

                    
                    GROUP_CONCAT(
                        DISTINCT CONCAT(c.community_name, ' (', ms.membership_role, ')')
                        SEPARATOR ', '
                    ) AS community_roles

                FROM members m
                LEFT JOIN membership ms 
                    ON m.member_id = ms.membership_member_id
                LEFT JOIN communities c 
                    ON ms.membership_community_id = c.community_id

                WHERE m.member_fullname LIKE :keyword
                   OR m.member_email LIKE :keyword
                   OR m.member_username LIKE :keyword

                GROUP BY m.member_id
                ORDER BY m.member_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute(['keyword' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        return false;
    }
}



    
    // Fetch all communities for Superadmin management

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
        error_log("Error fetching community members: " . $e->getMessage());
        return [];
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

public function getAllEvents() {
    try {
        $sql = "SELECT * FROM events e JOIN communities c ON e.community_id=c.community_id";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}


// Fetch single event by ID
public function getEventById($eventId) {
    try {
        $sql = "SELECT * FROM events WHERE event_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$eventId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}

public function getAllReports() {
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
                
                ORDER BY r.report_created_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo $e->getMessage();
        return [];
    }
}





    // Create community
    public function createCommunity($name, $description) {
        try {
            $sql = "INSERT INTO communities (community_name, community_description, community_creation_at) 
                    VALUES (:name, :description, NOW())";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([
                'name' => $name,
                'description' => $description
            ]);
            return ['success' => true, 'message' => 'Community created successfully.'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Delete community
    public function deleteCommunity($communityId) {
        try {
            $sql = "DELETE FROM communities WHERE community_id = :id";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute(['id' => $communityId]);
            return ['success' => true, 'message' => 'Community deleted successfully.'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }


    public function edit_community($id, $name, $description){
    try {
        $sql = "UPDATE communities 
                SET community_name = ?, community_description = ?
                WHERE community_id = ?";

        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute([$name, $description, $id]);

    } catch (PDOException $e) {
        return false;
    }
}










}








// $s = new SuperAdmin;

// $communities=$s->getAllCommunities();

// echo "<pre>";
// print_r($communities);
// echo "<pre>";






?>
