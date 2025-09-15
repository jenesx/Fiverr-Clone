<?php

class Freelancer {
    public $id;
    public $name;

    public function __construct($id, $name) {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getById($conn, $id) {
        $sql = "SELECT * FROM freelancers WHERE freelancer_id = " . intval($id);
        $res = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($res)) {
            return new Freelancer($row['freelancer_id'], $row['freelancer_name']);
        }
        return null;
    }
}
