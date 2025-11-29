<!-- Delete Confirmation Modal -->

<div class="modal fade animated zoomIn" id="vendorUser-delete-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content rounded-3 shadow-lg border-0">

      <div class="modal-header text-white" style="background-color:#17a2b8;">
        <h5 class="modal-title" id="exampleModalLongTitle">Delete Permission</h5> <!-- Changed title -->
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body text-center">
        <div class="mb-3">
          <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
        </div>
        <h3 class="mt-3 text-warning">Are you sure?</h3>
        <p class="mb-4 text-muted">This permission will be permanently deleted and cannot be recovered.</p> <!-- Updated text -->
        <input type="hidden" id="VendorUserdeleteID">
      </div>

      <div class="modal-footer justify-content-center">
        <button type="button" id="delete-modal-close" class="btn btn-light mx-2" data-dismiss="modal">
          <i class="fas fa-times-circle"></i> Cancel
        </button>
        <button type="button" id="confirmDelete" class="btn btn-danger px-4">
          <i class="fas fa-trash-alt"></i> Delete
        </button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Delete function
    async function itemDelete() {
        const id = document.getElementById('VendorUserdeleteID').value.trim();
        
        if (!id) {
            return Swal.fire({
                title: 'Error!',
                text: 'Permission ID is required.',
                icon: 'error',
                confirmButtonText: 'Okay'
            });
        }

        // Show confirmation with more details
        const result = await Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        });

        if (!result.isConfirmed) {
            return; // User canceled the deletion
        }

        try {
            // Make the delete request
            const res = await axios.post("{{ route('vendor.user.data.delete') }}", { 
                id: id 
            }, { 
                withCredentials: true 
            });

            if (res.data.success) {
                // Close the modal
                document.getElementById('delete-modal-close').click();
                
                await Swal.fire({
                    title: 'Deleted!',
                    text: res.data.message || 'Permission has been deleted.',
                    icon: 'success',
                    confirmButtonText: 'Okay',
                    timer: 2000,
                    timerProgressBar: true
                });
                
                // Refresh the permission list with small delay
                setTimeout(async () => {
                    if (typeof getCustomList === 'function') {
                        await getCustomList();
                    }
                }, 500);
            } else {
                throw new Error(res.data.message || 'Failed to delete permission');
            }
        } catch (error) {
            console.error('Delete error:', error);
            
            // Better error message
            let errorMessage = 'Permission deletion failed.';
            if (error.response?.data?.message) {
                errorMessage = error.response.data.message;
            } else if (error.message) {
                errorMessage = error.message;
            }
            
            Swal.fire({
                title: 'Error!',
                text: errorMessage,
                icon: 'error',
                confirmButtonText: 'Okay'
            });
        }
    }

    // Event listener for delete confirm button in modal
    document.getElementById('confirmDelete').addEventListener('click', itemDelete);

    // When opening the delete modal, set the hidden ID field
    $('#vendorUser-delete-modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);   // Button that triggered the modal
        const permissionId = button.data('id');  // Extract info from data-* attributes
        document.getElementById('VendorUserdeleteID').value = permissionId;
    });
</script>
