<?php 
function liste_categories(){
    $db = Flight::db();
    $resultat = $db->query('SELECT * FROM categorie');
    return $resultat->fetchAll();
}
