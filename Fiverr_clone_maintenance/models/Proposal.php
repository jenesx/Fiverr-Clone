<?php

class Proposal {
    public $id;
    public $title;
    public $freelancer_id;

    public function __construct($id, $title, $freelancer_id) {
        $this->id = $id;
        $this->title = $title;
        $this->freelancer_id = $freelancer_id;
    }

    public static function getAll($conn) {
        $sql = "SELECT * FROM proposals";
        $res = mysqli_query($conn, $sql);
        $proposals = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $proposals[] = new Proposal($row['proposal_id'], $row['proposal_title'], $row['freelancer_id']);
        }
        return $proposals;
    }
    
    public static function getById($conn, $id) {
        $sql = "SELECT * FROM proposals WHERE proposal_id = " . intval($id);
        $res = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($res)) {
            return new Proposal($row['proposal_id'], $row['proposal_title'], $row['freelancer_id']);
        }
        return null;
    }
}
