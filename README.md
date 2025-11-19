# SWStarter Backend

REST API for searching Star Wars characters and films with statistics system.

## 🚀 Quick Start

```bash
# 1. Start all services
docker-compose up -d --build

# 2. Watch logs to confirm sync completed
docker-compose logs -f backend

# 3. Test API
curl http://localhost:8000/api/starwars/people?query=luke
```

## 📡 Endpoints

- `GET /api/starwars/resources` - List available resources
- `GET /api/starwars/{resource}?query={search}` - Search resources
- `GET /api/starwars/{resource}/{id}` - Get by ID
- `POST /api/starwars/batch` - Get multiple resources by IDs
- `GET /api/statistics` - Statistics (computed every 5 min)

### Examples
```bash
# List available resources
curl http://localhost:8000/api/starwars/resources

# Search "luke" in people
curl "http://localhost:8000/api/starwars/people?query=luke"

# Search "Bi" in people
curl "http://localhost:8000/api/starwars/people?query=Bi"

# Search "empire" in films
curl "http://localhost:8000/api/starwars/films?query=empire"

# Get person by ID
curl http://localhost:8000/api/starwars/people/1

# Get multiple people by IDs
curl -X POST http://localhost:8000/api/starwars/batch \
  -H "Content-Type: application/json" \
  -d '{
    "ids": [1, 2, 3, 4, 5],
    "resource_type": "people"
  }'

# Get multiple films by IDs
curl -X POST http://localhost:8000/api/starwars/batch \
  -H "Content-Type: application/json" \
  -d '{
    "ids": [1, 2, 3],
    "resource_type": "films"
  }'

# View statistics (wait 5 min or force computation)
curl http://localhost:8000/api/statistics
```

## 🏗️ Tech Stack

- Laravel 11
- MySQL 8.0
- Redis 7
- PHP 8.2

SWAPI data pre-fetch runs automatically on Docker startup.

## 🔧 Useful Commands

### View Logs
```bash
# Backend logs
docker-compose logs -f backend

# Queue worker logs
docker-compose logs -f queue

# Scheduler logs
docker-compose logs -f scheduler
```

### Container Management
```bash
# Restart containers
docker-compose restart

# Access backend container
docker-compose exec backend bash

# Stop all containers
docker-compose down

# Remove everything (including volumes)
docker-compose down -v
```

### Database
```bash
# Access MySQL
docker-compose exec mysql mysql -u swstarter -psecret swstarter

# Check data
> SELECT COUNT(*) FROM people;
> SELECT COUNT(*) FROM films;
> SELECT COUNT(*) FROM search_logs;
```

### Laravel Commands
```bash
# Re-sync SWAPI data
docker-compose exec backend php artisan swapi:sync

# Check database via Tinker
docker-compose exec backend php artisan tinker
>>> \App\Models\Person::count()
>>> \App\Models\Film::count()
```

### Force Statistics Computation
```bash
# Option 1: Via queue worker
docker-compose exec backend php artisan queue:work --once

# Option 2: Via Tinker
docker-compose exec backend php artisan tinker
>>> dispatch(new \App\Jobs\ComputeStatistics());
```

### Scheduled Tasks (Cron Jobs)
```bash
# List all scheduled tasks
docker-compose exec backend php artisan schedule:list

# Run scheduled tasks manually (for testing)
docker-compose exec backend php artisan schedule:run

# View scheduler logs
docker-compose logs -f scheduler
```
