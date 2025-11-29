<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VendorMenuPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;

class VendorMenuPermissionController extends Controller
{
    // View page
    public function index()
    {
        // Only super admin can access
        if (Auth::user()->is_admin != 1) {
            abort(403, 'Unauthorized action.');
        }
        
        $vendors = User::where('is_admin', 2)->get();
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();
        
        return view('components.vendor_menu.vendor_menu_permissions', compact('vendors', 'permissions', 'permission_groups'));
    }

    // Get all vendors with permissions
    public function getAllVendorPermissions()
    {
        try {
            if (Auth::user()->is_admin != 1) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $vendorsWithPermissions = User::where('is_admin', 2)
                ->with(['vendorMenuPermissions.permission'])
                ->get()
                ->map(function($vendor) {
                    return [
                        'vendor_id' => $vendor->id,
                        'vendor_name' => $vendor->firstName . ' ' . $vendor->lastName,
                        'vendor_email' => $vendor->email,
                        'permissions' => $vendor->vendorMenuPermissions->map(function($vmp) {
                            return [
                                'id' => $vmp->id,
                                'permission_name' => $vmp->permission->name,
                                'permission_group' => $vmp->permission->group_name
                            ];
                        })
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $vendorsWithPermissions
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching vendor permissions: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
    }

    // Get specific vendor permissions for editing
    public function getVendorPermissions($vendorId)
    {
        try {
            if (Auth::user()->is_admin != 1) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $vendor = User::where('id', $vendorId)
                ->where('is_admin', 2)
                ->first();

            if (!$vendor) {
                return response()->json(['error' => 'Vendor not found'], 404);
            }

            $permissions = VendorMenuPermission::where('user_id', $vendorId)
                ->with('permission')
                ->get()
                ->pluck('permission.name')
                ->toArray();

            return response()->json([
                'success' => true,
                'vendor' => [
                    'id' => $vendor->id,
                    'name' => $vendor->firstName . ' ' . $vendor->lastName,
                    'email' => $vendor->email
                ],
                'permissions' => $permissions
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching vendor permissions: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
    }

    // Store/Update vendor permissions


    public function storeVendorPermissions(Request $request)
    {
        
        DB::beginTransaction();
        
        try {
            if (Auth::user()->is_admin != 1) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $request->validate([
                'vendor_id' => 'required|exists:users,id',
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|exists:permissions,name'
            ]);

            $vendor = User::where('id', $request->vendor_id)
                ->where('is_admin', 2)
                ->first();

            if (!$vendor) {
                return response()->json(['error' => 'Vendor not found'], 404);
            }

            // Delete existing permissions
            VendorMenuPermission::where('user_id', $request->vendor_id)->delete();

            // Add new permissions
            if ($request->has('permissions') && !empty($request->permissions)) {
                foreach ($request->permissions as $permissionName) {
                    $permission = Permission::where('name', $permissionName)->first();
                    
                    if ($permission) {
                        VendorMenuPermission::create([
                            'user_id' => $request->vendor_id,
                            'permission_id' => $permission->id,
                            'created_by' => Auth::id()
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Vendor menu permissions updated successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing vendor permissions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update permissions: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete all permissions for a vendor
    public function deleteVendorPermissions($vendorId)
    {
        DB::beginTransaction();
        
        try {
            if (Auth::user()->is_admin != 1) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $vendor = User::where('id', $vendorId)
                ->where('is_admin', 2)
                ->first();

            if (!$vendor) {
                return response()->json(['error' => 'Vendor not found'], 404);
            }

            VendorMenuPermission::where('user_id', $vendorId)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'All vendor permissions removed successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting vendor permissions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete permissions'
            ], 500);
        }
    }
}