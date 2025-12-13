# LaraBlog - Docker Deployment Guide

## Quick Start

### Prerequisites
- Docker installed on your machine
- Docker Compose installed

### 1. Clone and Setup

```bash
# Clone the repository
git clone https://github.com/iamOmarFaruk/larablog.git
cd larablog

# Copy environment file
cp .env.docker .env

# Generate application key
docker run --rm -v $(pwd):/app composer php artisan key:generate --show
# Copy the output key and paste it in .env file as APP_KEY value
```

### 2. Build and Run

```bash
# Build and start all containers
docker-compose up -d --build

# Wait a few seconds for database initialization, then run migrations
docker-compose exec app php artisan migrate --force

# Create storage link
docker-compose exec app php artisan storage:link
```

### 3. Access the Application

- **Application**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081 (optional database management)

---

## Production Deployment

### Environment Configuration

Before deploying to production, update `.env` with production values:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Use strong passwords!
DB_PASSWORD=your_strong_password_here
```

### Using Docker Compose in Production

```bash
# Build for production
docker-compose -f docker-compose.yml up -d --build

# Or use docker-compose.prod.yml if you create one
```

### Deploy to Cloud Providers

#### AWS ECS / Fargate
1. Push image to ECR
2. Create ECS task definition
3. Deploy service

#### DigitalOcean App Platform
1. Connect GitHub repository
2. Configure environment variables
3. Deploy

#### Railway / Render
1. Connect repository
2. Set environment variables
3. Deploy automatically

---

## Useful Commands

```bash
# View logs
docker-compose logs -f app

# Run artisan commands
docker-compose exec app php artisan <command>

# Access container shell
docker-compose exec app sh

# Rebuild without cache
docker-compose build --no-cache

# Stop all containers
docker-compose down

# Stop and remove volumes (WARNING: deletes database!)
docker-compose down -v
```

## Container Architecture

```
┌─────────────────────────────────────────────────────┐
│                   Docker Network                     │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   Laravel   │  │   MySQL     │  │ phpMyAdmin  │ │
│  │   (Nginx +  │  │   8.0       │  │  (optional) │ │
│  │   PHP-FPM)  │  │             │  │             │ │
│  │   :8080     │──│   :3306     │──│   :8081     │ │
│  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────┘
```

## Troubleshooting

### Database Connection Issues
```bash
# Check if database is ready
docker-compose exec db mysqladmin ping -h localhost

# Access MySQL directly
docker-compose exec db mysql -u larablog -p
```

### Permission Issues
```bash
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chmod -R 755 /var/www/html/storage
```

### Clear Caches
```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
```
