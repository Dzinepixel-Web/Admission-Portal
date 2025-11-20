// 🟢 Add Course
$('#addCourseForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: 'save_course.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status) {
                Swal.fire('Success', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong!', 'error');
        }
    });
});

// 🟡 Edit button click — open modal and fill data
$(document).on('click', '.editBtn', function () {
    $('#edit_id').val($(this).data('id'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_session').val($(this).data('session'));
    $('#edit_amount').val($(this).data('amount'));
    new bootstrap.Modal(document.getElementById('editCourseModal')).show();
});

// 🔵 Update Course
$('#editCourseForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: 'save_course.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status) {
                Swal.fire('Updated!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong!', 'error');
        }
    });
});



// 🟢 Add Branch
$('#addBranchForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: 'save_course.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status) {
                Swal.fire('Success', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong!', 'error');
        }
    });
});

$(document).on('click', '.editBranchBtn', function () {
    $('#edit_branch_id').val($(this).data('branch-id'));
    $('#edit_course_name').val($(this).data('course-name'));
    $('#edit_branch_name').val($(this).data('branch-name'));
    $('#edit_duration').val($(this).data('duration'));
    new bootstrap.Modal(document.getElementById('editBranchModal')).show();
});

// 🔵 Update Branch
$('#editBranchForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: 'save_course.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status) {
                Swal.fire('Updated!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong!', 'error');
        }
    });
});