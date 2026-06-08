# Functional Requirements

## Requirement Format
Each module should be implemented with a description, user stories, acceptance criteria, validation rules, permission rules, audit events, and offline behavior.

## Authentication
### Description
Users can sign in, sign out, refresh sessions, and manage access from trusted devices.

### User Stories
- As a user, I can sign in with email and password.
- As an owner, I can invite users to my organization.
- As a user, I can revoke a lost or unused device.

### Acceptance Criteria
- Sessions expire and refresh according to server policy.
- Failed login attempts are rate limited.
- Password reset uses expiring, single-use tokens.
- Offline access is allowed only for users with a previously valid local session.

## Tenant and Business Profile Management
### Description
A tenant represents one business account and receives its own server database. The tenant database owns customers, products, invoices, payments, devices, settings, audit logs, sync operations, and reports.

### Acceptance Criteria
- Tenant provisioning creates a separate database, runs tenant migrations, and seeds default settings.
- Every business record is stored only in the resolved tenant database.
- Business profile settings include invoice numbering, currency, tax defaults, address, logo, and contact details.
- Owners can invite, deactivate, and assign roles to users within the tenant.

## Customer Management
### Description
Users can create and maintain customer profiles used on invoices and reports.

### Acceptance Criteria
- Required fields: display name.
- Optional fields: phone, email, billing address, shipping address, tax identifier, notes, and credit terms.
- Customers with invoices cannot be hard deleted; they are archived.
- Customer balances update from invoice and payment activity.

## Product and Service Management
### Description
Users can manage billable products or services with prices, tax metadata, and active status.

### Acceptance Criteria
- Required fields: name, type, and unit price.
- Products can be archived when no longer sold.
- Invoice line items preserve product name, price, and tax values at invoice time.

## Invoice Management
### Description
Users can create, edit, issue, cancel, export, and track invoices.

### Acceptance Criteria
- Draft invoices can be edited freely.
- Issued invoices receive an immutable invoice number.
- Paid or partially paid invoices cannot be deleted.
- Invoice totals are calculated from line items, discounts, taxes, and payments.
- Status values: draft, issued, partially_paid, paid, overdue, cancelled.
- Offline-created invoices use temporary local IDs until server sync assigns canonical IDs.

## Payments
### Description
Users can record payments against invoices and track outstanding balances.

### Acceptance Criteria
- Payment amount cannot exceed the invoice outstanding amount unless overpayment handling is explicitly enabled.
- Payment methods include cash, bank transfer, card, cheque, UPI/other, and adjustment.
- Voiding a payment creates an audit event and recalculates invoice status.

## Reports
### Description
Reports provide operational visibility for sales, payments, receivables, and dashboard metrics.

### Acceptance Criteria
- Reports can be filtered by date range, customer, invoice status, payment method, and user where applicable.
- Exports support CSV and PDF for MVP.
- Report totals must reconcile with invoice and payment records.

## Notifications
### Description
Notifications alert users about overdue invoices, failed sync, invite status, and critical account events.

### Acceptance Criteria
- MVP supports in-app notifications.
- Email reminders can be added after invoice delivery workflow is stable.
- Failed sync notifications include the affected record and recovery action.

## Offline Features
### Description
Core billing workflows continue without internet and sync when connectivity returns.

### Acceptance Criteria
- Users can create customers, products, invoices, and payments offline.
- Local changes are queued in durable storage.
- The app displays sync state per record.
- Conflicts are resolved using documented sync rules.
- Failed sync operations can be retried or reviewed manually.
