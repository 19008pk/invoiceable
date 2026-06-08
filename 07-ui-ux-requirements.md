# UI/UX Requirements

## Design Principles
- Prioritize fast invoice creation and clear financial status.
- Make offline state visible without making the product feel fragile.
- Use consistent layouts across web, desktop, and mobile.
- Keep dense operational screens scannable and calm.
- Prefer explicit actions for financial changes.

## Navigation
- Dashboard
- Customers
- Products and Services
- Invoices
- Payments
- Reports
- Sync Center
- Settings

## Core Screens
### Dashboard
- Sales summary.
- Outstanding receivables.
- Overdue invoices.
- Recent payments.
- Sync health indicator.

### Customer List and Detail
- Search and filters.
- Customer balance and invoice history.
- Contact and billing details.
- Archive action with confirmation.

### Product List and Detail
- Search and active/archive filter.
- Unit price, type, tax category, and status.

### Invoice Builder
- Customer picker.
- Line item entry.
- Discount and tax controls.
- Draft, issue, preview, cancel, and export actions.
- Clear warning when editing issued invoices is restricted.

### Payment Entry
- Invoice selection.
- Amount, method, date, reference number, and notes.
- Outstanding balance preview before save.

### Sync Center
- Current connectivity and last sync time.
- Pending operations.
- Failed operations and retry actions.
- Conflict review flow.

## Platform Notes
- Web can require connectivity for initial use.
- Desktop should provide the strongest offline workflow.
- Mobile should support field usage and quick payment capture.
- Touch targets on mobile must be large enough for repeated daily use.

## Required States
- Empty states.
- Loading states.
- Offline state.
- Sync pending state.
- Conflict state.
- Permission denied state.
- Validation error state.

## Wireframe Guidance
Wireframes should focus first on invoice creation, invoice list, customer detail, payment entry, and sync recovery because those screens carry the most business risk.
