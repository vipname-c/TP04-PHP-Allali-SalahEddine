<?php
// Partie 3 – Surcharge de propriétés : __get, __set, __isset, __unset

class Personne {
    private string $nom = "";                     // tout est privé
    private string $prenom = "";
    private string $dateNaissance = "";

    public function __set(string $name, mixed $value): void {   // appelée par $obj->prop = valeur
        if (!property_exists($this, $name)) {                   // la propriété existe-t-elle dans la classe ?
            echo "Propriété $name inexistante" . PHP_EOL;       // sinon message et on s'arrête
            return;
        }
        // 3.4 Validation : le nom ne doit pas être vide et doit avoir au moins 2 caractères
        if ($name === 'nom' && strlen(trim((string) $value)) < 2) {
            throw new InvalidArgumentException("Le nom doit contenir au moins 2 caractères.");
        }
        $this->$name = $value;                    // écriture dynamique : $this->nom, $this->prenom...
    }

    public function __get(string $name): mixed {  // appelée par echo $obj->prop
        return property_exists($this, $name) ? $this->$name : null;   // valeur, ou null si inexistante
    }

    public function __isset(string $name): bool { // appelée par isset() / empty()
        return property_exists($this, $name) && $this->$name !== "";  // « défini » = existe ET non vide
    }

    public function __unset(string $name): void { // appelée par unset($obj->prop)
        if (property_exists($this, $name)) {      // seulement si elle existe
            $this->$name = "";                    // on remet à la chaîne vide
        }
    }
}

$p = new Personne();                              // objet avec propriétés vides
$p->nom = "Hachimi";                              // -> __set
echo $p->nom . PHP_EOL;                           // -> __get : Hachimi
var_dump(isset($p->nom));                         // -> __isset : bool(true)
unset($p->nom);                                   // -> __unset
var_dump(isset($p->nom));                         // bool(false) : nom vaut ""
$p->telephone = "0600000000";                     // propriété inexistante : « Propriété telephone inexistante »

try {
    $p->nom = "X";                                // 1 seul caractère : refusé
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;   // message de la validation
}
