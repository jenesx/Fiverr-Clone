<?php

class Offer {
    public $id;
    public $proposal_id;
    public $client_id;
    public $offer_text;
    public $created_at;

    public function __construct($id, $proposal_id, $client_id, $offer_text, $created_at) {
        $this->id = $id;
        $this->proposal_id = $proposal_id;
        $this->client_id = $client_id;
        $this->offer_text = $offer_text;
        $this->created_at = $created_at;
    }

    public static function exists($conn, $proposal_id, $client_id) {
        $sql = "
            SELECT * FROM offers
            WHERE proposal_id = " . intval($proposal_id) . "
              AND client_id = " . intval($client_id) . "
            LIMIT 1
        ";
        $res = mysqli_query($conn, $sql);
        return mysqli_num_rows($res) > 0;
    }

    public static function create($conn, $proposal_id, $client_id, $offer_text) {
        $offer_text_safe = mysqli_real_escape_string($conn, $offer_text);
        $sql = "
            INSERT INTO offers (proposal_id, client_id, offer_text)
            VALUES (" . intval($proposal_id) . ", " . intval($client_id) . ", '$offer_text_safe')
        ";
        return mysqli_query($conn, $sql);
    }

    public static function getByClient($conn, $client_id) {
        $sql = "
            SELECT o.*, p.proposal_title, f.freelancer_name
            FROM offers o
            JOIN proposals p ON o.proposal_id = p.proposal_id
            JOIN freelancers f ON p.freelancer_id = f.freelancer_id
            WHERE o.client_id = " . intval($client_id) . "
            ORDER BY o.created_at DESC
        ";
        $res = mysqli_query($conn, $sql);
        $offers = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $offers[] = new Offer($row['offer_id'], $row['proposal_id'], $row['client_id'], $row['offer_text'], $row['created_at']);
        }
        return $offers;
    }

    public static function getByFreelancer($conn, $freelancer_id) {
        $sql = "
            SELECT o.*, p.proposal_title, c.client_name
            FROM offers o
            JOIN proposals p ON o.proposal_id = p.proposal_id
            JOIN clients c ON o.client_id = c.client_id
            WHERE p.freelancer_id = " . intval($freelancer_id) . "
            ORDER BY o.created_at DESC
        ";
        $res = mysqli_query($conn, $sql);
        $offers = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $offers[] = new Offer($row['offer_id'], $row['proposal_id'], $row['client_id'], $row['offer_text'], $row['created_at']);
        }
        return $offers;
    }
}
