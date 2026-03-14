<?php

require_once "Db.php";


class Community extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    public function fetch_communities(){
        try{
            $sql = "SELECT community_id, community_name FROM communities WHERE community_status='active'";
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

  public function getAllCommunities(): array|false {
    try {
        $sql = "SELECT 
                    c.community_id,
                    c.community_name,
                    c.community_description,
                    c.community_creation_at,
                    m.moderator_fullname, ms.is_member,
                    COUNT(ms.membership_member_id) AS member_count
                FROM communities c
                LEFT JOIN moderators m 
                    ON c.community_id = m.moderator_community_id
                LEFT JOIN membership ms 
                    ON c.community_id = ms.membership_community_id
                GROUP BY c.community_id, c.community_name, c.community_description, 
                         c.community_creation_at, m.moderator_fullname
                ORDER BY c.community_name ASC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // error_log("Database error (getAllCommunities): " . $e->getMessage());
        return false;
    }
}


  
   public function view_all_community_members(int $communityId): array {
    try {
        $sql = "SELECT m.member_id, m.member_fullname, m.member_email, m.member_status, m.member_avatar_url, 
                       mem.membership_status, mem.membership_role, mem.membership_joined_at
                FROM members m
                INNER JOIN membership mem ON m.member_id = mem.membership_member_id
                WHERE mem.membership_community_id = :cid 
                ORDER BY mem.membership_role ASC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':cid' => $communityId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC); // array of members
    } catch (PDOException $e) {
        // error_log("Database error (getCommunityMembers): " . $e->getMessage());
        return [];
    }
}


    // search community
  public function searchCommunities(string $keyword): array {
    try {
        
         $sql = "SELECT 
                    c.community_id,
                    c.community_name,
                    c.community_description,
                    c.community_creation_at,
                    m.moderator_fullname, ms.is_member,
                    COUNT(ms.membership_member_id) AS member_count
                FROM communities c
                LEFT JOIN moderators m 
                    ON c.community_id = m.moderator_community_id
                LEFT JOIN membership ms 
                    ON c.community_id = ms.membership_community_id
                    WHERE c.community_name LIKE :kw
                    OR c.community_description LIKE :kw
                GROUP BY c.community_id, c.community_name, c.community_description, 
                         c.community_creation_at, m.moderator_fullname
                ORDER BY c.community_creation_at DESC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':kw' => "%$keyword%"]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        return [];
    }
}






   
    // view all communities
    public function explore_all_communities(){
        try{
            $sql = "SELECT * FROM communities WHERE community_status='active'";
            $stmt= $this->dbconn->prepare($sql);
            $res = $stmt->execute();
            return $res;
      }
      catch(PDOException $e){
        //echo $e->getMessage(); die();
        return false;
      }
    }
    
    //show posts relating to current community
    public function display_post_in_community($memberId, $communityId){
        try{
            $sql = "SELECT * FROM communities JOIN post ON member_id=post_member_id WHERE member_id=? AND community_id=?";
            $stmt= $this->dbconn->prepare($sql);
            $stmt->execute([$memberId, $communityId]);
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
            return $post;
      }
      catch(PDOException $e){
        //echo $e->getMessage(); die();
        return false;
      }
    }

   public function getUserCommunities(int $userId): array {
    try {
        $sql = "SELECT 
                    c.community_id,
                    c.community_name,
                    c.community_description,
                    mem.membership_role,
                    COUNT(mem2.membership_member_id) AS member_count,
                    mem.membership_status
                FROM communities c
                INNER JOIN membership mem 
                    ON c.community_id = mem.membership_community_id
                INNER JOIN membership mem2 
                    ON c.community_id = mem2.membership_community_id
                WHERE mem.membership_member_id = :uid
                GROUP BY c.community_id, c.community_name, c.community_description, mem.membership_status";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([':uid' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}




    public function getCommunityDetails($communityId) {
        $sql = "SELECT community_name, community_description, community_profile_url
                FROM communities 
                WHERE community_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$communityId]);
        $community = $stmt->fetch(PDO::FETCH_ASSOC);
        return $community;


        if (!$community) {
            return false;
        }

        // Fetch events for this community
        $sqlEvents = "SELECT event_title FROM events WHERE community_id = ?";
        $stmtEvents = $this->dbconn->prepare($sqlEvents);
        $stmtEvents->execute([$communityId]);
        $events = $stmtEvents->fetchAll(PDO::FETCH_COLUMN);

        return [
            "name" => $community['community_name'],
            "description" => $community['community_description'],
            "profile_pic" => $community['community_profile_url'],
            "events" => $events
        ];
    }



   


}




?>
