<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PermissionExport;
use App\Imports\PermissionImport;
use App\Models\User;
use App\Models\UserRolePermissionList;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\Validation\ValidationException;
use Nette\Utils\Json;

class RoleController extends Controller
{
    public function AllPermission(){
        $permissions = Permission::latest()->get();
        return view('pages.dashboard.permission-page',compact('permissions'));
    }

    public function PermissionList()
    {
        try {
            // Check if user is authenticated via session
            if (!auth()->check()) {
                return response()->json(['error' => 'Authentication required'], 401);
            }

            // Check if user is superadmin (is_admin = 1)
            if (auth()->user()->is_admin != 1) {
                return response()->json(['error' => 'Unauthorized access'], 403);
            }

            $permissions = DB::table('permissions')
                ->select('id', 'name', 'group_name', 'created_at')
                ->latest()
                ->get();
                
            return response()->json($permissions);
            
        } catch (\Exception $e) {
            Log::error('Error fetching permissions list: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }

    public function PermissionStore(Request $request)
    {
        try {
            // Check session authentication
            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }

            // Check if user is superadmin (is_admin = 1)
            if (auth()->user()->is_admin != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access. Only superadmin can create permissions.'
                ], 403);
            }

            // Manual validation
            $errors = [];
            
            // Check required fields
            if (empty($request->name) || !is_string($request->name)) {
                $errors[] = 'Permission name is required and must be a string';
            }
            
            if (empty($request->group_name) || !is_string($request->group_name)) {
                $errors[] = 'Group name is required and must be a string';
            }
            
            // Check if permission name already exists using DB facade
            if (!empty($request->name)) {
                $existingPermission = DB::table('permissions')
                    ->where('name', $request->name)
                    ->first();
                    
                if ($existingPermission) {
                    $errors[] = 'Permission name already exists';
                }
            }
            
            // If there are errors, return them
            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Validation failed',
                    'messages' => $errors
                ], 422);
            }

            // Create permission using DB facade
            $permissionId = DB::table('permissions')->insertGetId([
                'name' => $request->name,
                'guard_name' => 'web',
                'group_name' => $request->group_name,
                'created_by' => auth()->id(), // Use session user ID
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Get the created permission
            $permission = DB::table('permissions')->where('id', $permissionId)->first();

            return response()->json([
                'success' => true,
                'message' => 'Permission created successfully',
                'data' => $permission
            ], 201);

        } catch (\Exception $e) {
            Log::error('Permission creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to create permission',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function PermissionEdit(Request $request)
    {
        try {
            // Check session authentication
            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }

            // Check if user is superadmin (is_admin = 1)
            if (auth()->user()->is_admin != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $id = $request->query('id');
            if(!$id){
                return response()->json([
                    'success' => false, 
                    'message' => 'Permission ID is required'
                ], 400);
            } 

            $permission = DB::table('permissions')->where('id', $id)->first();
            if (!$permission) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission not found'
                ], 404);  
            }

            return response()->json([
                'success' => true,
                'data' => $permission
            ]);

        } catch (\Exception $e) {
            Log::error('Permission edit error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch permission'
            ], 500);
        }
    }

    public function PermissionUpdate(Request $request)
    {
        try {
            // Check session authentication
            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }

            // Check if user is superadmin (is_admin = 1)
            if (auth()->user()->is_admin != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $id = $request->id;
            if(!$id){
                return response()->json([
                    'success' => false, 
                    'message' => 'Permission ID is required'
                ], 400);
            }

            // Manual validation
            $errors = [];
            
            if (empty($request->name) || !is_string($request->name)) {
                $errors[] = 'Permission name is required and must be a string';
            }
            
            if (empty($request->group_name) || !is_string($request->group_name)) {
                $errors[] = 'Group name is required and must be a string';
            }
            
            // Check if permission name already exists (excluding current permission)
            if (!empty($request->name)) {
                $existingPermission = DB::table('permissions')
                    ->where('name', $request->name)
                    ->where('id', '!=', $id)
                    ->first();
                    
                if ($existingPermission) {
                    $errors[] = 'Permission name already exists';
                }
            }
            
            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ], 422);
            }

            // Update permission
            $updated = DB::table('permissions')
                ->where('id', $id)
                ->update([
                    'name' => $request->name,
                    'group_name' => $request->group_name,
                    'updated_at' => now(),
                ]);

            if ($updated) {
                $permission = DB::table('permissions')->where('id', $id)->first();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Permission updated successfully',
                    'data' => $permission
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update permission'
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Permission update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update permission'
            ], 500);
        }
    }

    public function PermissionDelete(Request $request)
    {
        try {
            // Check session authentication
            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }

            // Check if user is superadmin (is_admin = 1)
            if (auth()->user()->is_admin != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $id = $request->id;
            if(!$id){
                return response()->json([
                    'success' => false, 
                    'message' => 'Permission ID is required'
                ], 400);
            }

            // Check if permission exists
            $permission = DB::table('permissions')->where('id', $id)->first();
            if (!$permission) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission not found'
                ], 404);  
            }

            // Delete permission
            $deleted = DB::table('permissions')->where('id', $id)->delete();

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Permission deleted successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete permission from database'
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Permission delete error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function PermissionExport() 
    {
        // Check session authentication and superadmin access
        if (!auth()->check() || auth()->user()->is_admin != 1) {
            abort(403, 'Unauthorized access');
        }

        return Excel::download(new PermissionExport, 'permissions.xlsx');
    }

    public function PermissionImport(Request $request)
    {
        // Check session authentication
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is superadmin (is_admin = 1)
        if (auth()->user()->is_admin != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new PermissionImport(), $request->file('import_file'));

            return response()->json([
                'success' => true,
                'message' => 'Permissions imported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to import permissions: ' . $e->getMessage()
            ], 500);
        }
    }

  

    public function AllRole()
    {
        $roles = Role::latest()->get();
        return view('pages.dashboard.role-page', compact('roles'));
    }

    public function RoleList()
    {
        try {
            $roles = DB::table('roles')
                ->select('id', 'name', 'guard_name', 'created_by', 'created_at', 'updated_at')
                ->latest()
                ->get();
                
            return response()->json($roles);
            
        } catch (\Exception $e) {
            Log::error('Error fetching roles list: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }


      public function RoleStore(Request $request)
    {
        // Check session authentication
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is superadmin (is_admin = 1)
        if (auth()->user()->is_admin != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access. Only superadmin can create roles.'
            ], 403);
        }

        try {
            // Validate the request
            $request->validate([
                'name' => 'required|string|max:255|unique:roles,name'
            ]);

            // Create the role
            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web',
                'created_by' => auth()->id() // Use session user ID
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Role created successfully',
                'data' => $role
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Role creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to create role',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function RoleEdit(Request $request)
    {
        // Check session authentication
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is superadmin (is_admin = 1)
        if (auth()->user()->is_admin != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        try {
            $role = Role::find($request->id);
            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role not found'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $role
            ]);
            
        } catch (\Exception $e) {
            Log::error('Role edit error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch role'
            ], 500);
        }
    }

    public function RoleUpdate(Request $request)
    {
        // Check session authentication
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is superadmin (is_admin = 1)
        if (auth()->user()->is_admin != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        try {
            $request->validate([
                'id' => 'required|exists:roles,id',
                'name' => 'required|string|max:255|unique:roles,name,' . $request->id
            ]);

            $role = Role::find($request->id);
            $role->update(['name' => $request->name]);

            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully',
                'data' => $role
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Role update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update role'
            ], 500);
        }
    }

    public function RoleDelete(Request $request)
    {
        // Check session authentication
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is superadmin (is_admin = 1)
        if (auth()->user()->is_admin != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        try {
            $role = Role::find($request->id);
            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role not found'
                ], 404);
            }

            $role->delete();

            return response()->json([
                'success' => true,
                'message' => 'Role deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Role deletion error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete role'
            ], 500);
        }
    }

    // Add other role-related methods with same authentication pattern
    public function RoleListShow(Request $request)
    {
        // Check session authentication
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is superadmin (is_admin = 1)
        if (auth()->user()->is_admin != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        try {
            $roles = Role::latest()->get();
            return response()->json($roles);
            
        } catch (\Exception $e) {
            Log::error('Role list error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch roles'
            ], 500);
        }
    }

   

    public function AddRolesPermission(){

    $roles = Role::all();
    $permission = Permission::all();
    $permission_groups = User::getpermissionGroups();
    return view('components.rolesetup.add_roles_permission', compact('roles', 'permission', 'permission_groups'));
    
}


public function allPermissionViewPage(){
    return view('components.rolesetup.all_roles_permission');
}

public function AllRolePermission(){
    try{
      
        
        $rolesWithPermissions = DB::table('roles')
            ->leftJoin('role_has_permissions', 'roles.id', '=', 'role_has_permissions.role_id')
            ->leftJoin('permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
            ->select(
                'roles.id as role_id',
                'roles.name as role_name',
                'permissions.name as permission_name',
                'permissions.group_name as permission_group'
            )
            ->orderBy('roles.id')
            ->get();

        Log::info('Raw SQL data count: ' . $rolesWithPermissions->count());

        // Group permissions by role
        $groupedData = [];
        foreach ($rolesWithPermissions as $item) {
            $roleId = $item->role_id;
            if (!isset($groupedData[$roleId])) {
                $groupedData[$roleId] = [
                    'role_id' => $item->role_id,
                    'role_name' => $item->role_name,
                    'permissions' => []
                ];
            }
            if ($item->permission_name) {
                $groupedData[$roleId]['permissions'][] = [
                    'name' => $item->permission_name,
                    'group' => $item->permission_group
                ];
            }
        }

        $result = array_values($groupedData);
        
        Log::info('Final grouped data count: ' . count($result));
        Log::info('Final data: ', $result);

        return response()->json([
            'success' => true,
            'data' => $result,
            'message' => 'Role permissions fetched successfully'
        ], 200);

    } catch(\Exception $e){
        Log::error('Error in AllRolePermission: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'error' => 'Failed to fetch role permissions: ' . $e->getMessage(),
            'message' => 'Server error occurred'
        ], 500);
    }
}



/**
 * Get user ID based on authentication method
 */
private function getUserId(Request $request)
{
    // Check if user is authenticated via session (is_admin = 1)
    if (auth()->check()) {
        return auth()->id();
    }

    // Check for token authentication (is_admin = 2)
    $token = $request->cookie('token') ?? $request->bearerToken();
    if ($token) {
        try {
            $key = env('JWT_KEY');
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            return $decoded->userID ?? null;
        } catch (\Exception $e) {
            Log::error('JWT Decode Error: ' . $e->getMessage());
        }
    }

    return null;
}




public function RoleStorepermission(Request $request)
{
    try {
        // Get user ID based on authentication method
        $user_id = $this->getUserId($request);
        
        if (!$user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Check if user is authorized (superadmin is_admin=1 or token admin is_admin=2)
        $user = User::find($user_id);
        if (!$user || ($user->is_admin != 1 && $user->is_admin != 2)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access. Only admin users can assign permissions.'
            ], 403);
        }

        // Validate request
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'group_name' => 'required|array',
            'group_name.*' => 'exists:permissions,id'
        ]);

        $role = Role::findById($request->role_id);
        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role not found'
            ], 404);
        }

        // Get permission IDs from the request
        $permissionIds = $request->input('group_name', []);
        
        // Get permission names from IDs
        $permissions = Permission::whereIn('id', $permissionIds)->pluck('name')->toArray();

        // First remove all existing permissions
        DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

        // Then insert new permissions with created_by
        if (!empty($permissions)) {
            $permissionModels = Permission::whereIn('name', $permissions)->get();
            
            $insertData = [];
            foreach ($permissionModels as $permission) {
                $insertData[] = [
                    'permission_id' => $permission->id,
                    'role_id' => $role->id,
                    'created_by' => $user_id,
                   
                ];
            }
            
            DB::table('role_has_permissions')->insert($insertData);
        }

        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'message' => 'Role permissions updated successfully',
            'permissions_added' => count($permissions),
            'created_by' => $user_id
        ]);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        Log::error('Role permission update error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update role permissions: ' . $e->getMessage()
        ], 500);
    }
}



public function RolePermissionEdit($id){

    $role = Role::findById($id);
    $permissions = Permission::all();
    $permission_groups = User::getpermissionGroups();
    return view('components.rolesetup.admin_edit_roles_permission', compact('role', 'permissions', 'permission_groups'));
}



public function RolePermissionUpdate(Request $request, $id)
{
    try {

        // Use the same unified auth method
        $user_id = $this->getUserId($request);

        if (!$user_id) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        // Check permission
        $user = User::find($user_id);
        if (!$user || ($user->is_admin != 1 && $user->is_admin != 2)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validation
        $request->validate([
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string'
        ]);

        $role = Role::findById($id);
        if (!$role) {
            return response()->json(['error' => 'Role not found'], 404);
        }

        $permissions = $request->input('permissions', []);

        // Delete old permissions
        DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

        // Insert new permissions
        if (!empty($permissions)) {
            $permissionModels = Permission::whereIn('name', $permissions)->get();
            $insertData = [];

            foreach ($permissionModels as $permission) {
                $insertData[] = [
                    'permission_id' => $permission->id,
                    'role_id' => $role->id,
                    'created_by' => $user_id,
                ];
            }

            DB::table('role_has_permissions')->insert($insertData);
        }

        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'message' => 'Role permissions updated successfully',
            'created_by' => $user_id
        ]);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        Log::error('Role permission update error: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to update role permissions'], 500);
    }
}

public function RolePermissionDelete($id)
{
    try {

        $user_id = $this->getUserId(request());

        if (!$user_id) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $user = User::find($user_id);
        if (!$user || ($user->is_admin != 1 && $user->is_admin != 2)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $role = Role::findById($id);
        if (!$role) {
            return response()->json(['error' => 'Role not found'], 404);
        }

        DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'message' => 'All permissions removed successfully',
            'created_by' => $user_id
        ]);

    } catch (\Exception $e) {
        Log::error('Role permission delete error: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to remove permissions'], 500);
    }
}


public function AdminUserViewPage(){

    $roles = Role::all();
    return view('components.RoleUserList.all_admin_user', compact('roles'));
}

 public function AllAdminUser(Request $request)
{
    // Use Laravel's auth instead of manual JWT decoding
    if (!auth()->check()) {
        return response()->json(['error' => 'Authentication required'], 401);  
    }

    try{
        $user_id = auth()->id();
        
        if (!$user_id) {
            return response()->json(['error' => 'User ID is missing'], 400);
        }

        // Only get permission users created by this logged-in user (vendor admin)
        $adminUsers = DB::table('user_role_permission_lists')
            ->select('id', 'name', 'email', 'mobile', 'role', 'photo')
            ->where('user_id', $user_id)
            ->latest()
            ->get();

        // 🔥 ADD THIS BLOCK
        if ($adminUsers->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No admin users found in your database'
            ], 404);
        }

        return response()->json($adminUsers);

    } catch(\Exception $e){
        Log::error('Error fetching admin users: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to fetch admin users'], 500);
    }
}


    public function AdminUserStore(Request $request)
    {
        DB::beginTransaction();
        
        try {
            // Use Laravel's auth instead of manual JWT decoding
            if (!auth()->check()) {
                return response()->json(['error' => 'Authentication required'], 401);
            }

            $user_id = auth()->id();
            
            if (!$user_id) {
                return response()->json(['error' => 'User ID is missing'], 400);
            }

            // Validate request
            $validator = FacadesValidator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:user_role_permission_lists',
                'password' => 'required|min:6',
                'mobile' => 'nullable|string|max:20',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
                'roles' => 'required|string|exists:roles,name'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Create user in  table
            $user_list = new UserRolePermissionList();
            $user_list->name = $request->name;
            $user_list->email = $request->email;
            $user_list->mobile = $request->mobile;
            $user_list->password = Hash::make($request->password);
            $user_list->user_id = $user_id; // Set the logged-in user who created this permission user

            // Handle photo upload
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/admin_photos/'), $filename);
                $user_list->photo = 'uploads/admin_photos/' . $filename;
            }

            $user_list->save();

            // Assign role using Spatie
            if ($request->roles) {
                $user_list->assignRole($request->roles);
                
                // Also store role name in your custom table if needed
                $user_list->role = $request->roles;
                $user_list->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Admin user created successfully with role permissions'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Admin user creation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create admin user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function AdminUserEdit($id)
    {
        // Use Laravel's auth instead of manual JWT decoding
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);  
        }
        
        try {
            $user_id = auth()->id();
            
            if (!$user_id) {
                return response()->json(['error' => 'User ID is missing'], 400);
            }

            // Only allow access to permission users created by this logged-in user
            $adminUser = UserRolePermissionList::where('id', $id)
                ->where('user_id', $user_id)
                ->first();
            
            if(!$adminUser){
                return response()->json(['error'=>'Admin user not found'], 404);
            }

            return response()->json($adminUser);
        }
        catch(\Exception $e){
            Log::error('Admin user edit error: ' . $e->getMessage());
            return response()->json(['error'=>'Failed to fetch admin user'], 500);
        }
    }

    public function AdminUserUpdate(Request $request)
    {
        DB::beginTransaction();
        
        try {
            // Use Laravel's auth instead of manual JWT decoding
            if (!auth()->check()) {
                return response()->json(['error' => 'Authentication required'], 401);
            }

            $user_id = auth()->id();
            
            if (!$user_id) {
                return response()->json(['error' => 'User ID is missing'], 400);
            }

            // Your validator
            $validator = FacadesValidator::make($request->all(), [
                'id' => 'required|exists:user_role_permission_lists,id',
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:user_role_permission_lists,email,' . $request->id,
                'password' => 'nullable|min:6',
                'mobile' => 'nullable|string|max:20',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'roles' => 'required|string|exists:roles,name'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Only allow updating permission users created by this logged-in user
            $user_list = UserRolePermissionList::where('id', $request->id)
                ->where('user_id', $user_id)
                ->first();
            
            if (!$user_list) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or unauthorized access'
                ], 404);
            }

            // Update user data
            $user_list->name = $request->name;
            $user_list->email = $request->email;
            $user_list->mobile = $request->mobile;

            // Update password only if provided
            if ($request->filled('password')) {
                $user_list->password = Hash::make($request->password);
            }

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($user_list->photo && file_exists(public_path($user_list->photo))) {
                    unlink(public_path($user_list->photo));
                }
                
                $file = $request->file('photo');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/admin_photos/'), $filename);
                $user_list->photo = 'uploads/admin_photos/' . $filename;
            }

            $user_list->save();

            // Update role using Spatie
            if ($request->roles) {
                // Remove all current roles and assign new one
                $user_list->syncRoles([$request->roles]);
                $user_list->role = $request->roles;
                $user_list->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Admin user updated successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Admin user update error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update admin user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function AdminUserDelete($id)
    {
        DB::beginTransaction();
        
        try {
            // Use Laravel's auth instead of manual JWT decoding
            if (!auth()->check()) {
                return response()->json(['error' => 'Authentication required'], 401);
            }

            $user_id = auth()->id();
            
            if (!$user_id) {
                return response()->json(['error' => 'User ID is missing'], 400);
            }

            // Only allow deleting permission users created by this logged-in user
            $adminUser = UserRolePermissionList::where('id', $id)
                ->where('user_id', $user_id)
                ->first();
            
            if (!$adminUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin user not found or unauthorized access'
                ], 404);
            }

            // Delete photo if exists
            if ($adminUser->photo && file_exists(public_path($adminUser->photo))) {
                unlink(public_path($adminUser->photo));
            }

            // Remove roles before deleting user
            $adminUser->roles()->detach();

            // Delete the user
            $adminUser->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Admin user deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Admin user delete error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete admin user: ' . $e->getMessage()
            ], 500);
        }
    }


    

}