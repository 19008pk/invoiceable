# Contributing to Invoiceable

Thank you for your interest in contributing to Invoiceable! This document provides guidelines and instructions for contributing.

## Code of Conduct

- Be respectful and inclusive
- Provide constructive feedback
- Focus on the code, not the person
- Help others learn and grow

## Getting Started

1. Fork the repository
2. Clone your fork locally
3. Follow the [Setup Guide](SETUP.md)
4. Create a feature branch from `main`

## Before You Start

- Check [open issues](https://github.com/invoiceable/invoiceable/issues) to avoid duplicates
- Look at [open PRs](https://github.com/invoiceable/invoiceable/pulls) to avoid conflicts
- Read the [Development Guidelines](docs/requirements/13-development-guidelines.md)

## Development Process

### 1. Create a Feature Branch

```bash
git checkout -b feature/your-feature-name
```

Use descriptive names:
- `feature/add-invoice-pdf-export`
- `fix/tenant-switching-bug`
- `refactor/simplify-auth-flow`
- `docs/api-authentication`

### 2. Make Your Changes

Follow the project's code style and conventions:

#### TypeScript/JavaScript
```typescript
// Use camelCase for variables and functions
const getUserTenants = async () => {};

// Use PascalCase for classes and interfaces
interface TenantUser {
  id: string;
  email: string;
}

class TenantManager {
  getTenants() {}
}
```

#### PHP/Laravel
```php
// Use camelCase for variables and methods
$tenantManager = new TenantManager();

// Use PascalCase for classes
class TenantService { }

// Follow PSR-12 coding standards
public function getTenant($id): ?Tenant
{
    return Tenant::find($id);
}
```

### 3. Write Tests

- Write tests for new features
- Update tests for modified code
- Ensure existing tests still pass

```bash
npm run test
```

### 4. Commit Your Changes

Write clear, descriptive commit messages:

```bash
git add .
git commit -m "feat(web): add invoice status filter to list

- Add dropdown filter for invoice status
- Update API request to include status parameter
- Add integration tests for filtering"
```

**Commit message format:**
```
<type>(<scope>): <subject>

<body>

<footer>
```

Types: `feat`, `fix`, `refactor`, `test`, `docs`, `chore`
Scopes: `web`, `api`, `desktop`, `mobile`, `domain`, `api-client`, `sync`

### 5. Keep Your Branch Updated

```bash
git fetch origin
git rebase origin/main
```

### 6. Push Your Changes

```bash
git push origin feature/your-feature-name
```

### 7. Create a Pull Request

When creating a PR:
1. Use a clear title describing the change
2. Reference any related issues: "Fixes #123"
3. Describe what changed and why
4. List steps to test the changes
5. Check all CI/CD status

**PR Template:**
```markdown
## Description
Brief description of changes

## Type of Change
- [ ] New feature
- [ ] Bug fix
- [ ] Breaking change
- [ ] Documentation update

## Testing
Steps to test the changes:
1. Step 1
2. Step 2

## Checklist
- [ ] Tests added/updated
- [ ] Documentation updated
- [ ] Linting passes
- [ ] No breaking changes
```

## Code Review Checklist

When reviewing code, consider:

### For All Code
- [ ] Code is clear and well-documented
- [ ] No obvious bugs or issues
- [ ] Follows project conventions
- [ ] Tests are adequate
- [ ] Performance impact is acceptable
- [ ] Security considerations addressed

### For API Changes
- [ ] Laravel tenant context resolved before database access
- [ ] Tenant isolation enforced
- [ ] Authorization checks in place
- [ ] Error responses are user-friendly
- [ ] Audit logging for sensitive actions

### For Frontend Changes
- [ ] UI is responsive and accessible
- [ ] Handles loading and error states
- [ ] Uses domain types from @invoiceable/domain
- [ ] API calls use api-client package

### For Database Changes
- [ ] Migrations are present
- [ ] Backward compatibility considered
- [ ] Tested with existing data
- [ ] Migration can be rolled back

## Testing Guidelines

### Unit Tests
```typescript
describe('TenantManager', () => {
  it('should create a new tenant', async () => {
    const manager = new TenantManager();
    const tenant = await manager.create({
      name: 'Test Corp',
      slug: 'test-corp',
    });
    expect(tenant.name).toBe('Test Corp');
  });
});
```

### Integration Tests
- Test complete user flows
- Include API integration
- Test with real database

### E2E Tests
- Test critical user journeys
- Invoice creation to payment
- User invitation to team access

## Documentation

### When to Update Documentation
- New features
- API changes
- Configuration options
- Setup procedures

### Documentation Standards
- Keep examples current with code
- Include code blocks where helpful
- Use clear, concise language
- Link related documentation

## Reporting Bugs

Create an issue with:
1. Clear title
2. Detailed description
3. Steps to reproduce
4. Expected vs actual behavior
5. Screenshots/videos if applicable
6. Environment details (OS, browser, Node version)

Example:
```markdown
## Bug: Invoices not syncing offline

### Description
When working offline on desktop, new invoices are not synced when the app comes online.

### Steps to Reproduce
1. Open desktop app
2. Turn off internet
3. Create invoice
4. Turn on internet
5. App doesn't sync invoice

### Expected
Invoice syncs within 30 seconds

### Actual
Invoice never syncs (manual sync works)

### Environment
- OS: macOS 13.2
- App version: 1.0.0
```

## Feature Requests

Create an issue with:
1. Clear title describing the feature
2. Use case and motivation
3. Proposed solution (optional)
4. Alternative solutions considered
5. Additional context

## Questions?

- Check [documentation](docs/)
- Search existing issues
- Ask in discussions
- Contact maintainers

## Pull Request Process

1. **CI/CD Checks**: All checks must pass
2. **Review**: At least one approval required
3. **Testing**: Author tests locally before merging
4. **Merge**: Squash commits for cleaner history

## After Merge

- Update related documentation
- Check that deployed version works correctly
- Monitor for regressions
- Help answer questions about your changes

## Recognition

Contributors are recognized:
- In commit history
- In release notes
- In GitHub contributors page
- Special mention for major contributions

Thank you for contributing to Invoiceable! 🎉
