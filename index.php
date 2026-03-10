<?php

$classe = [
    ['nom' => 'Malak', 'email' => 'malak@gmail.com', 'notes' => [14, 16, 12]],
    ['nom' => 'Sami', 'email' => 'sami@ensam-casa.ma', 'notes' => [9, 11, 8]],
    ['nom' => 'Amal', 'email' => 'amal@gmail.com', 'notes' => [18, 17, 19]],
    ['nom' => 'Farid', 'email' => 'farid@gmail.com', 'notes' => [10, 10, 12]]
];

// 1. Fonction pour calculer la moyenne
function moyenne($notes) {
    if (count($notes) == 0) return 0;
    return array_sum($notes) / count($notes);
}

// 2. Fonction pour vérifier l'admission
function estAdmis($moy) {
    return $moy >= 10;
}

// Variables pour les statistiques globales (Question 4)
$sommeMoyennesClasse = 0;
$toutesLesMoyennes = []; // Pour trouver le meilleur étudiant

// 3. Parcours de la classe et affichage
echo "Liste des étudiants :\n";
echo "--------------------\n";

foreach ($classe as $etudiant) {
    $moyEtu = moyenne($etudiant['notes']);
    $toutesLesMoyennes[] = $moyEtu; // Stockage pour calculs futurs
    $sommeMoyennesClasse += $moyEtu;
    
    $nomMaj = strtoupper($etudiant['nom']);
    $moyFormattee = number_format($moyEtu, 2);
    $statut = estAdmis($moyEtu) ? "Admis" : "Ajourné";
    
    echo "NOM : $nomMaj | Email : {$etudiant['email']} | Moyenne : $moyFormattee | Statut : $statut\n";
}

echo "\n--------------------\n";

// 4. Affichage des statistiques finales
// Moyenne générale
$moyenneGenerale = $sommeMoyennesClasse / count($classe);
echo "Moyenne générale de la classe : " . number_format($moyenneGenerale, 2) . "\n";

// Meilleur étudiant
$meilleureNote = max($toutesLesMoyennes);
$indexMeilleur = array_search($meilleureNote, $toutesLesMoyennes);
$nomMeilleur = $classe[$indexMeilleur]['nom'];

echo "Meilleur étudiant : $nomMeilleur (Moyenne : " . number_format($meilleureNote, 2) . ")\n";






?> 

