@extends('layout.sidenav-layout')
<!-- jQuery (required for Bootstrap's JavaScript plugins) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

@section('admin')
<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i>Admin User Role List</h1>
        <p></p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">All Admin User Role List</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">
        <!-- Button to open modal - Changed ID -->
        <div class="text-right mb-3" width="100%">
           <a class="btn btn-primary" id="createAdminModalBtn" data-toggle="modal" data-target="#createAdminModal">
                <i class="fa fa-plus"></i>
            Add Admin User
            </a>
        </div>
        <div class="tile">
            <h3 class="tile-title">All Admin Users</h3>
            <table class="table table-hover" id="TableData">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Mobile</th>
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



<!-- Modal - for Create  -->
<div class="modal fade animated zoomIn" id="createAdminModal" tabindex="-1" role="dialog" aria-labelledby="createLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createLabel">Add Admin User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="save-form-admin">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Name *</label>
                                <input type="text" class="form-control" id="adminName" name="name" placeholder="Enter admin name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="adminEmail" name="email" placeholder="Enter email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Password *</label>
                                <input type="password" class="form-control" id="adminPassword" name="password" placeholder="Enter password" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" id="adminMobile" name="mobile" placeholder="Enter mobile number">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Photo</label>
                                <input type="file" class="form-control" id="adminPhoto" name="photo" accept="image/*">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label for="role" class="control-label">Select Role *</label>
                                <select id="adminRole" name="roles" class="form-control" required>
                                    <option value="" selected disabled>Choose a role</option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="createSubmitBtnAdmin">Submit</button>
            </div>
        </div>
    </div>
</div>



<!-- Modal - used for Edit -->
<div class="modal fade animated zoomIn" id="EditAdminModalUser" tabindex="-1" role="dialog" aria-labelledby="editLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLabel">Edit Admin User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-form-admin">
                    <input type="hidden" id="editAdminId" name="id">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Name *</label>
                                <input type="text" class="form-control" id="editAdminName" name="name" placeholder="Enter admin name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="editAdminEmail" name="email" placeholder="Enter email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" id="editAdminPassword" name="password" placeholder="Leave blank to keep current password">
                                <small class="form-text text-muted">Leave blank if you don't want to change password</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" id="editAdminMobile" name="mobile" placeholder="Enter mobile number">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Photo</label>
                                <input type="file" class="form-control" id="editAdminPhoto" name="photo" accept="image/*">
                                <div id="currentPhoto" class="mt-2"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 p-1">
                                <label for="editAdminRole" class="control-label">Select Role *</label>
                                <select id="editAdminRole" name="roles" class="form-control" required>
                                    <option value="" selected disabled>Choose a role</option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="editSubmitBtnAdmin">Update</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Send cookies with every axios request
axios.defaults.withCredentials = true;

// Load users when page loads
document.addEventListener('DOMContentLoaded', function() {
    getCustomList();
});

 getList();
async function getCustomList(){
    try {
        // CORRECTED: Use the exact route from your route definition
        let res = await axios.get('/admin/all/admin/user/');
        let tableData = $("#TableData");
        let tableList = $("#TableList");

        // Destroy existing DataTable and clear the table
        if ($.fn.DataTable.isDataTable(tableData)) {
            tableData.DataTable().destroy();
        }
        tableList.empty();

        // Check if data is available
        if (res.data.length === 0) {
            let row = `
                <tr>
                    <td colspan="7" class="text-center text-muted">No admin users found</td>
                </tr>
            `;
            tableList.append(row);
        } else {
            // Loop through the data and create table rows
            res.data.forEach(function(item, index){
                // Handle photo display
                let photoHtml = '';
               if (item.photo) {
    photoHtml = `<img src="/${item.photo}" alt="${item.name}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">`;
} else {
    photoHtml = `<div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fa fa-user text-white"></i>
             </div>`;
}

                let row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${photoHtml}</td>
                        <td>${item.name || 'N/A'}</td>
                        <td>
                            <span class="badge badge-primary">${item.role || 'No Role'}</span>
                        </td>
                        <td>${item.email}</td>
                        <td>${item.mobile || 'N/A'}</td>
                        <td>
                            <div class="d-flex">
                               <button data-id="${item.id}" class="btn btn-sm btn-outline-success EditAdminModalButton mr-2">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button data-id="${item.id}" class="btn btn-sm btn-outline-danger deleteBtnAdminUser">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tableList.append(row);
            });

        
        }

        // Re-initialize DataTable after appending rows
        new DataTable('#TableData', {
            order: [[0, 'asc']],
            lengthMenu: [5, 10, 15, 20, 30],
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [1, 6] } // Make photo and action columns not sortable
            ]
        });

    } catch (error) {
    console.error('Error loading admin users:', error);

    let errorMessage = 'Failed to load admin users';

    if (error.response) {

        // 🔥 ADD THIS BLOCK (404 Not Found Handling)
        if (error.response.status === 404) {
            Swal.fire({
                icon: 'warning',
                title: 'Not Found',
                text: error.response.data.message || 'No admin users found in your database'
            });
            return; // Stop execution
        }

        if (error.response.status === 401) {
            errorMessage = 'Authentication failed. Please login again.';
            setTimeout(() => {
                window.location.href = '/login';
            }, 2000);
        } 
        else if (error.response.data && error.response.data.error) {
            errorMessage = error.response.data.error;
        }
    }

    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: errorMessage
    });
}

}
</script>


<script>
    // Form submission handler
        document.getElementById('createSubmitBtnAdmin').addEventListener('click', async function() {
            try {
                // Perform front-end validation
                if (!document.getElementById('adminName').value || !document.getElementById('adminEmail').value || !document.getElementById('adminPassword').value || !document.getElementById('adminRole').value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        text: 'Please fill in all required fields.'
                    });
                    return; // Stop execution if validation fails
                }

                let formData = new FormData();
                formData.append('name', document.getElementById('adminName').value);
                formData.append('email', document.getElementById('adminEmail').value);
                formData.append('password', document.getElementById('adminPassword').value);
                formData.append('mobile', document.getElementById('adminMobile').value);
                formData.append('roles', document.getElementById('adminRole').value);

                // Append photo file if exists and validate the file size/type
                let photoFile = document.getElementById('adminPhoto').files[0];
                if (photoFile) {
                    if (!photoFile.type.startsWith('image/')) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid File Type',
                            text: 'Please upload a valid image file.'
                        });
                        return;
                    }
                    if (photoFile.size > 2 * 1024 * 1024) {  // 2 MB size limit
                        Swal.fire({
                            icon: 'error',
                            title: 'File Too Large',
                            text: 'The image file is too large. Maximum size is 2MB.'
                        });
                        return;
                    }
                    formData.append('photo', photoFile);
                }

                // Show loading state
                this.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Creating...';
                this.disabled = true;

                // CORRECTED: Use the exact route from your route definition
                let res = await axios.post('/admin/admin/user/store', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                if (res.data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.data.message
                    });

                    // Reset form and close modal
                    document.getElementById('save-form-admin').reset();
                    $('#createAdminModal').modal('hide');

                    // Refresh the list
                    getCustomList();
                }

            } catch (error) {
                console.error('Error creating admin user:', error);
                let errorMessage = 'Failed to create admin user';

                if (error.response && error.response.data && error.response.data.message) {
                    errorMessage = error.response.data.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage
                });
            } finally {
                // Reset button state after the request completes
                this.innerHTML = 'Submit';
                this.disabled = false;
            }
        });


</script>

<script>
    // Edit button click handler
$(document).on('click', '.EditAdminModalButton', async function () {
    let id = $(this).data('id');
    await FillUpdateForm(id);
    $("#EditAdminModalUser").modal('show');
});

// Function to fill edit form
async function FillUpdateForm(id) {
    try {
        // CORRECTED: Use the exact route from your route definition
        let res = await axios.get(`/admin/user/edit/${id}`);
    

        if (res.data) {
            let adminUser = res.data;
            
            // Fill form fields
            document.getElementById('editAdminId').value = adminUser.id;
            document.getElementById('editAdminName').value = adminUser.name || '';
            document.getElementById('editAdminEmail').value = adminUser.email || '';
            document.getElementById('editAdminMobile').value = adminUser.mobile || '';
            
            // Set selected role
            $('#editAdminRole').val(adminUser.role || '');

            // Show current photo if exists
            let currentPhotoDiv = document.getElementById('currentPhoto');
            if (adminUser.photo) {
                currentPhotoDiv.innerHTML = `
                    <p class="mb-1">Current Photo:</p>
                    <img src="/${adminUser.photo}" alt="Current Photo" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                `;
            } else {
                currentPhotoDiv.innerHTML = '<p class="text-muted">No photo uploaded</p>';
            }
        }
    } catch (error) {
        console.error('Error filling update form:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load user data'
        });
    }
}

// Update button handler
document.getElementById('editSubmitBtnAdmin').addEventListener('click', async function() {
    try {
        let id = document.getElementById('editAdminId').value;
        let name = document.getElementById('editAdminName').value;
        let email = document.getElementById('editAdminEmail').value;
        let password = document.getElementById('editAdminPassword').value;
        let mobile = document.getElementById('editAdminMobile').value;
        let role = document.getElementById('editAdminRole').value;

        // Basic validation
        if (!name || !email || !role) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: 'Please fill in all required fields.'
            });
            return;
        }

        let formData = new FormData();
        formData.append('id', id);
        formData.append('name', name);
        formData.append('email', email);
        formData.append('mobile', mobile);
        formData.append('roles', role);
        
        // Only append password if provided
        if (password) {
            formData.append('password', password);
        }

        // Append photo file if exists
        let photoFile = document.getElementById('editAdminPhoto').files[0];
        if (photoFile) {
            if (!photoFile.type.startsWith('image/')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: 'Please upload a valid image file.'
                });
                return;
            }
            if (photoFile.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: 'The image file is too large. Maximum size is 2MB.'
                });
                return;
            }
            formData.append('photo', photoFile);
        }

        // Show loading state
        this.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Updating...';
        this.disabled = true;

        // CORRECTED: Use the exact route from your route definition
        let res = await axios.post('/admin/user/update', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });

        if (res.data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.data.message
            });

            // Reset form and close modal
            document.getElementById('edit-form-admin').reset();
            $('#EditAdminModalUser').modal('hide');
            document.getElementById('currentPhoto').innerHTML = '';

            // Refresh the list
            getCustomList();
        }

    } catch (error) {
        console.error('Error updating admin user:', error);
        let errorMessage = 'Failed to update admin user';

        if (error.response && error.response.data) {
            if (error.response.data.errors) {
                errorMessage = Object.values(error.response.data.errors).flat().join(', ');
            } else if (error.response.data.message) {
                errorMessage = error.response.data.message;
            }
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: errorMessage
        });
    } finally {
        // Reset button state
        this.innerHTML = 'Update';
        this.disabled = false;
    }
});
</script>

<script>
    $(document).on('click', '.deleteBtnAdminUser', function() {
    let id = $(this).data('id');
    deleteAdminUser(id);
});

async function deleteAdminUser(id) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    });

    if (result.isConfirmed) {
        try {
            // CORRECTED: Use the exact route from your route definition
            let res = await axios.get(`/admin/user/delete/${id}`);
            
            if (res.data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: res.data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                getCustomList(); // Reload the list
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: res.data.message || 'Failed to delete admin user'
                });
            }
        } catch (error) {
            console.error('Error deleting user:', error);
            
            let errorMessage = 'Failed to delete admin user';
            if (error.response && error.response.data) {
                if (error.response.data.message) {
                    errorMessage = error.response.data.message;
                } else if (error.response.data.error) {
                    errorMessage = error.response.data.error;
                }
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage
            });
        }
    }
}
</script>
@endsection