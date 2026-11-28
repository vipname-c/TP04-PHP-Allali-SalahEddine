<?php
// Partie 5 – Sérialisation : __serialize et __unserialize

class Utilisateur {
    public string $nom;
    public int $age;
    private string $motDePasse;

    public function __construct(string $nom, int $age, string $motDePasse) {
        $this->nom = $nom;
        $this->age = $age;
        $this->motDePasse = $motDePasse;
    }

    public function __serialize(): array {        // choisit les données à sérialiser
        return [
            'nom' => $this->nom,                  // on garde le nom
            'age' => $this->age,                  // on garde l'âge
            // $motDePasse est volontairement exclu pour des raisons de sécurité
        ];
    }

    public function __unserialize(array $data): void {   // reconstruit l'objet
        $this->nom = $data['nom'];                // restaure le nom
        $this->age = $data['age'];                // restaure l'âge
        $this->motDePasse = "";                   // le mot de passe n'a pas été sauvegardé
    }
}

$u = new Utilisateur("Alice", 25, "secret123");
$serialise = serialize($u);                       // objet -> chaîne
echo "Sérialisé : $serialise" . PHP_EOL;          // 5.1 : pas de mot de passe dans la chaîne
$restaure = unserialize($serialise);              // chaîne -> objet
var_dump($restaure);                              // 5.3 : motDePasse vaut ""

// 5.2 : même classe SANS __serialize() (comme si on l'avait mis en commentaire)
class UtilisateurSansProtection {
    public string $nom = "Alice";
    public int $age = 25;
    private string $motDePasse = "secret123";
}
$brut = serialize(new UtilisateurSansProtection());
echo "Sans __serialize : " . str_replace("\0", "\\0", $brut) . PHP_EOL;   // le mot de passe apparaît en clair !

// 5.4 : alternative sûre pour échanger des données
$json = json_encode(['nom' => 'Alice', 'age' => 25]);    // données simples -> texte JSON
echo "JSON : $json" . PHP_EOL;
var_dump(json_decode($json, true));               // JSON -> tableau (aucun objet n'est instancié)
