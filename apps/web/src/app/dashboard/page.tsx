'use client';

import { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import { getAuthContext, User, Tenant } from '@/lib/auth';

export default function DashboardPage() {
  const router = useRouter();
  const [user, setUser] = useState<User | null>(null);
  const [tenants, setTenants] = useState<Tenant[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const auth = getAuthContext();
    if (!auth.isAuthenticated) {
      router.push('/auth/login');
      return;
    }

    setUser(auth.user);
    setTenants(auth.tenants);
    setLoading(false);
  }, [router]);

  if (loading) {
    return <div className="text-center py-8">Loading...</div>;
  }

  if (!user) {
    return <div className="text-center py-8">Please log in</div>;
  }

  return (
    <div>
      <h2 className="text-3xl font-bold mb-8">Welcome, {user.name}!</h2>

      <div className="grid grid-cols-3 gap-4 mb-8">
        <div className="bg-white rounded-lg shadow p-6">
          <p className="text-gray-600">Email</p>
          <p className="text-xl font-semibold">{user.email}</p>
        </div>
        <div className="bg-white rounded-lg shadow p-6">
          <p className="text-gray-600">Organizations</p>
          <p className="text-3xl font-bold">{tenants.length}</p>
        </div>
        <div className="bg-white rounded-lg shadow p-6">
          <p className="text-gray-600">User ID</p>
          <p className="text-xl font-semibold">#{user.id}</p>
        </div>
      </div>

      <div className="bg-white rounded-lg shadow p-6">
        <h3 className="text-xl font-bold mb-4">Your Organizations</h3>
        {tenants.length === 0 ? (
          <p className="text-gray-500">No organizations found.</p>
        ) : (
          <div className="space-y-3">
            {tenants.map((tenant) => (
              <div key={tenant.id} className="border rounded-lg p-4">
                <div className="flex justify-between items-start">
                  <div>
                    <p className="font-semibold text-lg">{tenant.name}</p>
                    <p className="text-sm text-gray-500">{tenant.slug}</p>
                  </div>
                  <span className="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                    {tenant.status}
                  </span>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
