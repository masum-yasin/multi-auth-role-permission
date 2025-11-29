<!-- Modal -->
<div class="modal fade animated zoomIn" id="add-permission-modal" tabindex="-1" role="dialog" aria-labelledby="createLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="createLabel">Add Permission</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

        

          

            <div class="modal-body">
                <form id="save-form">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Permission Name *</label>
                                <input type="text" class="form-control" id="permissionName" name="name" placeholder="Enter permission name" required>
                            </div>

                            <!-- Group Name -->
                            <div class="col-12 p-1">
                                <label class="form-label">Group Name *</label>
                                <select class="form-control" id="groupName" name="group_name" required>
                                    <option value="">Select Group Name</option>
                                    <option value="category">Category</option>
                                    <option value="product">Product</option>
                                    <option value="customer">Customer</option>
                                    <option value="Role And Permission">Role And Permission</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer with Close + Submit -->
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

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // send cookies with every axios request
    axios.defaults.withCredentials = true;

    document.getElementById('createSubmitBtn').addEventListener('click', async (event) => {
        event.preventDefault();

        const permissionName = document.getElementById('permissionName').value?.trim();
        const groupName = document.getElementById('groupName').value?.trim();

        if (!permissionName || !groupName) {
            return Swal.fire({icon:'error', title:'Oops...', text:'All fields are required!'});
        }

        try {
           const res = await axios.post('/permission/store', { 
            name: permissionName, 
             group_name: groupName 
            });

            // Close modal first
            document.getElementById('modal-close-btn').click();
            
            // Show success message
            await Swal.fire({ 
                icon:'success', 
                title:'Success!', 
                text: res.data.message || 'Permission created successfully' 
            });
            
            // Reset form
            document.getElementById('save-form').reset();
            
            // Refresh the permission list with small delay
            setTimeout(async () => {
                if (typeof getList === 'function') {
                    await getList();
                }
            }, 400);
            
        } catch (err) {
            const msg = err?.response?.data?.error || 
                       err?.response?.data?.message || 
                       'An error occurred while creating the permission';
            Swal.fire({ icon:'error', title:'Error', text: msg });
            console.error('Create permission failed:', err?.response || err);
        }
    });

    // Reset form when modal opens (optional)
    $('#add-permission-modal').on('show.bs.modal', function () {
        document.getElementById('save-form').reset();
    });
</script>