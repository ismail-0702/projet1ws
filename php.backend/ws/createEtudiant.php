<?php 
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    include_once '../service/EtudiantService.php'; 
    include_once '../classes/Etudiant.php';

    // 1. Tenter de récupérer le JSON (Postman)
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // 2. Si le JSON est vide, on prend les données du $_POST classique (Android Volley)
    if (!$data) {
        $data = $_POST;
    }

    // 3. Vérification si on a des données
    if (!empty($data)) {
        $es = new EtudiantService(); 
        
        $nom    = $data['nom'] ?? '';
        $prenom = $data['prenom'] ?? '';
        $ville  = $data['ville'] ?? '';
        $sexe   = $data['sexe'] ?? '';

        if ($nom != '' && $prenom != '') {
            $etudiant = new Etudiant(0, $nom, $prenom, $ville, $sexe);
            $es->create($etudiant); 
            
            // Renvoie la liste mise à jour pour que GSON puisse la lire en Java
            echo json_encode($es->findAllApi()); 
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Nom ou Prenom manquant"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Aucune donnee recue"]);
    }
}
?>