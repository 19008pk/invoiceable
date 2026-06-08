'use client';

import Link from 'next/link';

export default function DashboardLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <div className="min-h-screen bg-gray-50">
      <nav className="bg-white border-b">
        <div className="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
          <h1 className="text-2xl font-bold">Invoiceable</h1>
          <div className="space-x-4">
            <Link href="/dashboard" className="text-gray-700 hover:text-gray-900">
              Dashboard
            </Link>
            <Link href="/dashboard/tenants" className="text-gray-700 hover:text-gray-900">
              Organizations
            </Link>
            <Link href="/dashboard/users" className="text-gray-700 hover:text-gray-900">
              Users
            </Link>
            <Link href="/dashboard/settings" className="text-gray-700 hover:text-gray-900">
              Settings
            </Link>
            <button className="text-red-600 hover:text-red-700">Logout</button>
          </div>
        </div>
      </nav>
      <main className="max-w-7xl mx-auto p-8">{children}</main>
    </div>
  );
}
