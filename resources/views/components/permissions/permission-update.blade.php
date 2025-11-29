<!-- Modal -->
<div class="modal fade animated zoomIn" id="edit-permission-modal" tabindex="-1" role="dialog" aria-labelledby="editLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="editLabel">Edit Permission</h6> <!-- Fixed title -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="update-form"> <!-- Changed to update-form -->
                    @csrf
                    <input type="hidden" id="permissionId" name="id">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Permission Name *</label>
                                <input type="text" class="form-control" id="editPermissionName" name="name" placeholder="Enter permission name" required>
                            </div>

                            <!-- Group Name -->
                            <div class="col-12 p-1">
                                <label class="form-label">Group Name *</label>
                                <select class="form-control" id="editGroupName" name="group_name" required>
                                    <option value="">Select Group Name</option>
                                    <option value="category">Category</option>
                                    <option value="product">Product</option>
                                    <option value="customer">Customer</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer with Close + Submit -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="edit-modal-close-btn">
                    Close
                </button>
                <button type="button" class="btn btn-primary" id="updateSubmitBtn"> <!-- Changed to update -->
                    Update <!-- Changed text -->
                </button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ⭐ Make function global so getList() can call it
window.FillUpdateForm = async function(id) {
    try {
        document.getElementById('permissionId').value = id;

        const res = await axios.get('/permission/edit-by-id', {
            params: { id },
            withCredentials: true 
        });

        if (res.data.success && res.data.data) {
            const permission = res.data.data;
            document.getElementById('editPermissionName').value = permission.name;
            document.getElementById('editGroupName').value = permission.group_name;
        } else {
            throw new Error(res.data.message || 'Failed to load permission');
        }
    } catch (err) {
        console.error('FillUpdateForm error:', err);
        Swal.fire('Error', err.response?.data?.message || 'Failed to load permission', 'error');
    }
};

// ⭐ Update Submit
document.getElementById('updateSubmitBtn').addEventListener('click', async function(event) {
    event.preventDefault();

    const permissionId = document.getElementById('permissionId').value;
    const permissionName = document.getElementById('editPermissionName').value?.trim();
    const groupName = document.getElementById('editGroupName').value?.trim();

    if (!permissionName || !groupName) {
        return Swal.fire({icon:'error', title:'Oops...', text:'All fields are required!'});
    }

    try {
        const res = await axios.post('/permission/update', { 
            id: permissionId,
            name: permissionName, 
            group_name: groupName 
        });   // <-- THIS WAS MISSING EARLIER ✔ FIXED

        // Close Modal
        document.getElementById('edit-modal-close-btn').click();

        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: res.data.message || 'Permission updated successfully'
        });

        document.getElementById('update-form').reset();

        // Refresh table
        setTimeout(() => getList(), 300);

    } catch (err) {
        const msg = err?.response?.data?.message ||
                    err?.response?.data?.error ||
                    'An error occurred while updating the permission';
        Swal.fire({ icon:'error', title:'Error', text: msg });
        console.error('Update permission failed:', err?.response || err);
    }
});

// Reset form on modal close
$('#edit-permission-modal').on('hidden.bs.modal', function () {
    document.getElementById('update-form').reset();
});
</script>