<!-- Modal -->
<div class="modal fade animated zoomIn" id="import-permission-modal" tabindex="-1" role="dialog" aria-labelledby="createLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="createLabel">Import Permission</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            

            <div class="modal-body">
                <form id="save-form">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Import File File *</label>
                                <input type="file" class="form-control" id="importFile" name="import_file" required>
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
                <button type="button" class="btn btn-primary" id="ImportcreateSubmitBtn">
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

    document.getElementById('ImportcreateSubmitBtn').addEventListener('click', async (event) => {
        event.preventDefault();

        const importFileInput = document.getElementById('importFile');
        const importFile = importFileInput.files[0];

        if (!importFile) {
            Swal.fire('Error', 'Please select a file to import.', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('import_file', importFile);

        try {
            const response = await axios.post("/permission/import", formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });

            if (response.status === 200) {
                Swal.fire('Success', 'Permissions imported successfully!', 'success');
                document.getElementById('modal-close-btn').click();
                getList(); // Refresh the permission list
            } else {
                Swal.fire('Error', 'Failed to import permissions.', 'error');
            }
        } catch (error) {
            console.error('Error importing permissions:', error);
            Swal.fire('Error', 'An error occurred while importing permissions.', 'error');
        }
    });
</script>
