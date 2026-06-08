export { ApiClient, apiClient } from './client';

export { AuthEndpoints } from './endpoints/auth';
export { TenantsEndpoints } from './endpoints/tenants';
export { UsersEndpoints } from './endpoints/users';
export { InvoicesEndpoints } from './endpoints/invoices';

// Create a unified API object
import { ApiClient } from './client';
import { AuthEndpoints } from './endpoints/auth';
import { TenantsEndpoints } from './endpoints/tenants';
import { UsersEndpoints } from './endpoints/users';
import { InvoicesEndpoints } from './endpoints/invoices';

export class Api {
  auth: AuthEndpoints;
  tenants: TenantsEndpoints;
  users: UsersEndpoints;
  invoices: InvoicesEndpoints;

  constructor(client: ApiClient) {
    this.auth = new AuthEndpoints(client);
    this.tenants = new TenantsEndpoints(client);
    this.users = new UsersEndpoints(client);
    this.invoices = new InvoicesEndpoints(client);
  }

  setToken(token: string): void {
    client.setToken(token);
  }

  clearToken(): void {
    client.clearToken();
  }
}

import { apiClient } from './client';

export const api = new Api(apiClient);

export default api;
