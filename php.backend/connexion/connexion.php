<?php 
//classe connexion 
class connexion { 
    private $connexion; 
    public function __construct() { 
        try { 
            $this->connexion = new PDO("mysql:host=localhost;dbname=school;charset=utf8", "root", "");
            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
        }
        catch (PDOException $e) { 
            die('Erreur : ' . $e->getMessage()); 
        } 
    } 
    public function getConnexion() { return $this->connexion; } } 
?>