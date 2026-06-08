export interface TenantUser {
  id: string;
  tenantId: string;
  userId: string;
  role: TenantUserRole;
  isActive: boolean;
  invitedAt?: Date;
  joinedAt?: Date;
  createdAt: Date;
  updatedAt: Date;
}

export enum TenantUserRole {
  OWNER = 'OWNER',
  ADMIN = 'ADMIN',
  MEMBER = 'MEMBER',
}

export interface InviteUserRequest {
  email: string;
  role: TenantUserRole;
}

export interface UpdateTenantUserRequest {
  role?: TenantUserRole;
  isActive?: boolean;
}

export interface TenantUserWithDetails extends TenantUser {
  user: {
    id: string;
    name: string;
    email: string;
  };
}
