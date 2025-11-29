@extends('layout.sidenav-layout')
@section('admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="app-title">
        <div>
            <h1><i class="fa fa-key"></i> Vendor Menu Permissions</h1>
            <p>Manage menu access for vendor admins</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="tile-body">
                    <!-- Vendor Selection & Permission Assignment -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h4>Assign Menu Permissions to Vendor</h4>
                            <form id="vendorPermissionForm">
                                <div class="form-group">
                                    <label for="vendorSelect">Select Vendor <span class="text-danger">*</span></label>
                                    <select class="form-control" id="vendorSelect" name="vendor_id" required>
                                        <option value="">-- Select Vendor --</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">
                                                {{ $vendor->firstName }} {{ $vendor->lastName }} ({{ $vendor->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Select Menu Permissions</label>
                                    <div class="permission-groups">
                                        @foreach($permission_groups as $group)
                                            <div class="card mb-3">
                                                <div class="card-header">
                                                    <h5 class="mb-0">
                                                        <input type="checkbox" class="group-checkbox" data-group="{{ $group->group_name }}">
                                                        {{ ucfirst($group->group_name) }}
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        @php
                                                            $groupPermissions = App\Models\User::getPermissionByGroupName($group->group_name);
                                                        @endphp
                                                        @foreach($groupPermissions as $permission)
                                                            <div class="col-md-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input permission-checkbox" 
                                                                           type="checkbox" 
                                                                           name="permissions[]" 
                                                                           value="{{ $permission->name }}"
                                                                           data-group="{{ $group->group_name }}"
                                                                           id="perm_{{ $permission->id }}">
                                                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                                        {{ $permission->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Save Permissions
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="clearForm">
                                        <i class="fa fa-refresh"></i> Clear
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr>

                    <!-- List of Vendors with Permissions -->
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Current Vendor Permissions</h4>
                            <table class="table table-bordered table-hover" id="vendorPermissionsTable">
                                <thead>
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th width="20%">Vendor Name</th>
                                        <th width="20%">Email</th>
                                        <th width="50%">Assigned Permissions</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="vendorPermissionsTableBody">
                                    <!-- Data loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
$(document).ready(function() {
 
    // Load vendor permissions on page load
    loadVendorPermissions();

    // Handle group checkbox (select all in group)
    $('.group-checkbox').on('change', function() {
        const group = $(this).data('group');
        const isChecked = $(this).prop('checked');
        $(`.permission-checkbox[data-group="${group}"]`).prop('checked', isChecked);
    });

    // Handle individual permission checkbox
    $('.permission-checkbox').on('change', function() {
        const group = $(this).data('group');
        const groupCheckbox = $(`.group-checkbox[data-group="${group}"]`);
        const allChecked = $(`.permission-checkbox[data-group="${group}"]`).length === 
                          $(`.permission-checkbox[data-group="${group}"]:checked`).length;
        groupCheckbox.prop('checked', allChecked);
    });

    // Load vendor permissions when vendor is selected
    $('#vendorSelect').on('change', function() {
        const vendorId = $(this).val();
        if (vendorId) {
            loadVendorPermissionsForEdit(vendorId);
        } else {
            clearPermissionCheckboxes();
        }
    });

    // Submit form
    $('#vendorPermissionForm').on('submit', function(e) {
        e.preventDefault();
        
        const vendorId = $('#vendorSelect').val();
        if (!vendorId) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: 'Please select a vendor'
            });
            return;
        }

        const permissions = [];
        $('.permission-checkbox:checked').each(function() {
            permissions.push($(this).val());
        });

        Swal.fire({
            title: 'Saving...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '/vendor/menu/permission/store',
            method: 'POST',
            data: {
                vendor_id: vendorId,
                permissions: permissions,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log(response);
                
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    timer: 1500
                });
                loadVendorPermissions();
                $('#clearForm').click();
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Failed to save permissions'
                });
            }
        });
    });

    // Clear form
    $('#clearForm').on('click', function() {
        $('#vendorSelect').val('');
        clearPermissionCheckboxes();
    });

    // Load all vendor permissions
    function loadVendorPermissions() {
        $.ajax({
            url: '/vendor/menu/permission/list',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    renderVendorPermissionsTable(response.data);
                }
            },
            error: function(xhr) {
                console.error('Failed to load vendor permissions');
            }
        });
    }

    // Load specific vendor permissions for editing
    function loadVendorPermissionsForEdit(vendorId) {
        $.ajax({
            url: `/vendor/menu/permission/edit/${vendorId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    clearPermissionCheckboxes();
                    response.permissions.forEach(function(permName) {
                        $(`.permission-checkbox[value="${permName}"]`).prop('checked', true);
                    });
                    // Update group checkboxes
                    $('.group-checkbox').each(function() {
                        const group = $(this).data('group');
                        const allChecked = $(`.permission-checkbox[data-group="${group}"]`).length === 
                                          $(`.permission-checkbox[data-group="${group}"]:checked`).length;
                        $(this).prop('checked', allChecked);
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load vendor permissions'
                });
            }
        });
    }

    // Render table
    function renderVendorPermissionsTable(data) {
        let html = '';
        
        if (data.length === 0) {
            html = '<tr><td colspan="5" class="text-center">No vendor permissions assigned yet</td></tr>';
        } else {
            data.forEach(function(vendor) {
                const permissions = vendor.permissions.map(p => 
                    `<span class="badge badge-info">${p.permission_name}</span>`
                ).join(' ');
                
                html += `
                    <tr>
                        <td>${vendor.vendor_id}</td>
                        <td>${vendor.vendor_name}</td>
                        <td>${vendor.vendor_email}</td>
                        <td>${permissions || '<span class="text-muted">No permissions</span>'}</td>
                       <td>
                        <div class="d-flex align-items-center mr-4">
                            <button class="btn btn-sm btn-primary editVendorPermBtn me-2" data-id="${vendor.vendor_id}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <button class="btn btn-sm btn-danger deleteVendorPermBtn" data-id="${vendor.vendor_id}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </td>


                    </tr>
                `;
            });
        }
        
        $('#vendorPermissionsTableBody').html(html);
    }

    // Edit vendor permissions
    $(document).on('click', '.editVendorPermBtn', function() {
        const vendorId = $(this).data('id');
        $('#vendorSelect').val(vendorId).trigger('change');
        $('html, body').animate({ scrollTop: 0 }, 500);
    });

    // Delete vendor permissions
    $(document).on('click', '.deleteVendorPermBtn', function() {
        const vendorId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "This will remove all menu permissions for this vendor!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/vendor/menu/permission/delete/${vendorId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500
                        });
                        loadVendorPermissions();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete permissions'
                        });
                    }
                });
            }
        });
    });

    // Clear all permission checkboxes
    function clearPermissionCheckboxes() {
        $('.permission-checkbox').prop('checked', false);
        $('.group-checkbox').prop('checked', false);
    }
});
</script>

<style>
.permission-groups .card {
    border: 1px solid #ddd;
}
.permission-groups .card-header {
    background-color: #f8f9fa;
    font-weight: bold;
}
.permission-groups .form-check {
    margin-bottom: 10px;
}
.badge {
    margin: 2px;
    padding: 5px 10px;
}
</style>
@endsection