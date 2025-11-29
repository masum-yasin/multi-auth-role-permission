<!-- Update Role Modal -->
<div class="modal fade animated zoomIn" id="update-roles-modal" tabindex="-1" role="dialog" aria-labelledby="updateLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="updateLabel">Update Role</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="update-form">
                    <input type="hidden" id="update_role_id">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Role Name *</label>
                                <input type="text" class="form-control" id="update_role_name" placeholder="Enter role name" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-primary" id="updateSubmitBtn">
                    Update
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Update role
document.getElementById('updateSubmitBtn').addEventListener('click', async (event) => {
    event.preventDefault();

    const roleId = document.getElementById('update_role_id').value;
    const roleName = document.getElementById('update_role_name').value?.trim();
    
    if (!roleName) {
        return Swal.fire({ icon: 'error', title: 'Oops...', text: 'Role name is required!' });
    }

    try {
        const res = await axios.post('/role/update', { 
            id: roleId, 
            name: roleName 
        });

        $("#update-roles-modal").modal('hide');
        Swal.fire({ icon: 'success', title: 'Success!', text: res.data.message || 'Role updated successfully' });
        await RoleGetList();
    } catch (err) {
        const msg = err?.response?.data?.error || err?.response?.data?.message || 'An error occurred while updating the role';
        Swal.fire({ icon: 'error', title: 'Error', text: msg });
        console.error('Update role failed:', err?.response || err);
    }
});
</script>