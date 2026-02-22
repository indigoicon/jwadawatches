# Jawda Watches WordPress Storefront

This repository contains a complete local WordPress setup and a custom premium storefront theme for **Jawda Watches**, inspired by modern luxury watch e-commerce designs.

## What is included

- WordPress (`wordpress:latest`)
- MariaDB (`mariadb:11`)
- Docker volumes for persistent WordPress and database data
- Custom theme: `wp-content/themes/jawda-watches`
  - Branded homepage
  - Custom shop page layout
  - WooCommerce archive support
  - Mobile responsive navigation and UI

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

4. Open WordPress:

   - `http://localhost:8080`
   - Or your custom port from `.env`

5. Finish WordPress installation in the browser.

## Activate the Jawda theme

1. In WordPress admin, go to **Appearance -> Themes**.
2. Activate **Jawda Watches**.

## Configure pages (recommended)

1. Create a page named **Home**.
2. Go to **Settings -> Reading** and set:
   - **Your homepage displays** -> **A static page**
   - **Homepage** -> **Home**
3. (Optional) Create a page with slug **shop** if WooCommerce is not installed yet.

## WooCommerce setup (recommended for real products)

1. Install and activate the **WooCommerce** plugin.
2. Complete WooCommerce setup wizard.
3. Add products from **Products -> Add New**.
4. Visit `/shop` to see products inside the Jawda storefront style.

## Useful commands

Stop containers:

```bash
docker compose down
```

Stop and remove volumes (deletes WordPress + DB data):

```bash
docker compose down -v
```