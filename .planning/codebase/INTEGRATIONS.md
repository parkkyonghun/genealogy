# External Integrations Documentation

## Overview

This document outlines all external services, APIs, and third-party integrations used by the genealogy application.

---

## Databases & Data Storage

### PostgreSQL (Primary Database)
- **Purpose**: Primary relational database for all application data
- **Configuration**: Configured via environment variables
- **Location**: `config/database.php`
- **Default port**: 5432
- **Used for**: All application data, sessions, queues, cache

### Redis
- **Purpose**: Caching and session storage
- **Version**: Redis 7 Alpine
- **Configuration**: `config/database.php`
- **Default port**: 6379
- **Used for**: 
  - Session storage
  - Cache store
  - Queue management

### Local File Storage
- **Purpose**: Default storage for uploaded files
- **Disks configured**:
  - `local` - General app storage
  - `photos` - Person photos
  - `photos-096`, `photos-384` - Optimized image sizes
  - `files` - Document storage
  - `imports` - GEDCOM/CSV import files
  - `profiles` - User profile pictures
  - `public` - Publicly accessible files

### AWS S3 (Cloud Storage)
- **Purpose**: Cloud-based file storage (optional)
- **Configuration**: `config/filesystems.php`
- **Environment variables**:
  - `AWS_ACCESS_KEY_ID`
  - `AWS_SECRET_ACCESS_KEY`
  - `AWS_DEFAULT_REGION` (default: us-east-1)
  - `AWS_BUCKET`
  - `AWS_USE_PATH_STYLE_ENDPOINT`

---

## Authentication Providers

### Laravel Sanctum
- **Purpose**: API token authentication for SPA
- **Configuration**: `config/sanctum.php`
- **Features**:
  - Stateful API authentication
  - Token-based authentication
  - Session management

### Two-Factor Authentication
- **Provider**: Google Authenticator
- **Description**: TOTP-based 2FA support
- **Configuration**: Via Jetstream features

---

## Email Services

### Supported Mail Drivers
| Driver | Configuration | Use Case |
|--------|---------------|----------|
| **SMTP** | `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` | Default |
| **Postmark** | `POSTMARK_TOKEN` | Transactional emails |
| **AWS SES** | Uses AWS credentials | Bulk emails |
| **Log** | `MAIL_MAILER=log` | Development (logs to file) |
| **Array** | `MAIL_MAILER=array` | Testing |
| **Failover** | Multiple mailers | High availability |

### Mail Configuration
- **Location**: `config/mail.php`
- **Default sender**: Configurable via `MAIL_FROM_ADDRESS`

---

## Geolocation Services

The application uses IP-based geolocation for location detection with multiple provider fallbacks.

### Primary Driver
- **IpApi** - Default geolocation driver

### Fallback Drivers (in order)
1. **Ip2Location.io**
2. **IpInfo**
3. **GeoPlugin**
4. **MaxMind**

### API Tokens Required
| Service | Environment Variable |
|---------|---------------------|
| IpApi | `IP_API_TOKEN` |
| IpInfo | `IPINFO_TOKEN` |
| IpData | `IPDATA_TOKEN` |
| Ip2Location.io | `IP2LOCATIONIO_TOKEN` |
| MaxMind | `MAXMIND_USER_ID`, `MAXMIND_LICENSE_KEY` |
| Kloudend | `KLOUDEND_TOKEN` |

### Configuration
- **Location**: `config/location.php`
- **Testing IP**: 66.102.0.0 (Google host, US)

---

## Backup Services

### Spatie Laravel Backup
- **Purpose**: Automated database and file backups
- **Location**: `config/backup.php`
- **Backup destinations**: Local disk (default), S3 (optional)
- **Notification channels**:
  - Email
  - Slack (configurable webhook)
  - Discord (configurable webhook)

### Backup Retention Policy
| Retention Type | Duration |
|---------------|----------|
| All backups | 7 days |
| Daily backups | 16 days |
| Weekly backups | 8 weeks |
| Monthly backups | 4 months |
| Yearly backups | 2 years |
| Maximum storage | 5000 MB |

---

## External Web Services

### Google Maps Integration
- **Purpose**: Display cemetery and address locations
- **URL Pattern**: `https://www.google.com/maps/search/?api=1&query={coordinates}`
- **Usage**: Cemetery geo-location, address display
- **Configuration**: `app/Models/Person.php`

---

## Slack Integration

### Notifications
- **Purpose**: Backup failure/success notifications
- **Configuration**: `config/services.php`
- **Environment variables**:
  - `SLACK_BOT_USER_OAUTH_TOKEN`
  - `SLACK_BOT_USER_DEFAULT_CHANNEL`

---

## Activity Logging

### Spatie Activity Log
- **Purpose**: Track user actions and system events
- **Location**: `config/activitylog.php`
- **Retention**: 365 days
- **Database table**: `activity_log`
- **Logged events**: All create, update, delete operations on models with activity log trait

---

## Development & Debugging

### Laravel Debugbar
- **Purpose**: Development debugging toolbar
- **Configuration**: `config/debugbar.php`
- **Features**: Query logging, timeline, route inspection

### Log Viewer
- **Package**: opcodesio/log-viewer
- **Purpose**: Web-based log viewing interface
- **Location**: `public/vendor/log-viewer`

---

## Environment Configuration

### Railway Deployment
The application is configured for Railway deployment with PostgreSQL:

```bash
# Railway PostgreSQL variables
DB_HOST=${{Postgres.PGHOST}}
DB_PORT=${{Postgres.PGPORT}}
DB_DATABASE=${{Postgres.PGDATABASE}}
DB_USERNAME=${{Postgres.PGUSER}}
DB_PASSWORD=${{Postgres.PGPASSWORD}}
DB_URL=${{Postgres.DATABASE_PUBLIC_URL}}
```

### Key Environment Variables
| Variable | Description |
|----------|-------------|
| `DB_CONNECTION` | Database driver (pgsql, mysql, sqlite) |
| `SESSION_DRIVER` | Session storage (database, redis, file) |
| `CACHE_STORE` | Cache backend (database, redis, file) |
| `QUEUE_CONNECTION` | Queue backend (database, redis, sync) |
| `FILESYSTEM_DISK` | Default file storage (local, s3) |
| `MAIL_MAILER` | Email driver (smtp, postmark, ses, log) |
| `REDIS_CLIENT` | Redis client (phpredis, predis) |

---

## Integration Summary

| Category | Service/Integration |
|----------|---------------------|
| **Database** | PostgreSQL, SQLite |
| **Cache/Session** | Redis, Database |
| **File Storage** | Local, AWS S3 |
| **Authentication** | Laravel Sanctum, Jetstream |
| **Email** | SMTP, Postmark, AWS SES, Mailgun |
| **Geolocation** | IpApi, Ip2Location, IpInfo, MaxMind |
| **Backup** | Spatie Laravel Backup |
| **Notifications** | Email, Slack, Discord |
| **Maps** | Google Maps |
| **Monitoring** | Laravel Debugbar, Log Viewer |
| **Activity** | Spatie Activity Log |
