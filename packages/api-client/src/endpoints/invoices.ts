import { ApiClient } from '../client';
import type {
  Invoice,
  CreateInvoiceRequest,
  UpdateInvoiceRequest,
  InvoiceLineItem
} from '@invoiceable/domain';

export class InvoicesEndpoints {
  constructor(private client: ApiClient) {}

  async list(page = 1, limit = 20): Promise<{ data: Invoice[]; total: number }> {
    return this.client.get(`/invoices?page=${page}&limit=${limit}`);
  }

  async get(id: string): Promise<Invoice> {
    return this.client.get<Invoice>(`/invoices/${id}`);
  }

  async create(data: CreateInvoiceRequest): Promise<Invoice> {
    return this.client.post<Invoice>('/invoices', data);
  }

  async update(id: string, data: UpdateInvoiceRequest): Promise<Invoice> {
    return this.client.put<Invoice>(`/invoices/${id}`, data);
  }

  async delete(id: string): Promise<void> {
    await this.client.delete(`/invoices/${id}`);
  }

  async getLineItems(id: string): Promise<InvoiceLineItem[]> {
    return this.client.get<InvoiceLineItem[]>(`/invoices/${id}/line-items`);
  }

  async addLineItem(id: string, item: Omit<InvoiceLineItem, 'id' | 'invoiceId' | 'createdAt' | 'updatedAt'>): Promise<InvoiceLineItem> {
    return this.client.post<InvoiceLineItem>(`/invoices/${id}/line-items`, item);
  }

  async updateLineItem(invoiceId: string, itemId: string, item: Partial<InvoiceLineItem>): Promise<InvoiceLineItem> {
    return this.client.put<InvoiceLineItem>(`/invoices/${invoiceId}/line-items/${itemId}`, item);
  }

  async deleteLineItem(invoiceId: string, itemId: string): Promise<void> {
    await this.client.delete(`/invoices/${invoiceId}/line-items/${itemId}`);
  }

  async send(id: string): Promise<void> {
    await this.client.post(`/invoices/${id}/send`, {});
  }

  async markAsPaid(id: string, amountPaid: number): Promise<Invoice> {
    return this.client.post<Invoice>(`/invoices/${id}/mark-paid`, { amountPaid });
  }

  async cancel(id: string): Promise<Invoice> {
    return this.client.post<Invoice>(`/invoices/${id}/cancel`, {});
  }

  async generatePdf(id: string): Promise<Blob> {
    const response = await this.client.get(`/invoices/${id}/pdf`, {
      responseType: 'blob',
    });
    return response as unknown as Blob;
  }
}
