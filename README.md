# Techfest Project Registry

A simple Cloud Native preparation workload for grade 12 students at SMK Telkom Sidoarjo. Register, view, edit, delete and filter team projects by category or status. No login or frontend build is required.

## Architecture

```text
Browser → VM port 80 → nginx → app (PHP-FPM :9000) → db (MySQL :3306)
                                                  db ↳ techfest_db_data
```

All three services use the private Compose network `techfest_network`. Only Nginx publishes a host port; `app` and `db` are reachable by service name on the Docker network, not by hardcoded IP address. The MySQL named volume retains data when containers are removed and recreated.

| Service | Purpose | Host port |
| --- | --- | --- |
| `nginx` | Serves static files and sends Laravel requests to `app:9000` | `80` by default |
| `app` | Runs Laravel on PHP 8.3-FPM and connects to `DB_HOST=db` | None |
| `db` | Stores projects in MySQL 8.4 with a healthcheck | None |

Stack: Laravel 13, PHP-FPM, Blade, vanilla CSS/JS, Nginx, MySQL 8.4 and Docker Compose. There is no React/Vue, CDN, npm build, queue worker or separate API.

## Repository map

```text
app/Http/Controllers/ProjectController.php    CRUD and filters
app/Models/Project.php                    Project fields and choices
database/migrations/                      Database tables
database/seeders/ProjectSeeder.php        Eight example projects
resources/views/projects/                 Index, create, detail, edit and shared form
public/css/ and public/js/                Static local assets
docker/php/Dockerfile                      PHP-FPM application image
docker/nginx/default.conf                 Reverse proxy configuration
compose.yaml                              Three services, network and database volume
.env.example                              Local development defaults
```

## First run on Ubuntu Server 24.04

Install Docker Engine and the Compose plugin, then clone the repository into your VM. Port 80 must be available on the VM.

```bash
git clone <repository-url>
cd <repository-directory>
cp .env.example .env
```

Before starting, edit `.env`: set unique `DB_PASSWORD` and `DB_ROOT_PASSWORD` values (the examples are **not** production credentials). Set `APP_URL=http://<IP-VM>` to your VM's reachable address, and use `APP_DEBUG=false` outside the classroom. `APP_UID` and `APP_GID` should match the owner of your local `.env` (`id -u` and `id -g`; usually `1000`). The app runs as this user so `key:generate` can write the mounted file and Laravel can write its storage directories. Do not commit `.env`; it is ignored by Git. Keep the `.env` file after initialization because it holds your application key. If you change database credentials after MySQL has initialized its named volume, the old database user password remains in that volume; keep credentials consistent or intentionally reset the volume when you no longer need its data.

```bash
docker compose build
docker compose up -d
docker compose ps
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

`key:generate` writes to the local `.env` mounted in `app`. Run it only on first setup: changing the key later invalidates existing sessions and encrypted data. The seeder supplies eight sample projects and can be rerun without duplicating those same samples. Open `http://<IP-VM>` in a browser. The application does not automatically migrate or seed so you can observe each step.

The main page lists Team, Student, Class, Project, Category, Status and actions. You can create/edit/delete projects, open details and filter by category or status. Forms use server-side validation and CSRF tokens.

### Environment values

| Variable | What it controls |
| --- | --- |
| `APP_KEY`, `APP_DEBUG`, `APP_URL` | Laravel encryption key, error detail and generated URLs |
| `APP_PORT`, `APP_UID`, `APP_GID` | VM web port (default `80`) and local file owner's numeric IDs |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT` | Laravel connection (`mysql`, `db`, `3306`) |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | MySQL database/user credentials shared by app and db |
| `DB_ROOT_PASSWORD` | MySQL root password, used only by the database service |
| `LOG_CHANNEL` | `stderr` sends application logs to `docker compose logs app` |

For another host port, change `APP_PORT` in `.env` and update `APP_URL` accordingly. `DB_HOST` must match the database service name; changing the service name requires changing `DB_HOST` too. `DB_ROOT_PASSWORD` is for initializing MySQL, never an application login.

## Practice container operations

```bash
docker compose ps
docker compose logs
docker compose logs nginx
docker compose logs app
docker compose logs db
docker compose restart
docker compose stop
docker compose start
docker compose down
docker compose up -d
docker images
docker ps
docker volume ls
docker network ls
docker inspect <container-name>
```

`docker compose down` removes containers and the project network, **not** the named database volume. After `docker compose up -d`, previously created projects should still appear. Do not use `docker compose down -v` in the normal workflow: `-v` deletes the database volume. Docker's `unless-stopped` restart policy brings services back after a VM reboot when Docker starts, unless you deliberately stopped them.

## Verification checklist

1. `docker compose ps` shows `nginx`, `app` and `db` running; `db` and `app` become healthy.
2. Visit `http://<IP-VM>`; try adding, viewing, updating, deleting and filtering projects.
3. `docker compose exec app php artisan migrate:status` shows the `projects` migration ran.
4. `docker compose exec app php artisan db:show` shows the MySQL connection.
5. `docker compose ps` shows only port 80 published for Nginx; MySQL has no host port 3306 mapping.
6. `docker volume ls` and `docker network ls` show the Compose volume/network (names have a project prefix); `docker inspect <container-name>` shows mounts, network, health and restart settings.
7. Add a project, run `docker compose down` then `docker compose up -d`, and check the project is still there. Reboot the VM to verify the restart policy.

For local PHP tests (if PHP, Composer and dependencies are installed): `php artisan test --compact`. Tests use an in-memory SQLite database so they cannot alter the Compose MySQL data.

This is the **Project Preparation** version: the app and deployment remain intentionally small so a competition variant can change ports, service names, database names, volume names, or the displayed title without introducing a different platform.

---

## Implementation Status (Raffi Setiawan Putra)

Deployed and verified on Ubuntu Server 24.04 LTS (VirtualBox) using Docker Compose (`nginx`, `app` PHP-FPM, `db` MySQL 8.4), persistent volume, and full CRUD testing. See [DEPLOYMENT_NOTES.md](DEPLOYMENT_NOTES.md) for topology and verification details.
