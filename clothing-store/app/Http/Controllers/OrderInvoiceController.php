<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OrderInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceService $invoiceService,
    ) {}

    public function show(Order $order): Response
    {
        Gate::authorize('print', $order);

        return response($this->invoiceService->renderHtml($order));
    }

    public function pdf(Order $order): Response
    {
        Gate::authorize('print', $order);

        $pdf = $this->invoiceService->generatePdf($order, markGenerated: true);
        $filename = $this->invoiceService->filename($order);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$filename}\"",
        ]);
    }

    public function bulkPdf(Request $request): Response
    {
        Gate::authorize('print', Order::class);

        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn (string $id): int => (int) trim($id))
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values();

        abort_if($ids->isEmpty(), 404, 'No orders selected.');

        $orders = Order::query()
            ->whereIn('id', $ids)
            ->orderByDesc('created_at')
            ->get();

        abort_if($orders->isEmpty(), 404, 'No matching orders found.');

        $pdf = $this->invoiceService->generateBulkPdf($orders);
        $filename = 'invoices-'.now()->format('Y-m-d-His').'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function customerPdf(Request $request, Order $order): Response
    {
        $hasValidSession = (int) session('order_success_id') === (int) $order->getKey();
        $hasValidSignature = $request->hasValidSignature();

        abort_unless($hasValidSession || $hasValidSignature, 403);

        $pdf = $this->invoiceService->generatePdf($order, markGenerated: true);
        $filename = $this->invoiceService->filename($order);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
