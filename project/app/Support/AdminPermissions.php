<?php

namespace App\Support;

use App\Models\User;

/**
 * The admin permissions and the four starting roles.
 * A Super Admin can change role permissions later from the admin panel;
 * Super Admins always pass every check (see AppServiceProvider).
 */
final class AdminPermissions
{
    /** @return array<string, string> permission => description */
    public static function all(): array
    {
        return [
            'dashboard.view' => 'View the dashboard',
            'dashboard.sales' => 'See sales figures on the dashboard',
            'products.view' => 'View products',
            'products.manage' => 'Create and edit products, screenshots and features',
            'pricing.view' => 'View pricing packages',
            'pricing.manage' => 'Edit pricing packages and prices',
            'content.manage' => 'Edit services, portfolio, FAQ and pages',
            'applications.view' => 'View campaign applications',
            'applications.manage' => 'Review and select campaign applications',
            'applications.delete' => 'Delete campaign applications',
            'messages.view' => 'View contact messages',
            'messages.manage' => 'Update contact messages',
            'messages.delete' => 'Delete contact messages',
            'customers.view' => 'View customers',
            'customers.manage' => 'Create and edit customers',
            'orders.view' => 'View orders',
            'orders.manage' => 'Create and edit orders',
            'orders.delete' => 'Delete orders',
            'payments.view' => 'View payments',
            'payments.record' => 'Record payments',
            'payments.verify' => 'Verify or reject payments',
            'delivery.view' => 'View installations and custom requests',
            'delivery.manage' => 'Manage installations and custom requests',
            'settings.view' => 'View site settings',
            'settings.manage' => 'Edit site settings',
            'users.manage' => 'Add and edit employees and their logins',
            'activity.view' => 'View the activity log',
        ];
    }

    /**
     * The permissions grouped by area, for the role editor.
     *
     * @return array<string, array<string, string>> area => [permission => description]
     */
    public static function grouped(): array
    {
        $areas = [
            'dashboard' => 'Dashboard', 'orders' => 'Orders', 'customers' => 'Customers', 'payments' => 'Payments',
            'delivery' => 'Installations and customizations', 'products' => 'Products', 'pricing' => 'Pricing',
            'content' => 'Website content', 'applications' => 'Campaign applications', 'messages' => 'Messages and inbox',
            'settings' => 'Settings and integrations', 'users' => 'Employees', 'activity' => 'Activity log',
        ];

        $groups = [];
        foreach (self::all() as $name => $description) {
            $prefix = strtok($name, '.');
            $groups[$areas[$prefix] ?? ucfirst($prefix)][$name] = $description;
        }

        return $groups;
    }

    /** @return array<string, list<string>> role => permissions (Super Admin gets everything) */
    public static function roles(): array
    {
        $all = array_keys(self::all());

        return [
            User::SUPER_ADMIN => $all,
            'Manager' => array_values(array_diff($all, [
                'applications.delete', 'messages.delete', 'orders.delete', 'settings.manage', 'users.manage',
            ])),
            'Sales' => [
                'dashboard.view', 'dashboard.sales', 'products.view', 'pricing.view',
                'applications.view', 'applications.manage', 'messages.view', 'messages.manage',
                'customers.view', 'customers.manage', 'orders.view', 'orders.manage',
                'payments.view', 'payments.record', 'delivery.view',
            ],
            'Content Editor' => [
                'dashboard.view', 'products.view', 'products.manage', 'content.manage',
            ],
        ];
    }
}
