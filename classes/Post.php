<?php

require_once "Db.php";


class Post extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    public function searchPosts(string $keyword, int $communityId): array {
    try {
        if (trim($keyword) === '') {
            $sql = "SELECT p.post_id, p.post_content, 
                           m.member_fullname
                    FROM posts p
                    INNER JOIN members m ON p.post_member_id = m.member_id
                    WHERE p.post_community_id = :cid
                    ORDER BY p.post_created_at DESC";

            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([':cid' => $communityId]);
        } else {
            $sql = "SELECT p.post_id, p.post_content, 
                           m.member_fullname
                    FROM posts p
                    INNER JOIN members m ON p.post_member_id = m.member_id
                    WHERE p.post_community_id = :cid
                      AND (p.post_content LIKE :kw OR m.member_fullname LIKE :kw )
                    ORDER BY p.post_created_at DESC";

            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([
                ':cid' => $communityId,
                ':kw'  => "%{$keyword}%"
            ]);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // log error if needed
        return [];
    }
}




   
    // show all posts
    public function view_posts($postComId){
        try{
            $sql = "SELECT * FROM posts JOIN communities ON post_community_id=community_id JOIN members ON post_member_id=member_id WHERE post_community_id=? AND post_status='active' ORDER BY post_created_at DESC";
            $stmt= $this->dbconn->prepare($sql);
            $stmt->execute([$postComId]);
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $posts;
      }
      catch(PDOException $e){
        //echo $e->getMessage(); die();
        return false;
      }
    }


   
    // add post to the database, by which member id and to which community id
    public function create_post($postContent, $memberId, $communityId){
        try{
            $sql = "INSERT INTO posts(post_content, post_member_id, post_community_id) VALUES(?, ?, ?)";
            $stmt= $this->dbconn->prepare($sql);
            $stmt->execute([$postContent, $memberId, $communityId]);
            $postid = $this->dbconn->lastInsertId();
            return $postid;
      }
      catch(PDOException $e){
        //echo $e->getMessage(); die();
        return false;
      }
    }

  
    // delete post from the database
    public function delete_post($post_id){
        try {
            $sql = "DELETE FROM posts WHERE post_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$post_id]);

            // Check how many rows were deleted
            $rows = $stmt->rowCount();
            return $rows > 0; // true if at least one row deleted
        } catch (PDOException $e) {
            // echo $e->getMessage());
            return false;
        }
    }

    
    //show posts relating to current community
    public function display_post_in_community($memberId, $communityId){
        try{
            $sql = "SELECT * FROM community JOIN post ON member_id=post_member_id WHERE member_id=? AND community_id=?";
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

    public function getPostById(int $postId): ?array {
    $sql = "SELECT post_id, post_content, post_created_at,
                   post_member_id, member_fullname
            FROM posts
            JOIN members ON post_member_id = member_id
            WHERE post_id = ?";
    
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$postId]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    return $post ?: null; // return null if not found
}


public function getPosts() {
  try {
      $sql = "SELECT post_id, post_content, post_created_at,
                    member_username, member_avatar_url
              FROM posts
              JOIN members ON post_member_id = member_id
              ORDER BY post_created_at DESC";

      $stmt = $this->dbconn->prepare($sql);
      $stmt->execute();
      $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
      return $posts;

  } catch (PDOException $e) {
      return false;
  }
    
}





 

}

// $po = new Post;

// echo "<pre>";
// print_r($po->search_posts_in_this_community(1, '%rg%'));
// echo "</pre>";



