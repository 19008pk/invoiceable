import { ApiClient } from '../client';
import type {
  User,
  CreateUserRequest,
  UpdateUserRequest,
  TenantUser,
  InviteUserRequest,
  UpdateTenantUserRequest,
  TenantUserWithDetails
} from '@invoiceable/domain';

export class UsersEndpoints {
  constructor(private client: ApiClient) {}

  // User management
  async listUsers(): Promise<User[]> {
    return this.client.get<User[]>('/users');
  }

  async getUser(id: string): Promise<User> {
    return this.client.get<User>(`/users/${id}`);
  }

  async updateUser(id: string, data: UpdateUserRequest): Promise<User> {
    return this.client.put<User>(`/users/${id}`, data);
  }

  async deleteUser(id: string): Promise<void> {
    await this.client.delete(`/users/${id}`);
  }

  async getCurrentUser(): Promise<User> {
    return this.client.get<User>('/users/current');
  }

  // Tenant user management
  async listTenantUsers(): Promise<TenantUserWithDetails[]> {
    return this.client.get<TenantUserWithDetails[]>('/tenant-users');
  }

  async getTenantUser(id: string): Promise<TenantUserWithDetails> {
    return this.client.get<TenantUserWithDetails>(`/tenant-users/${id}`);
  }

  async inviteUser(data: InviteUserRequest): Promise<TenantUser> {
    return this.client.post<TenantUser>('/tenant-users/invite', data);
  }

  async updateTenantUser(id: string, data: UpdateTenantUserRequest): Promise<TenantUser> {
    return this.client.put<TenantUser>(`/tenant-users/${id}`, data);
  }

  async removeTenantUser(id: string): Promise<void> {
    await this.client.delete(`/tenant-users/${id}`);
  }

  async acceptInvitation(token: string): Promise<TenantUser> {
    return this.client.post<TenantUser>('/tenant-users/accept-invitation', { token });
  }

  async resendInvitation(id: string): Promise<void> {
    await this.client.post(`/tenant-users/${id}/resend-invitation`, {});
  }
}
