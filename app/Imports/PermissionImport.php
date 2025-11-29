<?php

namespace App\Imports;

use Spatie\Permission\Models\Permission;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Auth;

class PermissionImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Skip if row is empty
        if (empty($row['permission_name']) && empty($row['name'])) {
            return null;
        }

        $permissionName = $row['permission_name'] ?? $row['name'] ?? null;
        $groupName = $row['group_name'] ?? null;

        if (!$permissionName) {
            return null;
        }

        // Check if permission already exists
        $existingPermission = Permission::where('name', $permissionName)->first();
        if ($existingPermission) {
            return null; // Skip duplicate permissions
        }

        return new Permission([
            'name' => $permissionName,
            'group_name' => $groupName,
            'guard_name' => 'web',
            'created_by' => Auth::id(), // Use session user ID
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'permission_name' => 'required|string',
            'group_name' => 'required|string',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'permission_name.required' => 'Permission name is required',
            'group_name.required' => 'Group name is required',
        ];
    }

    /**
     * Custom handling for empty rows
     */
    public function headingRow(): int
    {
        return 1; // First row is header
    }
}