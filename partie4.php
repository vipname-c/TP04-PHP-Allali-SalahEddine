<?php
// Partie 4 – Représentation textuelle : __toString

class Personne {
    public string $nom;
    public string $prenom;
    private string $dateNaissance;

    public function __construct(string $nom, string $prenom, string $dateNaissance) {
        $this->nom = $nom;                        // initialisations classiques
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
    }

    private function getAge(): int {              // méthode privée (utilisée seulement en interne)
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;   // âge en années
    }

    public function __toString(): string {        // appelée quand l'objet est traité comme une chaîne
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";   // Prénom Nom (âge ans)
    }
}

$p = new Personne("Hachimi", "Sara", "2000-05-14");
echo $p . PHP_EOL;                                // -> __toString, ex. : Sara Hachimi (26 ans)
echo "Bonjour $p" . PHP_EOL;                      // marche aussi dans une chaîne interpolée

// 4.2 : __toString() qui ne retourne pas une chaîne
class MauvaisEntier {
    public function __toString(): string { return 42; }          // un entier
}
class MauvaisTableau {
    public function __toString(): string { return [1, 2]; }      // un tableau
}

try { echo new MauvaisEntier() . PHP_EOL; }       // mode faible : 42 est converti en "42"
catch (TypeError $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }   // (TypeError si strict_types=1)

try { echo new MauvaisTableau() . PHP_EOL; }      // un tableau ne peut pas devenir une chaîne
catch (TypeError $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }
