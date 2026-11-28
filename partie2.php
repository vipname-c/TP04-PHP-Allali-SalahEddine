<?php
// Partie 2 – Constructeurs et destructeur

// ===== 2.1 Constructeur avec valeurs par défaut =====
class Voiture {
    public string $couleur;                       // propriété typée
    public int $vitesse;                          // propriété typée

    public function __construct(string $couleur = "Blanche", int $vitesse = 0) {   // valeurs par défaut
        $this->couleur = $couleur;                // initialise la couleur
        $this->vitesse = $vitesse;                // initialise la vitesse
    }

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h" . PHP_EOL;
    }
}

$v1 = new Voiture();                              // valeurs par défaut : Blanche, 0
$v2 = new Voiture("Rouge", 50);                   // valeurs personnalisées
$v1->afficher();
$v2->afficher();

// 2.1.a
(new Voiture("Noire"))->afficher();               // couleur « Noire », vitesse par défaut 0
(new Voiture(120))->afficher();                   // 120 va dans le 1er paramètre (couleur) : converti en "120" (mode faible)
// Avec declare(strict_types=1); en haut du fichier, cette ligne lèverait une TypeError.

// ===== 2.1.b Promotion de propriétés (PHP 8) =====
class VoiturePromue {
    public function __construct(
        public string $couleur = "Blanche",       // déclare ET initialise la propriété
        public int $vitesse = 0                   // idem
    ) {}                                          // corps vide : tout est fait dans la signature
}
$vp = new VoiturePromue("Verte", 80);             // fonctionne comme avant
echo "Promue : {$vp->couleur} / {$vp->vitesse}" . PHP_EOL;

// ===== 2.2 Le piège des deux constructeurs =====
// Écrire deux __construct dans la même classe provoque :
//   Fatal error: Cannot redeclare Personne::__construct()
// PHP n'a pas de surcharge par signature : un nom de méthode = une seule définition.

// 2.2.b Solution : UN constructeur avec valeurs par défaut
class Personne {
    public string $nom;
    public string $prenom;

    public function __construct(string $nom = "", string $prenom = "") {   // tous les paramètres sont facultatifs
        $this->nom = $nom;                        // "" si création « vide »
        $this->prenom = $prenom;                  // idem
        echo "Création " . __CLASS__ . PHP_EOL;   // __CLASS__ = nom de la classe courante
    }

    // 2.2.c Méthode statique de fabrique (named constructor)
    public static function depuisTableau(array $data): static {
        return new static($data['nom'] ?? "", $data['prenom'] ?? "");   // ?? : valeur par défaut si la clé manque
    }

    // 2.3.d Destructeur
    public function __destruct() {
        echo "Détruire " . __CLASS__ . PHP_EOL;  // appelé quand l'objet disparaît
    }
}

$vide = new Personne();                           // création « vide »
$sara = new Personne("Hachimi", "Sara");          // création avec informations
$omar = Personne::depuisTableau(['nom' => 'Alami', 'prenom' => 'Omar']);   // via la fabrique
unset($vide);                                     // déclenche __destruct() tout de suite

// ===== 2.3 Le destructeur =====
class VoitureDestructeur {
    public function __construct(public string $couleur) {
        echo "Voiture {$this->couleur} créée." . PHP_EOL;
    }
    public function __destruct() {
        echo "Voiture {$this->couleur} détruite." . PHP_EOL;
    }
}

$maVoiture = new VoitureDestructeur("Blanche");   // « créée »
unset($maVoiture);                                // « détruite » (2.3.a : créée, détruite, puis Fin du script)
echo "Fin du script." . PHP_EOL;
// 2.3.b : sans unset, l'ordre devient : créée, Fin du script., détruite (destruction à la fin du script).

// 2.3.c : deux objets sans unset -> observez l'ordre de destruction à la fin de l'exécution
$a = new VoitureDestructeur("A");
$b = new VoitureDestructeur("B");
