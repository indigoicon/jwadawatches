# JwadaWatches WordPress Website

This repository now contains a full WordPress starter website that runs with Docker.

## What's Included

- `docker-compose.yml` with:
  - `wordpress` container
  - `mysql` container
- `.env.example` for local configuration
- A custom WordPress theme at:
  - `wordpress/wp-content/themes/jwadawatches`

## Quick Start

1. Copy environment values:

   ```bash
   cp .env.example .env
   ```

2. Start WordPress + MySQL:

   ```bash
   docker compose up -d
   ```

3. Open the site setup wizard:

   - <http://localhost:8080>

4. Complete WordPress installation in your browser.

5. In WordPress Admin, activate the **JwadaWatches** theme:

   - `Appearance` -> `Themes` -> `JwadaWatches` -> `Activate`

## Useful Commands

Stop services:

```bash
docker compose down
```

View logs:

```bash
docker compose logs -f
```