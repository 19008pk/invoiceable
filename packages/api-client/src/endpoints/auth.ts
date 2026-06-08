import { ApiClient } from '../client';
import type { AuthResponse, LoginRequest, RegisterRequest } from '@invoiceable/domain';

export class AuthEndpoints {
  constructor(private client: ApiClient) {}

  async login(credentials: LoginRequest): Promise<AuthResponse> {
    return this.client.post<AuthResponse>('/auth/login', credentials);
  }

  async register(data: RegisterRequest): Promise<AuthResponse> {
    return this.client.post<AuthResponse>('/auth/register', data);
  }

  async logout(): Promise<void> {
    await this.client.post('/auth/logout', {});
    this.client.clearToken();
  }

  async refreshToken(): Promise<AuthResponse> {
    return this.client.post<AuthResponse>('/auth/refresh', {});
  }

  async getCurrentUser() {
    return this.client.get('/auth/me');
  }

  async verifyEmail(token: string): Promise<void> {
    await this.client.post('/auth/verify-email', { token });
  }

  async requestPasswordReset(email: string): Promise<void> {
    await this.client.post('/auth/forgot-password', { email });
  }

  async resetPassword(token: string, password: string): Promise<void> {
    await this.client.post('/auth/reset-password', { token, password });
  }
}
