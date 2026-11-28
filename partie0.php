<?php
// Partie 0 – la première classe

class Voiture {                                   // déclaration de la classe (le « plan »)
    public $marque;                               // propriété publique : la marque
    public $couleur;                              // 0.2 : nouvelle propriété « couleur »

    public function setMarque($m) {               // méthode qui modifie la marque
        $this->marque = $m;                       // $this = l'objet qui appelle la méthode
    }

    public function setCouleur($c) {              // 0.2 : méthode qui modifie la couleur
        $this->couleur = $c;                      // on range la valeur dans l'objet courant
    }

    public function afficher() {                  // affiche l'état de l'objet
        echo "Marque : " . $this->marque          // lit la marque de l'objet courant
           . " | Couleur : " . $this->couleur     // 0.2 : affiche aussi la couleur
           . PHP_EOL;                             // fin de ligne (fonctionne en CLI et en navigateur source)
    }
}

$v1 = new Voiture();                              // crée le 1er objet (une instance)
$v1->setMarque("Toyota");                         // -> accède à une méthode de l'objet
$v1->setCouleur("Blanche");                       // couleur de $v1
$v1->afficher();                                  // Marque : Toyota | Couleur : Blanche

$v2 = new Voiture();                              // 0.1 : second objet, indépendant du premier
$v2->setMarque("Renault");                        // marque de $v2
$v2->setCouleur("Rouge");                         // couleur de $v2
$v2->afficher();                                  // Marque : Renault | Couleur : Rouge

// 0.3 : $v1 et $v2 partagent-ils la même valeur de $marque ?
echo "Même marque ? " . ($v1->marque === $v2->marque ? "Oui" : "Non") . PHP_EOL;   // affiche « Non »
// Réponse : non. La classe est un modèle ; chaque objet possède SA PROPRE copie des propriétés.
