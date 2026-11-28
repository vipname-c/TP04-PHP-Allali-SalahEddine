<?php
// Partie 1 – Visibilité et encapsulation : la classe Personne

class Personne {
    // ----- Attributs publics -----
    public string $nom;                           // accessible partout
    public string $prenom;                        // accessible partout
    // ----- Attributs privés -----
    private string $dateNaissance;                // format "AAAA-MM-JJ" ; visible seulement dans la classe
    private string $villeNaissance;               // privé
    private string $cin;                          // privé : donnée sensible

    // ----- Constructeur -----
    public function __construct(
        string $nom,                              // nom reçu
        string $prenom,                           // prénom reçu
        string $dateNaissance,                    // date de naissance reçue
        string $villeNaissance,                   // ville reçue
        string $cin                               // CIN reçu
    ) {
        $this->nom = $nom;                        // copie le paramètre dans l'attribut
        $this->prenom = $prenom;                  // idem
        $this->dateNaissance = $dateNaissance;    // idem
        $this->villeNaissance = $villeNaissance;  // idem
        $this->cin = $cin;                        // idem
    }

    // ----- Méthode publique -----
    public function getName(): string {
        return $this->prenom . " " . $this->nom;  // « Prénom Nom »
    }

    // ----- Méthode privée -----
    private function getAge(): int {
        $naissance = new DateTime($this->dateNaissance);   // objet date de naissance
        $aujourdhui = new DateTime();                      // date du jour
        return $naissance->diff($aujourdhui)->y;           // diff() -> intervalle ; ->y = années complètes
    }

    // Ajout pour illustrer la question 1.3 : une méthode publique peut utiliser la méthode privée
    public function estMajeur(): bool {
        return $this->getAge() >= 18;             // getAge() est appelée DEPUIS la classe : autorisé
    }
}

$p = new Personne("Hachimi", "Sara", "2000-05-14", "Marrakech", "EE123456");   // création de l'objet
echo $p->getName() . PHP_EOL;                    // Sara Hachimi
echo $p->nom . PHP_EOL;                          // Hachimi (propriété publique)
echo "Majeure ? " . ($p->estMajeur() ? "Oui" : "Non") . PHP_EOL;   // utilise getAge() en interne

// ----- Expérimentation : chaque ligne lève une erreur, on l'attrape pour afficher le message -----
try { echo $p->cin; }                             // accès à une propriété privée
catch (Error $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }

try { echo $p->dateNaissance; }                   // idem
catch (Error $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }

try { echo $p->getAge(); }                        // appel d'une méthode privée depuis l'extérieur
catch (Error $e) { echo "Erreur : " . $e->getMessage() . PHP_EOL; }
