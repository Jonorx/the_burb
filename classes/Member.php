<?php

require_once "Db.php";


class Member extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

   public function register_user($fullname, $username, $email, $password, $dob, $gender, $comid){
    try {
        // Insert into members table
        $sql = "INSERT INTO members(
                    member_fullname, 
                    member_username, 
                    member_email, 
                    member_password_hash, 
                    member_dob, 
                    member_gender
                    
                ) VALUES(?, ?, ?, ?, ?, ?)";
        $stmt = $this->dbconn->prepare($sql);
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt->execute([$fullname, $username, $email, $hashed, $dob, $gender]);

        // Get newly inserted member ID
        $userid = $this->dbconn->lastInsertId();

        // Insert into membership table
        $sqlMembership = "INSERT INTO membership(membership_member_id, membership_community_id, membership_joined_at) VALUES(?, ?, NOW())";
        $stmtMembership = $this->dbconn->prepare($sqlMembership);
        $stmtMembership->execute([$userid, $comid]);

        return $userid;
    } catch (PDOException $e) {
        //error_log("Database error: " . $e->getMessage());
        return false;
    }
}


    
    public function check_email($email){
        try{
            $sql = "SELECT * FROM members WHERE member_email=?";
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
    
    public function check_username($username){
        try{
            $sql = "SELECT * FROM members WHERE member_username=?";
            $stmt = $this->dbconn->prepare($sql);
           
            $stmt->execute([$username]);
            $total = $stmt->rowCount(); 
            return $total;
        }
        catch(PDOException $e){
            echo $e->getMessage(); die();
            return false;
      }
    }

    public function getUserBio(int $memberId): array {
    try {
        $sql = "
            SELECT 
                member_id,
                member_fullname,
                member_bio,
                member_avatar_url
            FROM members
            WHERE member_id = :mid
            LIMIT 1
        ";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':mid' => $memberId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
        return [];
    }
}


    public function getMemberFullProfile(int $memberId): ?array {
    try {
        $sql = "SELECT m.*, c.community_id, c.community_name, c.community_description, mem.membership_status, membership_role
                FROM members m
                LEFT JOIN membership mem ON m.member_id = mem.membership_member_id
                LEFT JOIN communities c ON mem.membership_community_id = c.community_id
                WHERE m.member_id = :id";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':id' => $memberId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return null;

        // Build structured profile
        $profile = $rows[0]; // member details
        $profile['communities'] = [];

        foreach ($rows as $row) {
            if ($row['community_id']) {
                $profile['communities'][] = [
                    'community_id' => $row['community_id'],
                    'community_name' => $row['community_name'],
                    'community_description' => $row['community_description'],
                    'membership_status' => $row['membership_status']
                ];
            }
        }

        return $profile;
    } catch (PDOException $e) {
        return null;
    }
}


    public function getUserCommunities(int $userId): array {
    try {
        $sql = "SELECT c.community_id, c.community_name, c.community_description
                FROM communities c
                INNER JOIN membership cm 
                    ON c.community_id = cm.membership_community_id
                WHERE cm.membership_member_id = :uid";
        
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } catch (PDOException $e) {
        // error_log("Database error (getUserCommunities): " . $e->getMessage());
        return [];
    }
}


    public function logout(){
        unset($_SESSION['user_online']);
        session_unset();
        session_destroy();
    }

    public function upload_file($error, $filename, $tmp, $size){
        try{
            //step2: check error
            if($error>0){
                $_SESSION['errormsg'] = "Invalid upload or no file uploaded";
                return false;
            }

            //step3: check size
            if($size > 10485760){
                $_SESSION['errormsg'] = "File too large must not exceed 10MB";
                return false;
            }

            //step4: check extension match
            $allowed_extensions = ['png', 'jpg', 'gif', 'jpeg', 'webp', 'avif'];
            
            $arrfilename = explode(".",$filename);

            $file_ext = strtolower(end($arrfilename));

            if(!in_array($file_ext, $allowed_extensions)){
                $_SESSION['errormsg'] = "Unaccepted file type";
                return false;
            }

            $unique_filename = 'burb'. time() .'.'.$file_ext;

            //step5: move to permanent direc
            $destination = "../uploads/dp/$unique_filename";

            
            //step6: user final feedback
            move_uploaded_file($tmp, $destination);
            return $unique_filename;
        }
        catch(Throwable $t){
            return false;
        }
    }

    public function reset_password($username, $new_password){
        try{
            // confirm user exists
            $sql = "SELECT member_id FROM members WHERE member_username = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$user){
                $_SESSION['errormsg'] = "Username not found";
                return false;
            }

            // hash new password and update
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE members SET member_password_hash = ? WHERE member_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $res = $stmt->execute([$hashed, $user['member_id']]);

            return $res;
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function verify_current_password($user_id,$password){
        try{

            $sql = "SELECT member_password_hash FROM members WHERE member_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$user_id]);
            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$record){
                $_SESSION['errormsg'] = "User not found";
                return false;
            }

            if(password_verify($password, $record['member_password_hash'])){
                return true;
            }

            $_SESSION['errormsg'] = "Current password is incorrect";
            return false;
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function change_password($user_id, $new_password){
        try{
            $sql = "SELECT member_id FROM members WHERE member_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$user){
                $_SESSION['errormsg'] = "User not found";
                return false;
            }

            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE members SET member_password_hash = ? WHERE member_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $res = $stmt->execute([$hashed, $user_id]);

            return $res;
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function get_member_avatar($user_id){
        try{
            $sql = "SELECT member_avatar_url FROM members WHERE member_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$user_id]);
            $avatar_url = $stmt->fetch(PDO::FETCH_ASSOC);   
            return $avatar_url;
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function updateProfile($userId, $data) {
        // Filter out empty values (so we only update what was submitted)
        $fields = [];
        $values = [];

        foreach ($data as $key => $value) {
            if (!empty($value)) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }

        // If nothing to update, return false
        if (empty($fields)) {
            return false;
        }

       
        $sql = "UPDATE members SET " . implode(", ", $fields) . " WHERE member_id = ?";
        $values[] = $userId;

        $stmt = $this->dbconn->prepare($sql);
        return $stmt->execute($values);
    }

   public function login($email, $password, $communityId) {
    // Step 1: Find user by email
    $sql = "SELECT * FROM members WHERE member_email = ?";
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return false; // email not found
    }

    // Step 2: Verify password
    if (!password_verify($password, $user['member_password_hash'])) {
        return false; // password mismatch
    }

    // Step 3: Verify community membership + status
    $sql = "SELECT membership_status 
            FROM membership
            WHERE membership_member_id = ? AND membership_community_id = ?";
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$user['member_id'], $communityId]);
    $membershipStatus = $stmt->fetchColumn();

    if (!$membershipStatus) {
        return 'community_error'; // user not in selected community
    }

    // Step 4: Check member status
    if ($user['member_status'] === 'inactive') {
        $_SESSION['errormsg'] = "Your account has been suspended from the platform.";
        return false;
    }

    // Step 5: Check membership status
    if ($membershipStatus === 'inactive') {
        $_SESSION['errormsg'] = "You have been suspended from this community.";
        return false;
    }

    // Step 6: Return user data if all checks pass
    return $user;
}








}

// $m = new Member;

// echo "<pre>";
// print_r($m->get_member_avatar(6));
// echo "</pre>";







?>
