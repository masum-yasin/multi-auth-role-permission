<!-- Add Role Modal -->
<div class="modal fade animated zoomIn" id="add-roles-modal" tabindex="-1" role="dialog" aria-labelledby="createLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="createLabel">Create Role</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="save-form">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Role Name *</label>
                                <input type="text" class="form-control" id="role" name="role" placeholder="Enter role name" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="modal-close-btn">
                    Close
                </button>
                <button type="button" class="btn btn-primary" id="createSubmitBtn">
                    Submit
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    // Fill update form
async function FillUpdateForm(id) {
    try {
        let res = await axios.get('/role/editById?id=' + id);
        let role = res.data;
        $("#update_role_id").val(role.id);
        $("#update_role_name").val(role.name);
    } catch (error) {
        console.error('Error filling update form:', error);
        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load role data' });
    }
}

// Create role
document.getElementById('createSubmitBtn').addEventListener('click', async (event) => {
    event.preventDefault();

    const roleName = document.getElementById('role').value?.trim();
    if (!roleName) {
        return Swal.fire({ icon: 'error', title: 'Oops...', text: 'Role name is required!' });
    }

    try {
        const res = await axios.post('/role/store', { name: roleName });

        document.getElementById('modal-close-btn').click();
        Swal.fire({ icon: 'success', title: 'Success!', text: res.data.message || 'Role created successfully' });
        document.getElementById('save-form').reset();
        await RoleGetList();
    } catch (err) {
        const msg = err?.response?.data?.error || err?.response?.data?.message || 'An error occurred while creating the role';
        Swal.fire({ icon: 'error', title: 'Error', text: msg });
        console.error('Create role failed:', err?.response || err);
    }
});
</script>