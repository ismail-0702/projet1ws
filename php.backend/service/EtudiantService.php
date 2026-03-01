<?php 
include_once '../classes/Etudiant.php'; 
include_once '../connexion/connexion.php'; 
include_once '../dao/IDao.php'; 

// La classe DOIT implémenter toutes les méthodes de IDao
class EtudiantService implements IDao { 
    private $connexion; 

    function __construct() { 
        $this->connexion = new connexion(); 
    } 

    public function create($o) { 
        $query = "INSERT INTO Etudiant (nom, prenom, ville, sexe) VALUES (:nom, :prenom, :ville, :sexe)"; 
        $stmt = $this->connexion->getConnexion()->prepare($query); 
        $stmt->execute([ 
            ':nom' => $o->getNom(), 
            ':prenom' => $o->getPrenom(), 
            ':ville' => $o->getVille(), 
            ':sexe' => $o->getSexe() 
        ]); 
    } 

    // --- MÉTHODES MANQUANTES À AJOUTER POUR RÉPARER L'ERREUR ---

    public function update($o) {
        // Tu peux laisser vide ou implémenter plus tard
        $query = "UPDATE Etudiant SET nom = :nom, prenom = :prenom, ville = :ville, sexe = :sexe WHERE id = :id";
        // ... code de mise à jour
    }

    public function delete($o) {
        // Tu peux laisser vide pour l'instant
    }

    public function findById($id) {
        // Tu peux laisser vide pour l'instant
    }

    public function findAll() {
        // Souvent utilisé pour retourner des objets, contrairement à findAllApi
        $req = $this->connexion->getConnexion()->query("SELECT * FROM Etudiant"); 
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- TA MÉTHODE SPÉCIFIQUE ---

    public function findAllApi() { 
        $req = $this->connexion->getConnexion()->query("SELECT * FROM Etudiant"); 
        return $req->fetchAll(PDO::FETCH_ASSOC); 
    } 
} 
?>