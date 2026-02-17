<?php
require_once "User.php";

class Member extends User {

    public function getRole() {
        return "Member";
    }

    // Method khusus Member
    public function viewProfile() {
        return "Member melihat profil";
    }
}
?>
