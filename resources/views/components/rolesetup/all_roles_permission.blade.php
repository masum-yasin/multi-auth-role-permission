@extends('layout.sidenav-layout')
@section('admin')
<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i>All Roles Permission</h1>
        <p>All Role</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">All Roles Permission</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">
        <div class="text-right mb-3" width="100%">
           <a href="{{ route('add.roles.permission') }}" class="btn btn-primary">
    Add Role
</a>
        </div>
        <div class="tile">
            <h3 class="tile-title">All Roles Permission</h3>
            <table class="table table-hover" id="TableData">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th>Permission</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="TableList">
                    <!-- Role data will be inserted here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Send cookies with every axios request
axios.defaults.withCredentials = true;

// Add CSRF token for POST requests
axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Load roles when page loads
document.addEventListener('DOMContentLoaded', function() {
    RoleGetList();
});

async function RoleGetList() {
    try {
        console.log('Starting to load roles...');
        
        // FIXED: Use correct route name
        let res = await axios.post('{{ route("all.roles.permission") }}', {});
        console.log('API Response:', res);
        
        if (!res.data.success) {
            throw new Error(res.data.error || 'API returned unsuccessful response');
        }

        let tableData = $("#TableData");
        let tableList = $("#TableList");

        // Destroy existing DataTable and clear the table
        if ($.fn.DataTable.isDataTable(tableData)) {
            tableData.DataTable().destroy();
        }
        tableList.empty();

        const rolesData = res.data.data;
        console.log('Roles data to display:', rolesData);

        // Check if we have data
        if (!rolesData || rolesData.length === 0) {
            let row = `
                <tr>
                    <td colspan="4" class="text-center text-muted">No roles found</td>
                </tr>
            `;
            tableList.append(row);
        } else {
            // Loop through the data and create table rows
            rolesData.forEach(function(role, index) {
                console.log('Processing role:', role);
                
                // Create permission badges
              let permissionBadges = '';

if (role.permissions && role.permissions.length > 0) {
    let rowGroup = '';

    role.permissions.forEach((permission, index) => {
        // Add each badge
        rowGroup += `
            <span class="badge bg-primary me-1 mb-1" style="font-size: 14px;">
                ${permission.name}
            </span>
        `;

        // Every 4 items → close row + start new row
        if ((index + 1) % 4 === 0) {
            permissionBadges += `<div class="mb-1">${rowGroup}</div>`;
            rowGroup = ''; // reset row
        }
    });

    // If leftover items less than 4
    if (rowGroup !== '') {
        permissionBadges += `<div class="mb-1">${rowGroup}</div>`;
    }

} else {
    permissionBadges = '<span class="badge bg-secondary">No Permissions</span>';
}


                let row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${role.role_name || 'N/A'}</td>
                        <td>${permissionBadges}</td>
                       <td>
    <button
        data-id="${role.role_id}"
        class="btn btn-sm btn-outline-success me-2"
        onclick="location.href='{{ route('admin.role.permission.editbyid', '') }}/${role.role_id}'">
        Edit
    </button>

    <button data-id="${role.role_id}" class="btn btn-sm btn-outline-danger roledeleteBtn">
        Delete
    </button>
</td>

                    </tr>
                `;
                tableList.append(row);
            });
        }

        // Re-initialize DataTable
        new DataTable('#TableData', {
            order: [[0, 'asc']],
            lengthMenu: [5, 10, 15, 20, 30]
        });

        // Add click event listeners for delete buttons
        addDeleteEventListeners();

        console.log('Roles loaded successfully');

    } catch (error) {
        console.error('Detailed error loading roles:', error);
        
        let errorMessage = 'Failed to load roles';
        
        if (error.response) {
            console.error('Error response data:', error.response.data);
            console.error('Error response status:', error.response.status);
            
            if (error.response.status === 404) {
                errorMessage = 'API endpoint not found. Please check the route URL.';
            } else if (error.response.data && error.response.data.error) {
                errorMessage = error.response.data.error;
            }
        } else if (error.request) {
            errorMessage = 'No response from server. Check your network connection.';
        } else {
            errorMessage = error.message;
        }
        
        Swal.fire({ 
            icon: 'error', 
            title: 'Error', 
            text: errorMessage 
        });
    }
}

// Function to add delete event listeners
function addDeleteEventListeners() {
    document.querySelectorAll('.roledeleteBtn').forEach(button => {
        button.addEventListener('click', function() {
            const roleId = this.getAttribute('data-id');
            const roleName = this.closest('tr').querySelector('td:nth-child(2)').textContent;
            deleteRolePermission(roleId, roleName);
        });
    });
}

// Delete role permission function
async function deleteRolePermission(roleId, roleName) {
    try {
        // Confirmation dialog
        const result = await Swal.fire({
            title: 'Are you sure?',
            html: `You are about to remove all permissions from <strong>${roleName}</strong> role.<br>This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete permissions!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        });

        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: 'Removing permissions from role',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // FIXED: Use correct route with parameter
            let res = await axios.delete(`{{ route('admin.role.permission.delete', '') }}/${roleId}`);
            
            if (res.data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: res.data.message,
                    confirmButtonColor: '#28a745'
                });
                
                // Reload the roles list
                RoleGetList();
            } else {
                throw new Error(res.data.error || 'Failed to delete permissions');
            }
        }
    } catch (error) {
        console.error('Delete error:', error);
        
        let errorMessage = 'Failed to delete permissions';
        
        if (error.response) {
            if (error.response.status === 404) {
                errorMessage = 'Role not found';
            } else if (error.response.data && error.response.data.error) {
                errorMessage = error.response.data.error;
            }
        } else if (error.request) {
            errorMessage = 'No response from server. Please check your connection.';
        } else {
            errorMessage = error.message;
        }
        
        Swal.fire({
            icon: 'error',
            title: 'Delete Failed',
            text: errorMessage,
            confirmButtonColor: '#d33'
        });
    }
}

// Event delegation for dynamically loaded delete buttons
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('roledeleteBtn')) {
        const roleId = e.target.getAttribute('data-id');
        const roleName = e.target.closest('tr').querySelector('td:nth-child(2)').textContent;
        deleteRolePermission(roleId, roleName);
    }
});
</script>
@endsection