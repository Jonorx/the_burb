<?php

require_once "Db.php";



class Event extends Db{

    private $dbconn;

    public function __construct(){
        $this->dbconn = $this->connect();
    }

    public function see_all_events($comID){
        try{
            $sql = "SELECT * FROM events e JOIN communities c ON e.community_id=c.community_id WHERE c.community_id=?";
            $stmt= $this->dbconn->prepare($sql);
            $stmt->execute([$comID]);
            $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $events;
      }
      catch(PDOException $e){
       // echo $e->getMessage(); die();
        return false;
      }
    }

    public function getEventById(int $eventId): ?array {
    $sql = "SELECT * FROM events WHERE event_id = ?";
    $stmt = $this->dbconn->prepare($sql);
    $stmt->execute([$eventId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function registerForEvent(int $eventId, int $userId): bool {
        try {
            $sql = "INSERT INTO event_registrations (event_id, member_id) VALUES (?, ?)";
            $stmt = $this->dbconn->prepare($sql);
            return $stmt->execute([$eventId, $userId]);
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function isUserRegistered(int $eventId, int $userId): bool {
        $sql = "SELECT registration_id FROM event_registrations WHERE event_id = ? AND member_id = ?";
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$eventId, $userId]);
        return (bool)$stmt->fetch();
    }


  public function getAllEvents($id) {
    try {
        $sql = "SELECT * FROM events 
                WHERE community_id = ?
                AND event_date >= CURDATE() AND event_status='active'
                ORDER BY event_date ASC";

        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        return false;
    }
}



    







   
   




}







?>
