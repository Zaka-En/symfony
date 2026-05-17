# MyNetflix Symfony

Para ejecutar este proyecto con docker:
```bash

# Copy the environment variables file
cp .env.example .env

docker compose up --build # build and start the containers

# Generate and apply database migrations
docker compose exec app php bin/console doctrine:migrations:diff
docker compose exec app php bin/console doctrine:migrations:migrate

```
