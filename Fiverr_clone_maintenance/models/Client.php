<?php

class Client {
    public $id;
    public $name;

    public function __construct($id, $name) {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getById($conn, $id) {
        $sql = "SELECT * FROM clients WHERE client_id = " . intval($id);
        $res = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($res)) {
            return new Client($row['client_id'], $row['client_name']);
        }
        return null;
    }
}
