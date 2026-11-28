<?php
// Partie 7 – Le compte bancaire

/* Problèmes du code à déboguer :
 *  1. Syntaxe : "$this->montant 1 * ..." -> il manque l'opérateur « + » (7.1).
 *  2. Formule fausse : montant * (montant + ...) ; il faut montant * (1 + taux / 100) (7.2).
 *  3. Ordre des paramètres (interet, montant) incohérent avec l'énoncé (montant, intérêt) :
 *     new Compte(400, 10) et new Compte(10, 400) compilent tous les deux -> erreur silencieuse (7.3).
 *  4. Aucun type (float) ni type de retour ; affichage identique pour les 2 comptes (7.4).
 */

class Compte {
    public function __construct(
        private float $montant,                   // montant initial (en DH)
        private float $interet                    // intérêt annuel en %
    ) {}                                          // promotion de propriétés : attributs privés

    public function get_montant(): float {        // accesseur du montant
        return $this->montant;
    }

    public function un_an(): void {               // applique un an d'intérêt
        $this->montant = $this->montant * (1 + $this->interet / 100);   // montant × (1 + t/100)
    }
}

$c1 = new Compte(400, 10);                        // 400 DH à 10 %
$c2 = new Compte(2500, 5);                        // 2 500 DH à 5 %

for ($i = 1; $i <= 10; $i++) {                    // 10 années
    $c1->un_an();                                 // un an de plus pour le compte 1
    $c2->un_an();                                 // un an de plus pour le compte 2
}

echo "Compte 1 (400 DH à 10 %) après 10 ans : "
   . number_format($c1->get_montant(), 2, ',', ' ') . " DH" . PHP_EOL;   // ≈ 1 037,50 DH
echo "Compte 2 (2 500 DH à 5 %) après 10 ans : "
   . number_format($c2->get_montant(), 2, ',', ' ') . " DH" . PHP_EOL;   // ≈ 4 072,24 DH
