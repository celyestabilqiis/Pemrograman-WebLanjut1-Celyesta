<?php
abstract class User {
    protected $username;
    private $password; // Encapsulation (private)

    public function __construct($username, $password) {
        $this->username = $username;
        $this->setPassword($password);
    }

    // Setter & Getter (Encapsulation)
    public function setPassword($password) {
        $this->password = $password;
    }

    public function getPassword() {
        return $this->password;
    }

    // Method login memanggil polymorphism getRole()
    public function login() {
        return "Login sebagai " . $this->getRole() . " dengan username " . $this->username;
    }

    // Abstract method (Abstraction)
    abstract public function getRole();
}
?>
