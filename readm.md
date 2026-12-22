# META Admin — SQL Injection & XSS Security Workshop

## 1. Présentation du projet

Ce projet a été réalisé dans le cadre d'un atelier de cybersécurité utilisant PHP et MySQL.

L'objectif est de comprendre deux vulnérabilités courantes dans les applications web :

- **SQL Injection (SQLi)**
- **Cross-Site Scripting (XSS)**

Nous avons commencé par reproduire ces attaques dans un environnement local, puis nous avons appliqué plusieurs mécanismes de protection pour sécuriser l'application.

L'application META Admin contient une page de connexion et un tableau de bord permettant d'afficher les informations des employés.

> **Important :** Ce projet est uniquement destiné à l'apprentissage et aux tests de sécurité dans un environnement local, avec des données fictives.

---

## 2. Technologies utilisées

- PHP
- MySQL
- PDO
- HTML
- Tailwind CSS
- JavaScript
- Browser DevTools

---

## 3. SQL Injection (SQLi)

### Qu'est-ce que SQL Injection ?

SQL Injection est une vulnérabilité qui permet à un attaquant d'injecter du code SQL malveillant dans une requête SQL construite avec des données utilisateur non sécurisées.

Cela peut permettre de contourner une authentification, consulter des données ou modifier la base de données.

### Démonstration de la vulnérabilité

Dans notre application, nous avons initialement utilisé une requête SQL construite par concaténation :

```php
$sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";

$result = $pdo->query($sql);
```

Cette méthode est dangereuse parce que les données saisies par l'utilisateur sont directement intégrées dans la requête SQL.

### Payload utilisé

Dans le champ Email :

```sql
' OR '1'='1' -- 
```

Dans le champ Password :

```text
anything
```

### Pourquoi cette attaque fonctionne ?

- L'apostrophe ferme la chaîne de caractères SQL.
- `OR '1'='1'` ajoute une condition toujours vraie.
- `--` permet de commenter la partie restante de la requête SQL.

L'attaquant peut ainsi contourner la vérification normale des identifiants.

### Correction : Prepared Statements

Pour corriger cette vulnérabilité, nous avons utilisé les requêtes préparées avec PDO.

```php
$sql = "SELECT * FROM users WHERE email = :email AND password = :password";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "email" => $email,
    "password" => $password
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
```

**Pourquoi cette solution fonctionne ?**

Les paramètres sont transmis séparément de la requête SQL. Les valeurs saisies sont donc traitées comme des données et non comme du code SQL.

Le payload SQL Injection ne peut plus modifier la structure de la requête.

---

## 4. Cross-Site Scripting (XSS)

### Qu'est-ce que XSS ?

Cross-Site Scripting est une vulnérabilité qui permet d'injecter du code JavaScript malveillant dans une page web.

Ce code peut être exécuté dans le navigateur d'un utilisateur qui consulte la page vulnérable.

### Démonstration de la vulnérabilité

Nous avons utilisé une entrée utilisateur (Input ou paramètre URL) affichée dans la page sans échappement.

Exemple de code vulnérable :

```php
echo $_GET["search"];
```

### Payload utilisé

```html
<script>alert('XSS')</script>
```

Sans protection, le navigateur interprète la balise `<script>` et exécute le JavaScript injecté.

### Les principaux types de XSS

- **Reflected XSS :** le contenu malveillant provient d'une requête et est immédiatement renvoyé dans la réponse HTML.
- **Stored XSS :** le contenu malveillant est enregistré dans la base de données puis affiché à d'autres utilisateurs.
- **DOM-based XSS :** le JavaScript côté client manipule des données non fiables et les injecte dans le DOM de manière dangereuse.

### Correction : htmlspecialchars()

Pour protéger l'affichage des données utilisateur, nous utilisons :

```php
htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

Exemple :

```php
<?= htmlspecialchars($user["name"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
```

Cette fonction transforme les caractères spéciaux HTML en entités HTML.

Le navigateur affiche alors le contenu comme du texte au lieu de l'interpréter comme du HTML ou du JavaScript.

**Important :** Il n'est pas nécessaire de supprimer systématiquement le contenu HTML de la base de données. L'échappement doit être effectué au moment de l'affichage, selon le contexte.

---

## 5. Validation des données avec filter_var()

La validation permet de vérifier que les données reçues respectent le format attendu avant de les traiter.

Nous utilisons notamment :

```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?error=1");
    exit;
}
```

`FILTER_VALIDATE_EMAIL` vérifie si une adresse respecte le format d'un email.

- Si l'adresse est valide, la fonction retourne la valeur originale.
- Si l'adresse est invalide, elle retourne `false`.

**À retenir :** La validation améliore la qualité des données, mais ne remplace ni les requêtes préparées ni l'échappement HTML.

---

## 6. Content Security Policy (CSP)

### Qu'est-ce que CSP ?

Content Security Policy est un mécanisme de sécurité qui permet de définir les sources autorisées pour charger et exécuter les ressources d'une page web.

Le navigateur applique ces règles et bloque les ressources qui ne respectent pas la politique définie.

### Configuration utilisée

```php
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
```

### Explication des directives

| Directive | Rôle |
|---|---|
| `default-src 'self'` | Autorise par défaut les ressources provenant du même site. |
| `script-src 'self'` | Autorise les scripts provenant du même site. |
| `style-src 'self'` | Autorise les feuilles de style du même site. |
| `img-src 'self' data:` | Autorise les images du site et les Data URLs. |
| `object-src 'none'` | Bloque les ressources de type object. |
| `base-uri 'self'` | Limite les URLs de base au même site. |
| `form-action 'self'` | Limite les destinations des formulaires au même site. |
| `frame-ancestors 'none'` | Interdit l'intégration du site dans une iframe. |

### Test de la CSP

Nous avons ajouté temporairement un script JavaScript directement dans le HTML :

```html
<script>
    alert("CSP Test");
</script>
```

Le navigateur a bloqué son exécution et affiché une erreur dans la Console des DevTools :

```text
Executing inline script violates the following
Content Security Policy directive 'script-src 'self''.
The action has been blocked.
```

Ce résultat confirme que la politique CSP bloque les scripts inline non autorisés.

---

## 7. Résumé des protections

| Vulnérabilité / Risque | Protection |
|---|---|
| SQL Injection | PDO Prepared Statements |
| XSS | `htmlspecialchars()` |
| Données avec format invalide | `filter_var()` |
| Exécution de scripts non autorisés | Content Security Policy |

Chaque mécanisme possède un rôle différent. Il est important de les combiner pour renforcer la sécurité de l'application.

---

## 8. Installation et exécution

### Prérequis

- PHP installé
- MySQL installé
- Une base de données MySQL locale

### Étapes

1. Cloner le projet :

```bash
git clone <repository-url>
```

2. Créer la base de données `meta_admin`.

3. Importer le script SQL contenant la structure et les données de test.

4. Configurer les informations de connexion dans `database.php` :

```php
$host = "localhost";
$dbname = "meta_admin";
$username = "root";
$password = "";
```

5. Démarrer le serveur PHP depuis le dossier du projet :

```bash
php -S localhost:8000
```

6. Ouvrir l'application :

```text
http://localhost:8000
```

---

## 9. Conclusion

Cet atelier nous a permis de comprendre comment certaines vulnérabilités web peuvent être exploitées et comment les corriger.

Nous avons appris à :

- Identifier une requête SQL vulnérable.
- Reproduire une attaque SQL Injection.
- Sécuriser les requêtes avec PDO.
- Comprendre et tester les attaques XSS.
- Échapper les données avec `htmlspecialchars()`.
- Valider les données avec `filter_var()`.
- Configurer une politique CSP et vérifier son fonctionnement dans le navigateur.

**La sécurité d'une application web repose sur plusieurs couches de protection complémentaires, et non sur une seule fonction.**

---

## 10. Avertissement

Ce projet est un exercice pédagogique. Les attaques doivent être testées uniquement sur des applications locales ou des environnements pour lesquels vous disposez d'une autorisation explicite.

Pour une application en production, il faut également utiliser des mots de passe hachés avec `password_hash()` et vérifiés avec `password_verify()`, configurer correctement les sessions et appliquer les bonnes pratiques de sécurité supplémentaires.
