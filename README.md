# Jwadawatches WordPress Website

This repository now includes a complete local WordPress setup using Docker Compose.

## What is included

- WordPress (`wordpress:latest`)
- MariaDB (`mariadb:11`)
- Persistent Docker volumes for app and database data

## Quick start

1. Copy environment variables:

   ```bash
   cp .env.example .env
   ```

2. (Optional) Edit `.env` to set your own passwords and port.

3. Start the site:

   ```bash
   docker compose up -d
   ```

4. Open WordPress in your browser:

   - `http://localhost:8080`
   - Or your custom port from `.env`

5. Complete the WordPress installer in the browser.

## Useful commands

Stop containers:

```bash
docker compose down
```

Stop and remove volumes (deletes WordPress and DB data):

```bash
docker compose down -v
```