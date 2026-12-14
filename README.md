# Quizzeo

## Lancer le projet

Depuis ce dossier :

```bash
php -S 127.0.0.1:8080 -t public
```

Puis ouvrir http://127.0.0.1:8080/index.php

## Structure

- `public/` : fichiers accessibles depuis le navigateur
- `includes/` : en-tête, pied de page et fonctions PHP communes
- `private/quizzes.json` : quiz créés, hors du dossier servi
