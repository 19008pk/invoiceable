# DevOps and Deployment

## Environments
- Local: developer machine with local database and test fixtures.
- Development: shared environment for integration work.
- Staging: production-like release candidate environment.
- Production: customer-facing environment with monitoring and backups.

## CI/CD
- Run linting, type checks, unit tests, integration tests, and database migration checks.
- Build web, desktop, mobile, and backend artifacts separately.
- Block production deploys on failing tests, unsafe central migrations, or unsafe tenant migrations.
- Keep deployment rollback steps documented and tested.

## Docker
- Use Docker for backend, database, Redis, and local integration services.
- Keep desktop/mobile builds outside Docker unless the build pipeline specifically supports them.
- Provide seed data for local development.

## Cloud Infrastructure
- Backend API behind a load balancer.
- Central database with automated backups and point-in-time recovery.
- Tenant databases with automated backups, migration health tracking, and restore procedures.
- Redis for cache, queues, and rate limiting.
- S3-compatible object storage for PDFs, logos, and exports.
- CDN for public static assets where applicable.

## Backups
- Daily automated backups for the central database and each tenant database.
- Point-in-time recovery for production.
- Regular restore drills.
- Object storage lifecycle and backup policy.
- Tenant-level restore must be possible without restoring every tenant.

## Monitoring and Logging
- Centralized application logs.
- Error tracking for backend and clients.
- Metrics for API latency, job failures, sync failures, central database health, and tenant database health.
- Alerts for authentication abuse, failed backups, and sync error spikes.
- Alerts for tenant provisioning failures and tenant migration failures.
