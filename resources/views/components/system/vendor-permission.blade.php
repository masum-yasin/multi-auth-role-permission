<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Vendor Permission Tables</h1>
        <p>Vendor Permission</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">Vendor Permission Tables</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">
        <div class="text-right mb-3" width="100%">
            <button type="button" class="btn btn-primary"
                    data-toggle="modal" data-target="#create-modal_customer">
                Create
            </button>
        </div>

        <div class="tile">
            <h3 class="tile-title">Vendor Permission List</h3>
            <table class="table table-hover" id="TableData">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="TableList"></tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
    {{-- Axios CDN if not loaded globally --}}
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        // CSRF for Axios
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        const csrfTag = document.querySelector('meta[name="csrf-token"]');
        if (csrfTag) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfTag.getAttribute('content');
        }

        // Load list on ready
        $(document).ready(function () {
            getCustomList();
        });

        async function getCustomList() {
            try {
                let res = await axios.get("{{ route('vendor.system.permission.get') }}");

                let table = $('#TableData');
                let tableList = $('#TableList');

                if ($.fn.DataTable.isDataTable('#TableData')) {
                    table.DataTable().destroy();
                }

                tableList.empty();

                res.data.forEach(function (item, index) {
                    let statusStyle = item.is_admin == 2
                        ? 'background-color:#d4edda;color:#155724;border-color:#c3e6cb;'
                        : 'background-color:#f8d7da;color:#721c24;border-color:#f5c6cb;';

                    let row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.firstName ?? ''}</td>
                            <td>${item.lastName ?? ''}</td>
                            <td>${item.email ?? ''}</td>
                            <td>${item.mobile ?? ''}</td>
                            <td>
                                <select
                                    class="form-control form-control-sm userStatusSelect"
                                    data-id="${item.id}"
                                    style="${statusStyle}"
                                >
                                    <option value="2" ${item.is_admin == 2 ? 'selected' : ''}>Active</option>
                                    <option value="0" ${item.is_admin == 0 ? 'selected' : ''}>Inactive</option>
                                </select>
                            </td>
                            <td>
                                <div class="d-flex">
                                    
                                    <button data-id="${item.id}" class="btn btn-sm btn-outline-danger VendorUserdeleteBtn">Delete</button>
                                </div>
                            </td>
                        </tr>
                    `;
                    tableList.append(row);
                });


                

                table.DataTable({
                    order: [[0, 'asc']],
                    lengthMenu: [5, 10, 15, 20, 30]
                });

            } catch (error) {
                console.error('Error loading vendor permission list:', error);
            }
$(document).on('click', '.VendorUserdeleteBtn', function () {
    let id = $(this).data('id');
    $("#VendorUserdeleteID").val(id);
    $("#vendorUser-delete-modal").modal('show');
});

        }

       // 🔄 Change status – auto update DB, no button
// 🔄 Change status – confirm + auto update DB, no button
$(document).on('change', '.userStatusSelect', function () {
    let $select   = $(this);
    let userId    = $select.data('id');
    let newStatus = $select.val();            // "2" or "0"
    let oldStatus = $select.data('previous'); // previous value

    let isActivating = (newStatus == '2');

    let title = isActivating ? 'Activate vendor?'   : 'Deactivate vendor?';
    let text  = isActivating ? 'This vendor will be set to ACTIVE.'
                             : 'This vendor will be set to INACTIVE.';

    Swal.fire({
        icon: 'question',
        title: title,
        text: text,
        showCancelButton: true,
        confirmButtonText: 'Yes, confirm',
        cancelButtonText: 'Cancel'
    }).then(async (result) => {
        if (result.isConfirmed) {
            // Update inline color for new status
            if (newStatus == 2) {
                $select.attr(
                    'style',
                    'background-color:#d4edda;color:#155724;border-color:#c3e6cb;'
                );
            } else {
                $select.attr(
                    'style',
                    'background-color:#f8d7da;color:#721c24;border-color:#f5c6cb;'
                );
            }

            try {
                let res = await axios.post("{{ route('vendor.system.permission.status') }}", {
                    id: userId,
                    is_admin: newStatus
                });

                // Success message
                Swal.fire({
                    icon: isActivating ? 'success' : 'warning',
                    title: isActivating ? 'Activated' : 'Deactivated',
                    text: isActivating
                        ? 'Vendor has been set to ACTIVE.'
                        : 'Vendor has been set to INACTIVE.',
                    timer: 1500,
                    showConfirmButton: false
                });

            } catch (error) {
                console.error('Update error:', error.response ?? error);

                // Error message
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: 'Could not change vendor status. Please try again.'
                });

                // Revert select + color
                $select.val(oldStatus);
                if (oldStatus == 2) {
                    $select.attr(
                        'style',
                        'background-color:#d4edda;color:#155724;border-color:#c3e6cb;'
                    );
                } else {
                    $select.attr(
                        'style',
                        'background-color:#f8d7da;color:#721c24;border-color:#f5c6cb;'
                    );
                }
            }

        } else {
            // Cancel clicked → revert selection + style
            $select.val(oldStatus);
            if (oldStatus == 2) {
                $select.attr(
                    'style',
                    'background-color:#d4edda;color:#155724;border-color:#c3e6cb;'
                );
            } else {
                $select.attr(
                    'style',
                    'background-color:#f8d7da;color:#721c24;border-color:#f5c6cb;'
                );
            }
        }
    });
});


    </script>
@endpush
