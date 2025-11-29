@extends('layout.sidenav-layout')

<style>
.form-check {
    margin-bottom: 10px;
}

.form-check-label {
    margin-left: 5px;
}
</style>

@section('admin')
<script type="text/javascript" src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Add Roles Permission</h1>
        <p>Add Roles Permission</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">Add Roles Permission</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">
        <div class="tile">
            <div class="tile-body">
                <form method="POST" id="permissionForm">
                    @csrf
                    
                    <!-- Role Selection -->
                    <div class="form-group">
                        <label for="role_name" class="control-label">Role</label>
                        <input
                            id="role_name"
                            type="text"
                            class="form-control"
                            value="{{ $role->name }}"
                            readonly
                        >
                        <input type="hidden" name="role_id" value="{{ $role->id }}">
                    </div>

                    <!-- Permissions Section -->
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="permissionAll" name="permissions[]" value="create">
                            <label class="control-label">All Permission</label>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="row">
                        @foreach ($permission_groups as $group)
                            @php
                                $groupPermissions = App\Models\User::getPermissionByGroupName($group->group_name);
                                $groupChecked = App\Models\User::roleHasPermissions($role, $groupPermissions);
                            @endphp

                            <div class="col-3">
                                <div class="form-check">
                                    <input
                                        class="form-check-input group-checkbox"
                                        type="checkbox"
                                        id="group_{{ Str::slug($group->group_name, '_') }}"
                                        data-group="{{ $group->group_name }}"
                                        {{ $groupChecked ? 'checked' : '' }}
                                    >
                                    <label class="control-label" for="group_{{ Str::slug($group->group_name, '_') }}">
                                        {{ $group->group_name }}
                                    </label>
                                </div>
                            </div>

                            <div class="col-9">
                                @foreach ($groupPermissions as $perm)
                                    @php
                                        $checked = $role->hasPermissionTo($perm->name);
                                    @endphp
                                    <div class="form-check">
                                        <input
                                            class="form-check-input perm-checkbox"
                                            type="checkbox"
                                            id="perm_{{ $perm->id }}"
                                            name="permissions[]"
                                            value="{{ $perm->name }}"
                                            data-group="{{ $group->group_name }}"
                                            {{ $checked ? 'checked' : '' }}
                                        >
                                        <label class="control-label" for="perm_{{ $perm->id }}" style="text-transform: capitalize">
                                            {{ $perm->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <!-- Submit Button -->
                    <div class="tile-footer">
                        <button class="btn btn-primary" type="submit" id="submitBtn">
                            <i class="fa fa-fw fa-lg fa-check-circle"></i>Save Permission
                        </button>
                        <button class="btn btn-secondary" type="reset">
                            <i class="fa fa-fw fa-lg fa-times-circle"></i>Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
$(document).ready(function() {
    // Group checkbox functionality
    $(document).on('change', '.group-checkbox', function() {
        const groupName = $(this).data('group');
        $(`.perm-checkbox[data-group="${groupName}"]`).prop('checked', $(this).is(':checked'));
    });

    // Individual permission checkbox functionality
    $(document).on('change', '.perm-checkbox', function() {
        const groupName = $(this).data('group');
        const allChecked = $(`.perm-checkbox[data-group="${groupName}"]:checked`).length === 
                          $(`.perm-checkbox[data-group="${groupName}"]`).length;
        $(`#group_${groupName.replace(/\s+/g, '_').toLowerCase()}`).prop('checked', allChecked);
    });

    // AJAX form submission
  $('#permissionForm').on('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = $('#submitBtn');
    const originalText = submitBtn.html();
    
    // Disable button and show loading
    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
    
    // Get form data
    const formData = $(this).serialize();
    const roleId = {{ $role->id }};
    
    $.ajax({
        url: "{{ route('admin.role.permission.update', $role->id) }}",
        type: "POST",
        data: formData,
        xhrFields: {
            withCredentials: true // Important for sending cookies
        },
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
            } else {
                showAlert('error', response.error || 'Something went wrong');
            }
        },
        error: function(xhr) {
            let errorMessage = 'Failed to update permissions';
            
            if (xhr.status === 401) {
                errorMessage = 'Authentication failed. Please login again.';
                // Redirect to login if token is invalid
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMessage = xhr.responseJSON.error;
            }
            
            showAlert('error', errorMessage);
        },
        complete: function() {
            // Re-enable button
            submitBtn.prop('disabled', false).html(originalText);
        }
    });
});

    // Function to show alert messages
    function showAlert(type, message) {
        // Remove existing alerts
        $('.alert-dismissible').remove();
        
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'fa-check' : 'fa-exclamation-triangle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <strong><i class="fa ${icon}"></i> </strong> ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        
        // Prepend alert to the form
        $('#permissionForm').prepend(alertHtml);
        
        // Auto remove success alert after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                $('.alert-dismissible').alert('close');
            }, 5000);
        }
    }

    // Reset form handler
    $('button[type="reset"]').on('click', function() {
        // Reset all checkboxes to their original state
        $('.perm-checkbox').each(function() {
            const originalChecked = $(this).attr('data-original-checked');
            if (originalChecked !== undefined) {
                $(this).prop('checked', originalChecked === 'true');
            }
        });
        
        $('.group-checkbox').each(function() {
            const groupName = $(this).data('group');
            const allChecked = $(`.perm-checkbox[data-group="${groupName}"]:checked`).length === 
                              $(`.perm-checkbox[data-group="${groupName}"]`).length;
            $(this).prop('checked', allChecked);
        });
    });

    // Store original checked state for reset functionality
    $('.perm-checkbox').each(function() {
        $(this).attr('data-original-checked', $(this).is(':checked'));
    });
});
</script>
@endsection