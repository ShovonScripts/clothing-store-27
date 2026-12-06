<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\ApproveOrderAction;
use App\Actions\PlaceOrderAction;
use App\Actions\VerifyBkashPaymentAction;
use App\Data\CartLineData;
use App\Data\CheckoutData;
use App\Mail\OrderInvoiceMail;
use App\Models\Area;
use App\Models\Category;
use App\Models\Color;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SizeChart;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\MailConfigService;
use App\Services\OrderInvoiceMailer;
use App\Services\PricingService;
use App\Services\SettingsService;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DeliveryZoneSeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Database\Seeders\SizeChartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class InvoiceAndSmtpTest extends TestCase
{
    use RefreshDatabase;

    protected District $district;

    protected Area $area;

    protected ProductVariant $variant;

    protected User $owner;

    protected User $customerUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingsSeeder::class);
        $this->seed(PageSeeder::class);
        $this->seed(DistrictSeeder::class);
        $this->seed(AreaSeeder::class);
        $this->seed(DeliveryZoneSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        $this->district = District::where('is_active', true)->where('zone', 'inside_dhaka')->firstOrFail();
        $this->area = Area::where('is_active', true)->where('district_id', $this->district->id)->firstOrFail();
        $color = Color::where('is_active', true)->firstOrFail();
        $sizeChart = SizeChart::where('is_active', true)->firstOrFail();
        $category = Category::where('is_active', true)->whereNull('parent_id')->firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'size_chart_id' => $sizeChart->id,
            'is_active' => true,
            'price' => 125000, // ৳1,250.00
        ]);

        $this->variant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'L',
            'color_id' => $color->id,
            'stock' => 20,
            'is_active' => true,
        ]);

        $this->owner = User::factory()->create()->assignRole('owner');
        $this->customerUser = User::factory()->create();
    }

    protected function placeSampleOrder(?string $email = 'buyer@example.com', string $paymentMethod = 'cod'): Order
    {
        $lines = collect([new CartLineData(variantId: $this->variant->id, qty: 2)]);
        $pricing = app(PricingService::class)->calculate(
            $this->district->id,
            $this->area->id,
            null,
            $paymentMethod === 'bkash_send_money' ? 2 : 1,
            $lines,
            '01712345678'
        );

        $payload = [
            'name' => 'Karim Uddin',
            'phone' => '01712345678',
            'email' => $email,
            'district_id' => $this->district->id,
            'area_id' => $this->area->id,
            'address' => 'House 12, Road 4, Dhanmondi',
            'payment_method' => $paymentMethod,
            'coupon_code' => '',
            'note' => 'Please call before delivery',
            'idempotency_token' => (string) Str::uuid(),
            'total' => $pricing['total'],
            'clear_cart' => false,
        ];

        if ($paymentMethod === 'bkash_send_money') {
            $payload['bkash_trxid'] = strtoupper(Str::random(10));
            $payload['bkash_sender'] = '01712345678';
            $payload['bkash_amount'] = $pricing['total'];
        }

        $data = CheckoutData::fromRequest($payload, $lines, '127.0.0.1');

        return app(PlaceOrderAction::class)->execute($data);
    }

    #[Test]
    public function order_placement_assigns_invoice_number_and_emails_pdf_when_customer_has_email(): void
    {
        Mail::fake();

        $order = $this->placeSampleOrder('buyer@example.com');

        $this->assertNotNull($order->invoice_number);
        $this->assertSame('INV-'.$order->order_number, $order->invoice_number);

        Mail::assertSent(OrderInvoiceMail::class, function (OrderInvoiceMail $mail) use ($order): bool {
            $attachments = $mail->attachments();

            return $mail->hasTo('buyer@example.com')
                && $mail->order->is($order)
                && count($attachments) === 1;
        });

        $order->refresh();
        $this->assertNotNull($order->invoice_emailed_at);
        $this->assertSame('buyer@example.com', $order->invoice_emailed_to);
        $this->assertNull($order->invoice_email_error);
    }

    #[Test]
    public function order_placement_does_not_email_when_customer_email_is_missing(): void
    {
        Mail::fake();

        $order = $this->placeSampleOrder(null);

        Mail::assertNothingSent();
        $this->assertNull($order->fresh()->invoice_emailed_at);
    }

    #[Test]
    public function confirmed_trigger_sends_invoice_only_upon_order_confirmation(): void
    {
        Mail::fake();
        app(SettingsService::class)->set('invoice_auto_email_on', 'confirmed', 'string', 'invoice');

        $order = $this->placeSampleOrder('confirm@example.com', 'cod');
        Mail::assertNothingSent();

        app(ApproveOrderAction::class)->execute($order, $this->owner);

        Mail::assertSent(OrderInvoiceMail::class, function (OrderInvoiceMail $mail) use ($order): bool {
            return $mail->hasTo('confirm@example.com')
                && $mail->order->is($order)
                && $mail->trigger === 'confirmed';
        });
    }

    #[Test]
    public function bkash_verification_triggers_invoice_email_when_configured_for_confirmation(): void
    {
        Mail::fake();
        app(SettingsService::class)->set('invoice_auto_email_on', 'confirmed', 'string', 'invoice');

        $order = $this->placeSampleOrder('bkash@example.com', 'bkash_send_money');
        Mail::assertNothingSent();

        app(VerifyBkashPaymentAction::class)->execute($order, $this->owner);

        Mail::assertSent(OrderInvoiceMail::class, function (OrderInvoiceMail $mail) use ($order): bool {
            return $mail->hasTo('bkash@example.com')
                && $mail->order->is($order)
                && $mail->trigger === 'confirmed';
        });
    }

    #[Test]
    public function invoice_service_generates_valid_pdf_with_accurate_bdt_amounts(): void
    {
        Mail::fake();
        $order = $this->placeSampleOrder('pdf@example.com');

        $invoiceService = app(InvoiceService::class);
        $html = $invoiceService->renderHtml($order);

        // 2 * 1,250.00 = 2,500.00 + 70.00 delivery = 2,570.00 (never 250,000!)
        $this->assertStringContainsString('৳1,250.00', $html);
        $this->assertStringContainsString('৳2,500.00', $html);
        $this->assertStringContainsString('৳2,570.00', $html);
        $this->assertStringContainsString($order->getInvoiceNumber(), $html);

        $pdf = $invoiceService->generatePdf($order, markGenerated: true);
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertGreaterThan(5000, strlen($pdf));
        $this->assertStringContainsString('HindSiliguri-Regular', $pdf);
        $this->assertStringContainsString('HindSiliguri-Bold', $pdf);
        $this->assertNotNull($order->fresh()->invoice_generated_at);

        $bulkPdf = $invoiceService->generateBulkPdf(collect([$order]));
        $this->assertStringStartsWith('%PDF-', $bulkPdf);
    }

    #[Test]
    public function admin_and_customer_invoice_pdf_routes_enforce_access_control(): void
    {
        Mail::fake();
        $order = $this->placeSampleOrder('route@example.com');

        // Admin PDF & Bulk PDF routes
        $this->actingAs($this->owner)
            ->get(route('orders.invoice.pdf', $order))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $bulkUrl = URL::signedRoute('orders.invoice.bulk-pdf', ['ids' => (string) $order->id]);
        $this->actingAs($this->owner)
            ->get($bulkUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($this->customerUser)
            ->get(route('orders.invoice.pdf', $order))
            ->assertForbidden();

        // Customer PDF route requires either session or valid signature
        $this->get(route('orders.invoice.customer-pdf', $order))
            ->assertForbidden();

        $signedCustomerUrl = URL::temporarySignedRoute('orders.invoice.customer-pdf', now()->addMinutes(30), ['order' => $order->id]);
        $this->get($signedCustomerUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->withSession(['order_success_id' => $order->id])
            ->get(route('orders.invoice.customer-pdf', $order))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    #[Test]
    public function smtp_settings_encrypt_password_and_apply_runtime_mail_config(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('mail_enabled', true, 'bool', 'mail');
        $settings->set('mail_driver', 'smtp', 'string', 'mail');
        $settings->set('mail_host', 'smtp.example.com', 'string', 'mail');
        $settings->set('mail_port', 465, 'int', 'mail');
        $settings->set('mail_encryption', 'ssl', 'string', 'mail');
        $settings->set('mail_username', 'orders@example.com', 'string', 'mail');
        $settings->set('mail_password', 'super-secret-app-pass', 'encrypted', 'mail');
        $settings->set('mail_from_address', 'orders@example.com', 'string', 'mail');
        $settings->set('mail_from_name', 'R & M Fashion House', 'string', 'mail');

        $rawDbPassword = DB::table('settings')->where('key', 'mail_password')->value('value');
        $this->assertNotSame('super-secret-app-pass', $rawDbPassword);
        $this->assertSame('super-secret-app-pass', $settings->mailPassword());

        app(MailConfigService::class)->apply(forceInTests: true);

        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('smtp.example.com', config('mail.mailers.smtp.host'));
        $this->assertSame(465, config('mail.mailers.smtp.port'));
        $this->assertSame('orders@example.com', config('mail.mailers.smtp.username'));
        $this->assertSame('super-secret-app-pass', config('mail.mailers.smtp.password'));
        $this->assertSame('orders@example.com', config('mail.from.address'));
        $this->assertSame('R & M Fashion House', config('mail.from.name'));
    }

    #[Test]
    public function manual_order_invoice_mailer_sends_and_logs_activity(): void
    {
        Mail::fake();
        $order = $this->placeSampleOrder(null);

        $sent = app(OrderInvoiceMailer::class)->send(
            $order,
            recipientEmail: 'manual@example.com',
            trigger: 'manual',
            sentBy: $this->owner,
        );

        $this->assertTrue($sent);
        Mail::assertSent(OrderInvoiceMail::class, fn (OrderInvoiceMail $mail) => $mail->hasTo('manual@example.com'));

        $order->refresh();
        $this->assertSame('manual@example.com', $order->invoice_emailed_to);
        $this->assertNotNull($order->invoice_emailed_at);
    }
}
