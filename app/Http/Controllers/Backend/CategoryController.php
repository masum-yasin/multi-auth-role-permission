<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\PermissionHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use App\Models\UserRolePermissionList;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    // ------------------------------------------------------------------
    // Small helper: get the vendor id for the logged-in user
    // Vendor (users table)  -> own id
    // Role user              -> user_id column (linked vendor)
    // ------------------------------------------------------------------
    private function getVendorId(): ?int
    {
        $user = auth()->user();

        if ($user instanceof UserRolePermissionList) {
            return $user->user_id;              // linked vendor id
        }

        if ($user instanceof User) {
            return $user->id;                   // vendor / superadmin id
        }

        return null;
    }

    private function isRoleUser($user): bool
    {
        return $user instanceof UserRolePermissionList;
    }

    // ------------------------------------------------------------------
    // PAGE
    // ------------------------------------------------------------------
    public function CategoryPage()
    {
        return view('pages.dashboard.category-page');
    }

    // ------------------------------------------------------------------
    // LIST
    // ------------------------------------------------------------------
    public function CategoryListShow(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $vendorId = $this->getVendorId();
        if (!$vendorId) {
            return response()->json(['error' => 'Vendor not found for this user'], 404);
        }

        // Show all categories of this vendor (both vendor + role users)
        $categories = Category::where('user_id', $vendorId)->get();

        return response()->json($categories);
    }

    // ------------------------------------------------------------------
    // CREATE
    // ------------------------------------------------------------------
    public function CreateCategory(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        try {
            // Check permission via Spatie
            if (!PermissionHelper::has('category.store')) {
                return response()->json([
                    'error' => 'You do not have permission to create categories.'
                ], 403);
            }

            // Validation
            $request->validate([
                'category' => 'required|string|max:100',
            ]);

            $user = auth()->user();
            $vendorId = $this->getVendorId();

            if (!$vendorId) {
                return response()->json(['error' => 'Vendor user not found.'], 404);
            }

            $category = new Category();
            $category->name    = $request->input('category');
            $category->user_id = $vendorId;

            // If this is a role-permission user, store who created it
            if ($this->isRoleUser($user) && $category->isFillable('role_permission_user_id')) {
                $category->role_permission_user_id = $user->id;
            }

            $category->save();

            return response()->json(['message' => 'Category created successfully'], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'error'   => 'Validation error',
                'details' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            Log::error('Category Create Error: '.$e->getMessage());
            return response()->json(['error' => 'Server error: '.$e->getMessage()], 500);
        }
    }

    // ------------------------------------------------------------------
    // DELETE
    // ------------------------------------------------------------------
    public function CategoryDelete(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        try {
            // Permission check
            if (!PermissionHelper::has('category.delete')) {
                return response()->json([
                    'error' => 'You do not have permission to delete categories.'
                ], 403);
            }

            $id = $request->input('id');
            if (!$id) {
                return response()->json(['error' => 'Category ID is required'], 400);
            }

            $vendorId = $this->getVendorId();
            if (!$vendorId) {
                return response()->json(['error' => 'Vendor not found for this user'], 404);
            }

            // Only delete categories under this vendor
            $category = Category::where('id', $id)
                ->where('user_id', $vendorId)
                ->first();

            if (!$category) {
                return response()->json(['error' => 'Category not found'], 404);
            }

            $category->delete();

            return response()->json(['message' => 'Category deleted successfully'], 200);

        } catch (Exception $e) {
            Log::error('Category Delete Error: '.$e->getMessage());
            return response()->json(['error' => 'Something went wrong: '.$e->getMessage()], 500);
        }
    }

    // ------------------------------------------------------------------
    // EDIT (GET BY ID)
    // ------------------------------------------------------------------
    public function CategoryEditId(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        try {
            if (!PermissionHelper::has('category.edit')) {
                return response()->json([
                    'error' => 'You do not have permission to edit categories.'
                ], 403);
            }

            $id = $request->input('id');
            if (!$id) {
                return response()->json(['error' => 'Category ID is required'], 400);
            }

            $vendorId = $this->getVendorId();
            if (!$vendorId) {
                return response()->json(['error' => 'Vendor not found for this user'], 404);
            }

            // Only load categories for this vendor
            $category = Category::where('id', $id)
                ->where('user_id', $vendorId)
                ->first();

            if (!$category) {
                return response()->json(['error' => 'Category not found or access denied'], 404);
            }

            return response()->json($category);

        } catch (Exception $e) {
            Log::error('Category EditId Error: '.$e->getMessage());
            return response()->json(['error' => 'Something went wrong: '.$e->getMessage()], 500);
        }
    }

    // ------------------------------------------------------------------
    // UPDATE
    // ------------------------------------------------------------------
    public function CategoryUpdate(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        try {
            if (!PermissionHelper::has('category.edit')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to update categories.'
                ], 403);
            }

            $request->validate([
                'id'   => 'required|integer',
                'name' => 'required|string|max:255',
            ]);

            $vendorId = $this->getVendorId();
            if (!$vendorId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vendor not found for this user'
                ], 404);
            }

            $id   = $request->input('id');
            $name = $request->input('name');

            // Only update categories for this vendor
            $category = Category::where('id', $id)
                ->where('user_id', $vendorId)
                ->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found or access denied'
                ], 404);
            }

            $category->name = $name;
            $category->save();

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully'
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            Log::error('Category Update Error: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error: '.$e->getMessage()
            ], 500);
        }
    }
}
