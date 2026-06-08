# API Specification

## API Principles
- Use versioned REST endpoints under `/api/v1`.
- All tenant requests require an authenticated user, active tenant membership, and resolved tenant context.
- Tenant resolution happens before controllers access tenant database models.
- Central APIs operate on landlord/system data; tenant APIs operate on the resolved tenant database.
- Write endpoints accept an idempotency key.
- Validation errors return structured field-level messages.
- Sync endpoints are separate from ordinary CRUD endpoints.

## Standard Response Shape
```json
{
  "data": {},
  "meta": {},
  "errors": []
}
```

## Standard Error Codes
| Code | Meaning |
| --- | --- |
| `AUTH_REQUIRED` | Missing or invalid session. |
| `FORBIDDEN` | User lacks permission for the action. |
| `VALIDATION_ERROR` | Request payload failed validation. |
| `CONFLICT` | Version, invoice status, or sync conflict. |
| `TENANT_NOT_RESOLVED` | Request does not map to a valid tenant. |
| `TENANT_INACTIVE` | Tenant exists but is suspended, archived, or not fully provisioned. |
| `NOT_FOUND` | Record does not exist in the resolved tenant context. |
| `RATE_LIMITED` | Too many requests. |

## Authentication APIs
- `POST /auth/login`
- `POST /auth/refresh`
- `POST /auth/logout`
- `POST /auth/password-reset/request`
- `POST /auth/password-reset/confirm`

## Tenant APIs
- `GET /tenant/current`
- `PATCH /tenant/current`
- `GET /tenant/users`
- `POST /tenant/users/invite`
- `PATCH /tenant/users/{membershipId}`
- `GET /tenant/devices`
- `POST /tenant/devices/{deviceId}/revoke`

## Customer APIs
- `GET /customers`
- `POST /customers`
- `GET /customers/{id}`
- `PATCH /customers/{id}`
- `DELETE /customers/{id}` soft archive

## Product APIs
- `GET /products`
- `POST /products`
- `GET /products/{id}`
- `PATCH /products/{id}`
- `DELETE /products/{id}` soft archive

## Invoice APIs
- `GET /invoices`
- `POST /invoices`
- `GET /invoices/{id}`
- `PATCH /invoices/{id}`
- `POST /invoices/{id}/issue`
- `POST /invoices/{id}/cancel`
- `GET /invoices/{id}/pdf`

## Payment APIs
- `GET /payments`
- `POST /payments`
- `GET /payments/{id}`
- `POST /payments/{id}/void`

## Report APIs
- `GET /reports/dashboard`
- `GET /reports/sales`
- `GET /reports/payments`
- `GET /reports/outstanding`
- `POST /reports/export`

## Sync APIs
- `POST /sync/push`
- `GET /sync/pull?since={cursor}`
- `GET /sync/status`
- `POST /sync/resolve-conflict`

## Endpoint Documentation Checklist
Every endpoint should document:
- Required permission.
- Request parameters and body.
- Response body.
- Validation rules.
- Idempotency behavior.
- Offline/sync behavior if applicable.
- Error codes and examples.
