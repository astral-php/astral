# Migrations

Fichiers dans `database/migrations/`, compatibles **SQLite** et **MySQL**.

```bash
php bin/console migrate
php bin/console migrate:status
php bin/console migrate:rollback
php bin/console make:migration create_articles_table
```

## Règles

- Toujours `up()` **et** `down()`
- Ne jamais modifier une migration déjà appliquée — en créer une nouvelle
- Gérer `sqlite` / `mysql` si le SQL diffère
- Préférer `IF NOT EXISTS` / `IF EXISTS`

## `.env`

```env
DB_DRIVER=sqlite
DB_DATABASE=database/app.sqlite

# ou MySQL
# DB_DRIVER=mysql
# DB_HOST=127.0.0.1
# DB_DATABASE=mon_app
# DB_USERNAME=root
# DB_PASSWORD=
```

Tutoriel pas à pas (website) :  
https://astral-php.dev/tutoriels/creer-bd-migrate
