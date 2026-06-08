import { ApiClient } from '../client';
import type { Tenant, CreateTenantRequest, UpdateTenantRequest } from '@invoiceable/domain';

export class TenantsEndpoints {
  constructor(private client: ApiClient) {}

  async list(): Promise<Tenant[]> {
    return this.client.get<Tenant[]>('/tenants');
  }

  async get(id: string): Promise<Tenant> {
    return this.client.get<Tenant>(`/tenants/${id}`);
  }

  async create(data: CreateTenantRequest): Promise<Tenant> {
    return this.client.post<Tenant>('/tenants', data);
  }

  async update(id: string, data: UpdateTenantRequest): Promise<Tenant> {
    return this.client.put<Tenant>(`/tenants/${id}`, data);
  }

  async delete(id: string): Promise<void> {
    await this.client.delete(`/tenants/${id}`);
  }

  async getCurrentTenant(): Promise<Tenant> {
    return this.client.get<Tenant>('/tenants/current');
  }

  async switchTenant(id: string): Promise<Tenant> {
    return this.client.post<Tenant>(`/tenants/${id}/switch`, {});
  }

  async getTenantSettings(id: string): Promise<Record<string, unknown>> {
    return this.client.get(`/tenants/${id}/settings`);
  }

  async updateTenantSettings(id: string, settings: Record<string, unknown>): Promise<void> {
    await this.client.put(`/tenants/${id}/settings`, settings);
  }
}
