// Shared UI components will be added here
// This package provides cross-platform UI components for web and mobile

export interface UIComponentProps {
  className?: string;
  style?: Record<string, unknown>;
}

export interface ButtonProps extends UIComponentProps {
  variant?: 'primary' | 'secondary' | 'danger';
  size?: 'sm' | 'md' | 'lg';
  disabled?: boolean;
  onClick?: () => void;
}

export interface InputProps extends UIComponentProps {
  type?: string;
  placeholder?: string;
  value?: string | number;
  onChange?: (value: string | number) => void;
  disabled?: boolean;
}

export interface CardProps extends UIComponentProps {
  title?: string;
  children?: React.ReactNode;
}

export interface TableProps<T> extends UIComponentProps {
  columns: Array<{
    key: string;
    label: string;
  }>;
  data: T[];
  onRowClick?: (row: T) => void;
}
