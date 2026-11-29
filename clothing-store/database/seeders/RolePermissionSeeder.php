<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Dashboard
            'view_dashboard' => 'View Dashboard',

            // Orders
            'view_orders' => 'View Orders',
            'view_order_details' => 'View Order Details',
            'approve_orders' => 'Approve/Reject Orders',
            'verify_bkash_payments' => 'Verify/Reject bKash Payments',
            'payments.verify' => 'Verify/Reject bKash Payments (manual)',
            'change_order_status' => 'Change Order Status',
            'manage_order_courier' => 'Manage Courier/Consignment',
            'mark_cod_collected' => 'Mark COD Collected',
            'print_invoices' => 'Print Invoices',
            'print_packing_slips' => 'Print Packing Slips',
            'export_orders' => 'Export Orders',
            'cancel_orders' => 'Cancel Orders',

            // Products
            'view_products' => 'View Products',
            'create_products' => 'Create Products',
            'edit_products' => 'Edit Products',
            'delete_products' => 'Delete Products',
            'manage_product_stock' => 'Manage Product Stock',
            'view_cost_price' => 'View Cost Price',

            // Categories
            'view_categories' => 'View Categories',
            'manage_categories' => 'Manage Categories',

            // Colors
            'view_colors' => 'View Colors',
            'manage_colors' => 'Manage Colors',

            // Size Charts
            'view_size_charts' => 'View Size Charts',
            'manage_size_charts' => 'Manage Size Charts',

            // Banners
            'view_banners' => 'View Banners',
            'manage_banners' => 'Manage Banners',

            // Pages
            'view_pages' => 'View Pages',
            'manage_pages' => 'Manage Pages',

            // Customers
            'view_customers' => 'View Customers',
            'manage_customers' => 'Manage Customers',
            'blacklist_customers' => 'Blacklist/Unblacklist Customers',

            // Coupons
            'view_coupons' => 'View Coupons',
            'manage_coupons' => 'Manage Coupons',

            // Settings
            'view_settings' => 'View Settings',
            'manage_settings' => 'Manage Settings',
            'manage_payment_settings' => 'Manage Payment Settings',
            'manage_delivery_settings' => 'Manage Delivery Settings',

            // SEO
            'view_seo' => 'View SEO',
            'manage_seo' => 'Manage SEO',

            // Delivery
            'view_delivery_zones' => 'View Delivery Zones',
            'manage_delivery_zones' => 'Manage Delivery Zones',
            'view_districts' => 'View Districts',
            'manage_districts' => 'Manage Districts',

            // Users & Roles
            'view_users' => 'View Users',
            'manage_users' => 'Manage Users',
            'view_roles' => 'View Roles',
            'manage_roles' => 'Manage Roles',

            // Reports
            'view_reports' => 'View Reports',
            'view_profit_reports' => 'View Profit Reports',

            // Activity Log
            'view_activity_log' => 'View Activity Log',
        ];

        foreach ($permissions as $name => $label) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // Create single admin role with all permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // Remove old roles if they exist
        Role::whereIn('name', ['owner', 'manager', 'staff'])->delete();

        $this->command?->info('Admin role with all permissions seeded.');
    }
}