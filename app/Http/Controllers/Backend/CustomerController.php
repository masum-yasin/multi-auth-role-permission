<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\PermissionHelper;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Models\UserRolePermissionList;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    // --------------------------------------------------------------
    // Helpers
    // --------------------------------------------------------------
    private function getVendorId(): ?int
    {
        $user = auth()->user();

        if ($user instanceof UserRolePermissionList) {
            // role-permission user -> linked vendor id
            return $user->user_id;
        }

        if ($user instanceof User) {
            // vendor / superadmin -> own id
            return $user->id;
        }

        return null;
    }

    private function isRoleUser($user): bool
    {
        return $user instanceof UserRolePermissionList;
    }

    // --------------------------------------------------------------
    // PAGE
    // --------------------------------------------------------------
    public function CustomerPage()
    {
        return view('pages.dashboard.customer-page');
    }

    // --------------------------------------------------------------
    // CREATE
    // --------------------------------------------------------------
    public function CreateCustomer(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Authentication required'], 401);
        }

        try {
            // Permission check (Spatie)
            if (!PermissionHelper::has('customer.store')) {
                return response()->json([
                    'message' => 'You do not have permission to create customers.'
                ], 403);
            }

            // Validate request
            $request->validate([
                'customerName' => 'required|string|max:255',
                'phoneNumber'  => 'nullable|string|max:20',
                'email'        => 'required|email|max:255',
                'city'         => 'required|string|max:100',
                'country'      => 'required|string|max:100',
                'address'      => 'nullable|string|max:255',
            ]);

            $user     = auth()->user();
            $vendorId = $this->getVendorId();

            if (!$vendorId) {
                return response()->json(['message' => 'Vendor user not found'], 404);
            }

            $customer = new Customer();
            $customer->name    = $request->customerName;
            $customer->mobile  = $request->phoneNumber;
            $customer->email   = $request->email;
            $customer->city    = $request->city;
            $customer->country = $request->country;
            $customer->address = $request->address;
            $customer->user_id = $vendorId;

            // OPTIONAL: if your customers table has role_permission_user_id
            if ($this->isRoleUser($user) && $customer->isFillable('role_permission_user_id')) {
                $customer->role_permission_user_id = $user->id;
            }

            $customer->save();

            return response()->json(['message' => 'Customer created successfully'], 201);

        } catch (ValidationException $ve) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $ve->errors()
            ], 422);

        } catch (\Illuminate\Database\QueryException $qe) {
            return response()->json([
                'message' => 'Database error',
                'error'   => $qe->getMessage()
            ], 500);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // --------------------------------------------------------------
    // LIST
    // --------------------------------------------------------------
    public function CustomerListShow(Request $request)
    {
        try {
            if (!auth()->check()) {
                return response()->json(['message' => 'Authentication required'], 401);
            }

            $vendorId = $this->getVendorId();
            if (!$vendorId) {
                return response()->json(['message' => 'Vendor user not found'], 404);
            }

            // All customers of this vendor (vendor + role users)
            $customers = Customer::where('user_id', $vendorId)->get();

            return response()->json($customers, 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch customers',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // --------------------------------------------------------------
    // DELETE
    // --------------------------------------------------------------
    public function CustomerDelete(Request $request)
    {
        try {
            if (!auth()->check()) {
                return response()->json(['error' => 'Authentication required'], 401);
            }

            if (!PermissionHelper::has('customer.delete')) {
                return response()->json([
                    'error' => 'You do not have permission to delete customers.'
                ], 403);
            }

            $id = $request->input('id');
            if (!$id) {
                return response()->json(['error' => 'Customer ID is required'], 400);
            }

            $vendorId = $this->getVendorId();
            if (!$vendorId) {
                return response()->json(['error' => 'Vendor user not found'], 404);
            }

            // Only delete customers under this vendor
            $customer = Customer::where('id', $id)
                ->where('user_id', $vendorId)
                ->first();

            if ($customer) {
                $customer->delete();
                return response()->json(['message' => 'Customer deleted successfully'], 200);
            } else {
                return response()->json(['error' => 'Customer not found or not authorized'], 404);
            }

        } catch (\Exception $e) {
            Log::error('Customer Delete Error: '.$e->getMessage());
            return response()->json(['error' => 'Something went wrong: '.$e->getMessage()], 500);
        }
    }

    // --------------------------------------------------------------
    // EDIT (GET BY ID)
    // --------------------------------------------------------------
    public function CustomerEditId(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 400);
        }

        if (!PermissionHelper::has('customer.edit')) {
            return response()->json([
                'error' => 'You do not have permission to edit customers.'
            ], 403);
        }

        $id = $request->input('id');
        if (!$id) {
            return response()->json(['error' => 'Customer ID Required'], 400);
        }

        $vendorId = $this->getVendorId();
        if (!$vendorId) {
            return response()->json(['error' => 'Vendor user not found'], 404);
        }

        // Only this vendor's customer
        $editCustomer = Customer::where('id', $id)
            ->where('user_id', $vendorId)
            ->first();

        if (!$editCustomer) {
            return response()->json(['error' => 'Customer not found or not authorized'], 404);
        }

        return response()->json($editCustomer);
    }

    // --------------------------------------------------------------
    // UPDATE
    // --------------------------------------------------------------
    public function CustomerUpdate(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        if (!PermissionHelper::has('customer.edit')) {
            return response()->json([
                'error' => 'You do not have permission to update customers.'
            ], 403);
        }

        try {
            $validator = Validator::make($request->all(), [
                'id'      => 'required|integer',
                'name'    => 'required|string|max:255',
                'email'   => 'required|email|max:255',
                'mobile'  => 'nullable|string|max:255',
                'city'    => 'nullable|string|max:255',
                'country' => 'nullable|string|max:255',
                'address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error'    => 'Validation failed',
                    'messages' => $validator->errors()
                ], 422);
            }

            $vendorId = $this->getVendorId();
            if (!$vendorId) {
                return response()->json(['error' => 'Vendor user not found'], 404);
            }

            // Only this vendor's customer
            $customer = Customer::where('id', $request->input('id'))
                ->where('user_id', $vendorId)
                ->first();

            if (!$customer) {
                return response()->json(['error' => 'Customer not found or not authorized'], 404);
            }

            $customer->name    = $request->input('name');
            $customer->email   = $request->input('email');
            $customer->mobile  = $request->input('mobile');
            $customer->city    = $request->input('city');
            $customer->country = $request->input('country');
            $customer->address = $request->input('address');
            $customer->save();

            return response()->json([
                'success'  => true,
                'message'  => 'Customer updated successfully',
                'customer' => $customer
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'error'   => 'Server error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
