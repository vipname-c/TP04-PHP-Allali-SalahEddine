<?php
// Partie 6 – Héritage

// ===== 6.1 Animal / Chien / Chat =====
class Animal {
    public function manger(): void { echo "Je mange." . PHP_EOL; }
}
class Chien extends Animal {                      // Chien hérite d'Animal
    public function aboyer(): void { echo "Wouf !" . PHP_EOL; }
}
class Chat extends Animal {                       // 6.1.a
    public function miauler(): void { echo "Miaou !" . PHP_EOL; }
}
$c = new Chien();
$c->manger();                                     // héritée d'Animal
$c->aboyer();                                     // propre à Chien
try { $c->miauler(); }                            // 6.1.b : miauler() n'existe que dans Chat
catch (Error $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }

// ===== 6.2 parent:: et redéfinition =====
class PersonneDemo {
    public function __construct(protected string $nom) {}     // protected : visible dans les classes filles
    public function presentation(): string { return "Je suis " . $this->nom; }
}
class EtudiantDemo extends PersonneDemo {
    public function __construct(string $nom, private string $filiere) {
        parent::__construct($nom);                // initialise la partie « Personne »
    }
    public function presentation(): string {
        return parent::presentation() . ", étudiant en " . $this->filiere;   // réutilise la méthode du parent
    }
}
echo (new EtudiantDemo("Ahmed", "Informatique"))->presentation() . PHP_EOL;

// 6.2.a : même classe SANS l'appel à parent::__construct()
class EtudiantSansParent extends PersonneDemo {
    public function __construct(string $nom, private string $filiere) {}   // $nom du parent jamais initialisé
}
try { echo (new EtudiantSansParent("Ahmed", "Info"))->presentation() . PHP_EOL; }
catch (Error $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }       // propriété typée non initialisée

// ===== 6.3 final et readonly =====
class Base {
    final public function afficher(): void { echo "Méthode finale" . PHP_EOL; }   // ne peut pas être redéfinie
}
final class Outil { public const VERSION = "1.0"; }                           // ne peut pas être étendue
class Produit {
    public function __construct(public readonly string $reference) {}        // modifiable une seule fois (à l'init)
}
$p = new Produit("REF-001");
echo $p->reference . PHP_EOL;

// 6.3.a : les deux premières erreurs sont des erreurs de compilation : on les laisse en commentaire.
// (1) class Fille extends Base { public function afficher(): void {} }
//       -> Fatal error: Cannot override final method Base::afficher()
// (2) class SousOutil extends Outil {}
//       -> Fatal error: Class SousOutil cannot extend final class Outil
try { $p->reference = "REF-002"; }                // (3) modification d'une propriété readonly
catch (Error $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }

// ===== 6.4 Exercice principal : Etudiant extends Personne =====
class Personne {
    public string $nom;
    public string $prenom;
    private string $dateNaissance;                // privé : invisible dans les classes filles
    private string $villeNaissance;
    private string $cin;

    public function __construct(string $nom, string $prenom, string $dateNaissance, string $villeNaissance, string $cin) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin;
    }

    protected function getAge(): int {            // 6.4.a : protected pour être utilisable par les classes filles
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;
    }

    public function __toString(): string {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant extends Personne {
    private string $cne;                          // attribut privé propre à Etudiant

    public function __construct(
        string $nom, string $prenom, string $dateNaissance,
        string $villeNaissance, string $cin, string $cne      // paramètres de Personne + $cne
    ) {
        parent::__construct($nom, $prenom, $dateNaissance, $villeNaissance, $cin);   // partie « Personne »
        $this->cne = $cne;                        // partie propre à l'étudiant
    }

    public function getCne(): string {            // assesseur (getter)
        return $this->cne;
    }

    public function __toString(): string {
        return parent::__toString() . " - CNE : " . $this->getCne();   // réutilise le texte du parent
    }
}

$etudiants = [];                                  // tableau vide
$etudiants[] = new Etudiant("Hachimi", "Sara", "2004-05-14", "Marrakech", "EE123456", "R130456789");
$etudiants[] = new Etudiant("Alami", "Omar", "2003-11-02", "Casablanca", "BK654321", "D140987654");
$etudiants[] = new Etudiant("Bennani", "Youssef", "2004-01-20", "Rabat", "A112233", "J120112233");
$etudiants[] = new Etudiant("Idrissi", "Hajar", "2003-07-21", "Fès", "C445566", "K987654321");
$etudiants[] = new Etudiant("Ouardi", "Imane", "2004-09-01", "Agadir", "D778899", "M456789123");

foreach ($etudiants as $e) {                      // parcourt les 5 étudiants
    echo $e . PHP_EOL;                            // -> Etudiant::__toString()
}
