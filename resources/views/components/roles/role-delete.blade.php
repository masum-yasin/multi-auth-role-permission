<!-- Delete Confirmation Modal -->
<div class="modal fade animated zoomIn" id="delete-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <h5 class="mt-3">Are you sure you want to delete this role?</h5>
                <input type="hidden" id="deleteID">
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Delete role
document.getElementById('confirmDeleteBtn').addEventListener('click', async (event) => {
    event.preventDefault();

    const roleId = document.getElementById('deleteID').value;

    try {
        const res = await axios.post('/role/delete', { id: roleId });

        $("#delete-modal").modal('hide');
        Swal.fire({ icon: 'success', title: 'Success!', text: res.data.message || 'Role deleted successfully' });
        await RoleGetList();
    } catch (err) {
        const msg = err?.response?.data?.error || err?.response?.data?.message || 'An error occurred while deleting the role';
        Swal.fire({ icon: 'error', title: 'Error', text: msg });
        console.error('Delete role failed:', err?.response || err);
    }
});
</script>



