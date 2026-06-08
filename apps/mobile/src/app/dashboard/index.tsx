import { View, Text, TouchableOpacity, StyleSheet, FlatList } from 'react-native';
import { useState, useEffect } from 'react';
import { Link } from 'expo-router';

interface StatItem {
  label: string;
  value: number;
}

export default function DashboardScreen() {
  const [stats, setStats] = useState<StatItem[]>([
    { label: 'Organizations', value: 0 },
    { label: 'Users', value: 0 },
    { label: 'Invoices', value: 0 },
  ]);

  useEffect(() => {
    // Fetch stats from API
    const fetchStats = async () => {
      try {
        // Replace with actual API call
        setStats([
          { label: 'Organizations', value: 2 },
          { label: 'Users', value: 5 },
          { label: 'Invoices', value: 12 },
        ]);
      } catch (error) {
        console.error('Failed to fetch stats:', error);
      }
    };

    fetchStats();
  }, []);

  const navigationItems = [
    { label: 'Organizations', href: '/dashboard/tenants' },
    { label: 'Users', href: '/dashboard/users' },
    { label: 'Settings', href: '/dashboard/settings' },
  ];

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <Text style={styles.title}>Dashboard</Text>
      </View>

      <FlatList
        data={stats}
        keyExtractor={(item) => item.label}
        renderItem={({ item }) => (
          <View style={styles.statCard}>
            <Text style={styles.statLabel}>{item.label}</Text>
            <Text style={styles.statValue}>{item.value}</Text>
          </View>
        )}
        scrollEnabled={false}
        contentContainerStyle={styles.statsContainer}
      />

      <View style={styles.navigation}>
        {navigationItems.map((item) => (
          <Link key={item.label} href={item.href} asChild>
            <TouchableOpacity style={styles.navItem}>
              <Text style={styles.navText}>{item.label}</Text>
            </TouchableOpacity>
          </Link>
        ))}
      </View>

      <TouchableOpacity style={styles.logoutButton}>
        <Text style={styles.logoutText}>Logout</Text>
      </TouchableOpacity>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f9fafb',
    paddingHorizontal: 16,
    paddingTop: 16,
  },
  header: {
    marginBottom: 24,
  },
  title: {
    fontSize: 28,
    fontWeight: 'bold',
    color: '#111827',
  },
  statsContainer: {
    gap: 12,
    marginBottom: 32,
  },
  statCard: {
    backgroundColor: '#ffffff',
    borderRadius: 12,
    padding: 16,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  statLabel: {
    fontSize: 14,
    color: '#6b7280',
  },
  statValue: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#111827',
  },
  navigation: {
    gap: 8,
    marginBottom: 32,
  },
  navItem: {
    backgroundColor: '#2563eb',
    borderRadius: 8,
    paddingVertical: 12,
    paddingHorizontal: 16,
  },
  navText: {
    color: '#ffffff',
    fontSize: 16,
    fontWeight: '600',
  },
  logoutButton: {
    backgroundColor: '#ef4444',
    borderRadius: 8,
    paddingVertical: 12,
    alignItems: 'center',
  },
  logoutText: {
    color: '#ffffff',
    fontSize: 16,
    fontWeight: '600',
  },
});
