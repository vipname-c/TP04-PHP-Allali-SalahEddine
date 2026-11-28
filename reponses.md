# Réponses – TP 4 POO en PHP

> Les messages d'erreur ci-dessous sont ceux de PHP 8.1+ ; relancez les fichiers pour comparer avec votre version.

## Partie 0
- **0.3** Non. La classe est un *modèle* : chaque objet possède **sa propre copie** des propriétés. `$v1->marque` vaut « Toyota » et `$v2->marque` vaut « Renault ».

## Partie 1
- **1.1** `getName()` et `$p->nom` fonctionnent (publics). Les trois autres lignes échouent :
  - `echo $p->cin;` → `Cannot access private property Personne::$cin`
  - `echo $p->dateNaissance;` → `Cannot access private property Personne::$dateNaissance`
  - `echo $p->getAge();` → `Call to private method Personne::getAge() from global scope`
- **1.2** Un `cin` public serait lisible **et modifiable** par n'importe quel code : fuite de données sensibles, aucune validation possible, impossible de changer plus tard la représentation interne sans casser les autres fichiers.
- **1.3** Non, elle n'est pas inutile : c'est une méthode **interne** (outil de la classe). Une autre méthode de la classe peut l'appeler, par exemple `estMajeur()` ou `__toString()`.
- **1.4** Non. Depuis l'extérieur, `protected` est aussi inaccessible (`Cannot access protected property Personne::$cin`). La différence n'apparaît que pour les classes **filles**.

## Partie 2
- **2.1.a** `new Voiture("Noire")` → couleur « Noire », vitesse 0 (valeur par défaut). `new Voiture(120)` → 120 est reçu par le **premier** paramètre (couleur) et converti en `"120"` en mode faible ; avec `declare(strict_types=1)` c'est une `TypeError`. On ne peut pas « sauter » un paramètre.
- **2.1.b** Avantage : moins de code répétitif (pas de déclaration + affectation séparées), donc moins d'oublis et de fautes de frappe.
- **2.2.a** Erreur fatale : `Cannot redeclare Personne::__construct()`. PHP n'a pas de surcharge par signature : un nom de méthode ne peut être défini qu'une fois par classe.
- **2.2.b** Un seul constructeur avec valeurs par défaut : `__construct(string $nom = "", string $prenom = "")`.
- **2.2.c** Une méthode statique de fabrique crée l'objet à partir d'autres données : `Personne::depuisTableau(['nom' => 'Alami', 'prenom' => 'Omar'])`. Elle donne un nom explicite à chaque façon de construire.
- **2.3.a** « Voiture Blanche créée. » → « Voiture Blanche détruite. » → « Fin du script. »
- **2.3.b** Sans `unset` : « créée » → « Fin du script. » → « détruite » (l'objet est détruit à la fin du script).
- **2.3.c** À la fin du script, PHP détruit les objets restants ; l'ordre **n'est pas garanti** par la documentation. À observer en exécutant `partie2.php` (notez ce que vous obtenez).
- **2.3.d** Voir `Personne::__destruct()` dans `partie2.php` : affiche « Détruire Personne ».

## Partie 3
- **3.1** Résultats attendus : `Hachimi`, `bool(true)`, `bool(false)`, « Propriété telephone inexistante ».
- **3.2** Sans `__set`, `$p->nom = "X"` sur une propriété privée provoque `Cannot access private property`. Avec `__set`, PHP appelle cette méthode à la place et c'est elle qui décide quoi faire.
- **3.3** Oui, un `__set` qui écrit tout sans contrôle **annule** l'encapsulation. Il faut valider dans `__set` (liste de propriétés autorisées, règles par propriété, exceptions) ou utiliser des setters dédiés.
- **3.4** Voir `partie3.php` : `strlen(trim($value)) < 2` → `InvalidArgumentException`.

## Partie 4
- **4.1** `getAge()` est appelée **depuis une méthode de la même classe** (`__toString()`). La visibilité `private` interdit seulement l'accès depuis l'extérieur de la classe.
- **4.2** Retourner un tableau lève une `TypeError`. Un entier est converti en chaîne en mode faible, mais lève aussi une `TypeError` avec `declare(strict_types=1)`. `__toString()` doit retourner une chaîne.
- **4.3** `__toString()` s'utilise directement avec `echo $obj`, dans une chaîne `"Bonjour $obj"`, avec `implode()` sur un tableau d'objets, dans des logs ou des messages d'erreur. `getName()` impose d'écrire l'appel à chaque fois.

## Partie 5
- **5.1** Non : la chaîne ne contient que `nom` et `age`, par exemple `O:11:"Utilisateur":2:{s:3:"nom";s:5:"Alice";s:3:"age";i:25;}`.
- **5.2** Sans `__serialize()`, **toutes** les propriétés (même privées) sont sérialisées, donc `secret123` apparaît en clair. Risque : fuite dans un fichier, une session ou un cookie.
- **5.3** `$motDePasse` vaut `""`. Dans une vraie application on ne stocke jamais le mot de passe : on conserve un **hash** (`password_hash`) en base et on redemande l'authentification.
- **5.4** `unserialize()` sur des données contrôlées par l'utilisateur permet la **PHP Object Injection** : l'attaquant fabrique un objet de n'importe quelle classe chargée et déclenche ses méthodes magiques (`__wakeup`, `__destruct`…), ce qui peut aller jusqu'à l'exécution de code. Alternative : `json_encode` / `json_decode` (données simples, aucun objet instancié), ou `unserialize($x, ['allowed_classes' => false])`.

## Partie 6
- **6.1.b** Non : `miauler()` n'existe que dans `Chat` → `Call to undefined method Chien::miauler()`.
- **6.2.a** Sans `parent::__construct($nom)`, `$nom` n'est jamais initialisé. L'appel à `presentation()` lève : `Typed property PersonneDemo::$nom must not be accessed before initialization`. Le constructeur du parent n'est pas appelé automatiquement.
- **6.2.b** `protected` permet aux classes filles de lire `$nom`. Avec `private`, `Etudiant` ne pourrait pas y accéder.
- **6.3.a** (1) `Cannot override final method Base::afficher()` ; (2) `Class SousOutil cannot extend final class Outil` ; (3) `Cannot modify readonly property Produit::$reference`.
- **6.3.b** `readonly` : identifiant, référence produit, date de création (ne doivent jamais changer). `final` : classe ou méthode critique (sécurité, calcul de montant) qu'on ne veut pas voir modifiée par héritage.
- **6.4.a** Appeler `$this->getAge()` (privée dans `Personne`) depuis `Etudiant` lève `Call to private method Personne::getAge() from scope Etudiant`. Il faut la déclarer **`protected`** (ou `public`).
- **6.4.b** `dateNaissance` est **privée** : elle appartient à `Personne` seulement, même si un `Etudiant` *est une* `Personne`. Depuis `Etudiant`, la lecture donne un avertissement `Undefined property`. L'enfant doit passer par une méthode `protected` ou `public` du parent.
- **6.4.c** Pas de duplication : si le format de `Personne::__toString()` change, `Etudiant` suit automatiquement.

## Partie 7
- **7.1** `$this->montant 1 * ...` : il manque l'opérateur `+` entre `$this->montant` et `1`.
- **7.2** `montant_après_un_an = montant × (1 + t / 100)`. Le code d'origine multipliait le montant par (montant + …), ce qui est faux.
- **7.3** Non : l'énoncé parle de « montant initial et intérêt », donc l'ordre doit être `(montant, intérêt)`. Avec l'ordre inversé, `new Compte(400, 10)` et `new Compte(10, 400)` compilent tous les deux, et l'erreur est silencieuse (mauvais résultats).
- **7.4** Voir `partie7.php` (types `float`, `: void`, `: float`, `number_format`). Résultats : **1 037,50 DH** et **4 072,24 DH**.

## Questions de synthèse
1. Une **classe** est un modèle (propriétés + méthodes) ; un **objet** est une instance concrète de ce modèle, créée avec `new`, avec ses propres valeurs.
2. Réutilisation du code (héritage), encapsulation/sécurité des données, code mieux organisé et plus facile à maintenir et à faire évoluer.
3. Pour masquer l'état interne, contrôler et valider les modifications, et pouvoir changer l'implémentation sans casser le code qui utilise la classe.
4. `private` : accessible **uniquement** dans la classe qui le déclare. `protected` : accessible dans la classe **et ses classes filles**.
5. Oui, les méthodes magiques (`__get`, `__set`, `__toString`…) doivent être `public` (sinon avertissement en PHP 8). Exceptions tolérées : `__construct`, `__destruct` et `__clone`, qui peuvent être `private` ou `protected` (constructeur privé pour un singleton ou une fabrique, par exemple).
