# Deployment Notes — Techfest Cloud Native (Stage 1)

- **Environment:** Oracle VirtualBox (Ubuntu Server 24.04 LTS, 2 vCPU, 2048 MB RAM)
- **Topology:** Windows Browser (http://localhost:8080) -> VirtualBox NAT (8080:80) -> Nginx (:80) -> Laravel PHP-FPM (pp:9000) -> MySQL 8.4 (db:3306)
- **Docker Network:** 	echfest_techfest_network (bridge)
- **Persistent Volume:** 	echfest_techfest_db_data (/var/lib/mysql)
- **Verification:** docker compose ps (all services healthy/up), php artisan migrate:status (4/4 Ran), php artisan db:show (10 tables), data persistence verified after docker compose down & up -d.
