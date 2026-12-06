<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Language\LanguageToFont;
use Mpdf\Mpdf;

class InvoiceService
{
    public function __construct(
        protected SettingsService $settings,
    ) {}

    /**
     * Prepare view data for an order invoice.
     *
     * @return array<string, mixed>
     */
    public function prepareViewData(Order $order): array
    {
        $order->loadMissing([
            'items.combo',
            'customer',
            'shippingDistrict',
            'shippingArea',
            'coupon',
            'payment',
        ]);

        return [
            'order' => $order,
            'invoiceNumber' => $order->getInvoiceNumber(),
            'storeName' => $this->settings->storeName(),
            'storeAddress' => (string) $this->settings->get('store_address', config('store.address', '')),
            'storePhone' => $this->settings->storePhone(),
            'storeEmail' => (string) $this->settings->get('store_email', config('store.email', '')),
            'storeWebsite' => (string) $this->settings->get('store_website', config('app.url', '')),
            'logoDataUri' => $this->resolveLogoDataUri(),
            'showPaymentDetails' => $this->settings->invoiceShowPaymentDetails(),
            'footerNote' => $this->settings->invoiceFooterNote(),
            'terms' => $this->settings->invoiceTerms(),
            'paperSize' => $this->settings->invoicePaperSize(),
        ];
    }

    /**
     * Render the PDF-optimized HTML for an order invoice.
     */
    public function renderPdfHtml(Order $order): string
    {
        return view('orders.invoice-pdf', $this->prepareViewData($order))->render();
    }

    /**
     * Render the browser-printable HTML view for an order invoice.
     */
    public function renderHtml(Order $order): string
    {
        return view('orders.invoice', $this->prepareViewData($order))->render();
    }

    /**
     * Generate a PDF binary string for a single order invoice.
     */
    public function generatePdf(Order $order, bool $markGenerated = false): string
    {
        $mpdf = $this->makeMpdf();
        $data = $this->prepareViewData($order);

        $mpdf->SetTitle(__('Invoice').' '.$data['invoiceNumber']);
        $mpdf->SetAuthor((string) $data['storeName']);
        $mpdf->SetCreator((string) $data['storeName']);

        $mpdf->WriteHTML(view('orders.invoice-pdf', $data)->render());

        if ($markGenerated && $order->invoice_generated_at === null) {
            $order->forceFill(['invoice_generated_at' => now()])->saveQuietly();
        }

        return $mpdf->Output('', 'S');
    }

    /**
     * Generate a combined multi-page PDF binary string for multiple orders.
     *
     * @param  Collection<int, Order>  $orders
     */
    public function generateBulkPdf(Collection $orders): string
    {
        $mpdf = $this->makeMpdf();
        $storeName = $this->settings->storeName();

        $mpdf->SetTitle(__('Invoices'));
        $mpdf->SetAuthor($storeName);
        $mpdf->SetCreator($storeName);

        foreach ($orders->values() as $index => $order) {
            if ($index > 0) {
                $mpdf->AddPage();
            }

            $data = $this->prepareViewData($order);
            $mpdf->WriteHTML(view('orders.invoice-pdf', $data)->render());
        }

        return $mpdf->Output('', 'S');
    }

    public function filename(Order $order): string
    {
        $safeNumber = preg_replace('/[^A-Za-z0-9_-]/', '', $order->getInvoiceNumber()) ?: $order->order_number;

        return "invoice-{$safeNumber}.pdf";
    }

    protected function makeMpdf(): Mpdf
    {
        $tempDir = storage_path('app/mpdf-temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $paperSize = strtoupper($this->settings->invoicePaperSize());
        $format = in_array($paperSize, ['A4', 'A5'], true) ? $paperSize : 'A4';
        $isA5 = $format === 'A5';

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $fontData = $defaultFontConfig['fontdata'];

        $customFontDir = resource_path('fonts');
        $hasHindSiliguri = is_dir($customFontDir)
            && is_file($customFontDir.DIRECTORY_SEPARATOR.'HindSiliguri-Regular.ttf')
            && is_file($customFontDir.DIRECTORY_SEPARATOR.'HindSiliguri-Bold.ttf');

        if ($hasHindSiliguri) {
            $fontDirs[] = $customFontDir;
            $fontData['hindsiliguri'] = [
                'R' => 'HindSiliguri-Regular.ttf',
                'B' => 'HindSiliguri-Bold.ttf',
                'I' => 'HindSiliguri-Regular.ttf',
                'BI' => 'HindSiliguri-Bold.ttf',
                'useOTL' => 0xFF,
            ];
        }

        $languageToFont = new class extends LanguageToFont
        {
            public function getLanguageOptions($llcc, $adobeCJK)
            {
                if (in_array(strtolower((string) $llcc), ['bn', 'ben', 'as', 'asm'], true)) {
                    return [false, 'hindsiliguri'];
                }

                return parent::getLanguageOptions($llcc, $adobeCJK);
            }
        };

        $config = [
            'mode' => 'utf-8',
            'format' => $format,
            'default_font' => 'freesans',
            'default_font_size' => $isA5 ? 9 : 10,
            'margin_left' => $isA5 ? 10 : 14,
            'margin_right' => $isA5 ? 10 : 14,
            'margin_top' => $isA5 ? 10 : 14,
            'margin_bottom' => $isA5 ? 14 : 16,
            'tempDir' => $tempDir,
            'fontDir' => $fontDirs,
            'fontdata' => $fontData,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ];

        if ($hasHindSiliguri) {
            $config['languageToFont'] = $languageToFont;
            $config['backupSubsFont'] = ['hindsiliguri'];
            $config['useSubstitutions'] = true;
        }

        return new Mpdf($config);
    }

    protected function resolveLogoDataUri(): ?string
    {
        if (! $this->settings->invoiceShowLogo()) {
            return null;
        }

        $logo = (string) $this->settings->get('store_logo', '');
        $candidates = [];

        if ($logo !== '') {
            $cleanPath = ltrim(str_replace(['/storage/', '\\'], ['', '/'], $logo), '/');
            $candidates[] = Storage::disk('public')->path($cleanPath);
            $candidates[] = public_path('storage/'.$cleanPath);
        }

        $candidates[] = public_path('storage/branding/store-logo.png');

        foreach ($candidates as $path) {
            if (is_string($path) && is_file($path) && is_readable($path)) {
                $mime = mime_content_type($path) ?: 'image/png';
                $contents = file_get_contents($path);
                if ($contents !== false) {
                    return 'data:'.$mime.';base64,'.base64_encode($contents);
                }
            }
        }

        return null;
    }
}
