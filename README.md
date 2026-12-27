## Lancement avec Docker Compose

```bash
docker compose up -d --build
```

- Application PHP : `http://localhost:8080`
- PhpMyAdmin : `http://localhost:8080`
- Mysql : `http://localhost:3306`

## Test des contraintes SQL

1. **Double inscription (`UNIQUE (user_id, course_id)`)** :
   - Requête : `INSERT INTO enrollments (user_id, course_id, progress) VALUES (2, 1, 50);`
   - Erreur MySQL : `ERROR 1062 (23000): Duplicate entry '2-1' for key 'enrollments.user_id'` — la contrainte `UNIQUE` empêche qu'un apprenant s'inscrive deux fois au même cours.

2. **Progression invalide (`CHECK (progress >= 0 AND progress <= 100)`)** :
   - Requête : `INSERT INTO enrollments (user_id, course_id, progress) VALUES (2, 6, 120);`
   - Erreur MySQL : `ERROR 3819 (HY000): Check constraint 'enrollments_chk_1' is violated.` — la contrainte `CHECK` refuse toute valeur hors de l'intervalle `0` à `100`.

## Protection contre les injections SQL

En saisissant `' OR '1'='1` dans le champ email de `login.php` ou dans l'URL `course.php?id=' OR '1'='1` :
- Les requêtes utilisent `prepare()` et `execute()` avec des paramètres nommés (`:email`, `:id`).
- PDO traite l'entrée comme une simple chaîne de caractères et non comme du SQL exécutable : la connexion échoue (`Email ou mot de passe incorrect.`) et `course.php` affiche `Cours introuvable`.