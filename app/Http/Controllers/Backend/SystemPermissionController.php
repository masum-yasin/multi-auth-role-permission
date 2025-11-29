<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SystemPermissionController extends Controller
{
   public function VendorSystemPermission(){
    return view('pages.dashboard.system-permission');
    }

    public function VendorSystemPermissionGet()
{
    $venUser = User::whereIn('is_admin', [0,2])->get();

    // Just return the array of users
    return response()->json($venUser);
}


 // 👉 Update status (0 = inactive, 2 = active)
    public function VendorSystemPermissionStatus(Request $request)
    {
        $request->validate([
            'id'       => 'required|exists:users,id',
            'is_admin' => 'required|in:0,2', // 2 = active, 0 = inactive
        ]);

        $user = User::findOrFail($request->id);
        $user->is_admin = $request->is_admin;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
        ]);
    }



   public function VendorUserDataDelete(Request $request)
{
    $id = $request->id;

    try {
        DB::beginTransaction();

        // ✅ Get only user with this ID AND is_admin = 0
        $user = User::where('id', $id)
                    ->where('is_admin', 0)
                    ->first();

        if (!$user) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'User not found or not deletable is active vendor',
            ]);
        }

        // ✅ FIRST delete child/related rows (because of FK RESTRICT)
        DB::table('user_role_permission_lists')->where('user_id', $id)->delete();
        DB::table('categories')->where('user_id', $id)->delete();
        DB::table('customers')->where('user_id', $id)->delete();
        DB::table('vendor_menu_permissions')->where('user_id', $id)->delete();

        // ✅ THEN delete user
        $user->delete();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Vendor user deleted successfully',
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('VendorUserDataDelete error: '.$e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Delete failed: '.$e->getMessage(),
        ], 500);
    }


    }

}