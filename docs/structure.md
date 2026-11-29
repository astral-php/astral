# Structure typique

```text
app/{Controllers,Dao,Models,Middleware,Providers,Console,Events,Listeners}
config/{app,database,dependencies,routes}.php
database/migrations/
public/
views/
storage/
docs/                 # ← source Markdown (Astral Docs)
bin/console
```

## Règles

- DI et routes **explicites**
- Extensions dans `app/Providers/` — ne pas modifier le vendor core
- Secrets dans `.env` uniquement
- Contrôleurs : retourner un `Response`, pas `echo` / `exit`

## Documentation

| Chemin | Rôle |
|--------|------|
| `docs/*.md` | Source unique |
| `/docs` (hub) | Lecteur HTML |
| GitHub `docs/` | Lecture publique |
| astral-php.dev | MVP + tutoriels |
