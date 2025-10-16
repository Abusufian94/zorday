<?php
namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Order::with('user');

        if(!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if(!empty($this->filters['payment_method'])) {
            $query->where('payment_method', $this->filters['payment_method']);
        }

        return $query->get()->map(fn($order) => [
            'Order ID' => $order->id,
            'Customer' => $order->user->name ?? 'Guest',
            'Payment Method' => ucfirst($order->payment_method),
            'Status' => ucfirst($order->status),
            'Subtotal' => $order->subtotal,
            'Tax' => $order->tax,
            'Total' => $order->total,
            'Created At' => $order->created_at->format('Y-m-d H:i'),
        ]);
    }

    public function headings(): array
    {
        return ['Order ID','Customer','Payment Method','Status','Subtotal','Tax','Total','Created At'];
    }
}
