<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::with('user');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->payment_method);
            }

            return DataTables::of($query)
                ->addColumn('customer', fn($order) => $order->user->name ?? 'Guest')
                ->addColumn('action', function($order) {
                    $viewUrl = route('admin.orders.show', $order->id);
                    $pdfUrl  = route('admin.orders.pdf', $order->id);

                    return '
                        <a href="'.$viewUrl.'" class="btn btn-sm btn-primary" title="View Order">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="'.$pdfUrl.'" class="btn btn-sm btn-danger" target="_blank" title="Download PDF">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    ';
                })
                ->editColumn('created_at', fn($order) => $order->created_at->format('Y-m-d H:i'))
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.orders.index');
}


    public function export(Request $request)
    {
        $filters = $request->only(['status', 'payment_method']);
        return Excel::download(new OrdersExport($filters), 'orders.xlsx');
    }



    public function show(Order $order)
    {
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }

    public function exportPdf(Order $order)
    {
        $pdf = Pdf::loadView('admin.orders.pdfview', compact('order'));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('order_'.$order->id.'.pdf');
    }


}
