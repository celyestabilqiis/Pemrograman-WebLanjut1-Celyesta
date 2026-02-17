<?php
require_once "User.php";

class Admin extends User {

    public function getRole() {
        return "Admin";
    }

    // Method khusus Admin
    public function manageUser() {
        return "Admin dapat mengelola user";
    }
}
?>
