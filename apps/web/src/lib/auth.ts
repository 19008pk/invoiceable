export interface User {
  id: number;
  name: string;
  email: string;
  email_verified_at?: string;
  created_at?: string;
  updated_at?: string;
}

export interface Tenant {
  id: number;
  name: string;
  slug: string;
  status: string;
  provisioned_at?: string;
  created_at?: string;
  updated_at?: string;
}

export interface AuthContext {
  user: User | null;
  tenants: Tenant[];
  currentTenant: Tenant | null;
  apiToken: string | null;
  isAuthenticated: boolean;
}

export function getAuthContext(): AuthContext {
  if (typeof window === 'undefined') {
    return {
      user: null,
      tenants: [],
      currentTenant: null,
      apiToken: null,
      isAuthenticated: false,
    };
  }

  const apiToken = localStorage.getItem('api_token');
  const user = localStorage.getItem('user') ? JSON.parse(localStorage.getItem('user')!) : null;
  const tenants = localStorage.getItem('tenants') ? JSON.parse(localStorage.getItem('tenants')!) : [];
  const currentTenant = localStorage.getItem('current_tenant') ? JSON.parse(localStorage.getItem('current_tenant')!) : null;

  return {
    user,
    tenants,
    currentTenant,
    apiToken,
    isAuthenticated: !!apiToken && !!user,
  };
}

export function clearAuth() {
  localStorage.removeItem('api_token');
  localStorage.removeItem('user');
  localStorage.removeItem('tenants');
  localStorage.removeItem('current_tenant');
}

export function setCurrentTenant(tenant: Tenant) {
  localStorage.setItem('current_tenant', JSON.stringify(tenant));
}

export async function fetchWithAuth(url: string, options: RequestInit = {}) {
  const { apiToken } = getAuthContext();

  const headers = new Headers(options.headers || {});
  if (apiToken) {
    headers.set('Authorization', `Bearer ${apiToken}`);
  }

  return fetch(url, {
    ...options,
    headers,
  });
}
