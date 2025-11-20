<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // =========================
            // 🗂️ REQUESTS
            // =========================
            ['module' => 'Requests', 'action' => 'View', 'permission_key' => 'requests.view', 'description' => 'View all requests'],
            ['module' => 'Requests', 'action' => 'Create', 'permission_key' => 'requests.create', 'description' => 'Create new requests'],
            ['module' => 'Requests', 'action' => 'Edit', 'permission_key' => 'requests.edit', 'description' => 'Edit existing requests'],
            ['module' => 'Requests', 'action' => 'Delete', 'permission_key' => 'requests.delete', 'description' => 'Delete requests'],
            ['module' => 'Requests', 'action' => 'Approve', 'permission_key' => 'requests.approve', 'description' => 'Approve or reject requests'],
            ['module' => 'Requests', 'action' => 'Schedule', 'permission_key' => 'requests.schedule', 'description' => 'Schedule events for approved requests'],

            ['module' => 'Requests', 'action' => 'View Any Details', 'permission_key' => 'requests.view.details', 'description' => 'View the details of ANY request, even those not belonging to the user.'],
            ['module' => 'Requests', 'action' => 'View Own Details', 'permission_key' => 'requests.view.own', 'description' => 'View the details of ONLY their own created requests.'],


            // =========================
            // 📦 REQUEST ITEMS
            // =========================
            // ==========================

            ['module' => 'Request Items', 'action' => 'View', 'permission_key' => 'request_items.view', 'description' => 'View all request items'],
            ['module' => 'Request Items', 'action' => 'Create', 'permission_key' => 'request_items.create', 'description' => 'Add new request items'],
            ['module' => 'Request Items', 'action' => 'Edit', 'permission_key' => 'request_items.edit', 'description' => 'Edit or update request items'],
            ['module' => 'Request Items', 'action' => 'Delete', 'permission_key' => 'request_items.delete', 'description' => 'Delete request items'],
            ['module' => 'Request Items', 'action' => 'Approve', 'permission_key' => 'request_items.approve', 'description' => 'Approve individual request items'],
            ['module' => 'Request Items', 'action' => 'Reject', 'permission_key' => 'request_items.reject', 'description' => 'Reject individual request items'],


           // ==========================
            // 🔄 RETURNS MODULE
            // ==========================
            ['module' => 'Returns', 'action' => 'View', 'permission_key' => 'returns.view', 'description' => 'View all recorded returns'],
            ['module' => 'Returns', 'action' => 'Create View', 'permission_key' => 'returns.create.view', 'description' => 'Access the “Record Return” page'],
            ['module' => 'Returns', 'action' => 'Create', 'permission_key' => 'returns.create', 'description' => 'Record new returns in the system'],
            ['module' => 'Returns', 'action' => 'View Details', 'permission_key' => 'returns.details', 'description' => 'View detailed information about specific returns'],
            ['module' => 'Returns', 'action' => 'Verify', 'permission_key' => 'returns.verify', 'description' => 'Verify and confirm returned items'],
            ['module' => 'Returns', 'action' => 'Delete', 'permission_key' => 'returns.delete', 'description' => 'Delete return records'],

            // ==========================
            // 🧾 REQUEST STATUS LOGS MODULE
            // ==========================
            ['module' => 'Request Status Logs', 'action' => 'View', 'permission_key' => 'statuslogs.view', 'description' => 'View all request status logs'],
            ['module' => 'Request Status Logs', 'action' => 'Create View', 'permission_key' => 'statuslogs.create.view', 'description' => 'Access the “New Status Log” creation page'],
            ['module' => 'Request Status Logs', 'action' => 'Create', 'permission_key' => 'statuslogs.create', 'description' => 'Record a new request status update log'],
            ['module' => 'Request Status Logs', 'action' => 'View Details', 'permission_key' => 'statuslogs.details', 'description' => 'View details of a specific request status log'],
            ['module' => 'Request Status Logs', 'action' => 'Edit View', 'permission_key' => 'statuslogs.edit.view', 'description' => 'Access the “Edit Status Log” page'],
            ['module' => 'Request Status Logs', 'action' => 'Edit', 'permission_key' => 'statuslogs.edit', 'description' => 'Update an existing request status log'],
            ['module' => 'Request Status Logs', 'action' => 'Delete', 'permission_key' => 'statuslogs.delete', 'description' => 'Delete a request status log'],

            // ==========================
            // 📦 RETURN ITEMS MODULE
            // ==========================
            ['module' => 'Return Items', 'action' => 'Edit', 'permission_key' => 'returnitems.edit', 'description' => 'Update a return item’s condition or remarks'],
            ['module' => 'Return Items', 'action' => 'Delete', 'permission_key' => 'returnitems.delete', 'description' => 'Delete a return item from a return record'],




            // =========================
            // ⚙️ SERVICES
            // =========================
            ['module' => 'Services', 'action' => 'view', 'permission_key' => 'services.view', 'description' => 'View all services'],
            ['module' => 'Services', 'action' => 'create.view', 'permission_key' => 'services.create.view', 'description' => 'Access the Add Service form'],
            ['module' => 'Services', 'action' => 'create', 'permission_key' => 'services.create', 'description' => 'Create new service records'],
            ['module' => 'Services', 'action' => 'show', 'permission_key' => 'services.show', 'description' => 'View detailed service information'],
            ['module' => 'Services', 'action' => 'edit.view', 'permission_key' => 'services.edit.view', 'description' => 'Access the Edit Service form'],
            ['module' => 'Services', 'action' => 'edit', 'permission_key' => 'services.edit', 'description' => 'Update existing service information'],
            ['module' => 'Services', 'action' => 'delete', 'permission_key' => 'services.delete', 'description' => 'Delete services from the system'],

            // =========================
            // 👥 USERS & PERMISSIONS
            // =========================
            ['module' => 'Users', 'action' => 'view', 'permission_key' => 'users.view', 'description' => 'View all system users'],
            ['module' => 'Users', 'action' => 'create.view', 'permission_key' => 'users.create.view', 'description' => 'Access the Add User form'],
            ['module' => 'Users', 'action' => 'create', 'permission_key' => 'users.create', 'description' => 'Add new users to the system'],
            ['module' => 'Users', 'action' => 'edit.view', 'permission_key' => 'users.edit.view', 'description' => 'Access the Edit User form'],
            ['module' => 'Users', 'action' => 'edit', 'permission_key' => 'users.edit', 'description' => 'Update user details and roles'],
            ['module' => 'Users', 'action' => 'delete', 'permission_key' => 'users.delete', 'description' => 'Delete user accounts from the system'],
            ['module' => 'Users', 'action' => 'profile.update', 'permission_key' => 'users.profile.update', 'description' => 'Update own profile information'],

        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(
                ['permission_key' => $perm['permission_key']],
                $perm
            );
        }

        echo "✅ Permissions table seeded successfully.\n";
    }
}
