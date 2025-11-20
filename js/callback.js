
// console.log("fff");


$(document).ready(function () {

    $('#span_state').hide();
    jQuery(document).ready(function ($) {
        $('#applicant_country').change(function () {
            changeCourse();
            changeCountryFlag();
        });

        function changeCountryFlag() {
            var selectedCountryId = $('#applicant_country').val();
            console.log(selectedCountryId);

            $.ajax({
                type: 'GET',
                url: 'getdata.php',
                data: {
                    'action_type': 'country_code_list',
                    'country_id': selectedCountryId
                },
                success: function (data) {
                    var countryphonecode = "";
                    const obj = JSON.parse(data);
                    console.log(obj);
                    if (obj.success) {
                        $.each(obj.data, function (index, value) {
                            console.log(value);

                            countryphonecode = '+' + value.phonecode;
                            if (value.iso == "IN") {
                                $('#span_state').show();
                            } else {
                                $('#span_state').hide();
                            }
                        });
                    }

                    $('#phonecode').html(countryphonecode);
                },
                error: function () {
                    alert('Error: Something went wrong.');
                }
            });
        }

        function changeCourse() {
            var selectedCountry = $('#applicant_country').val();
            // console.log(selectedCountry);

            $.ajax({
                type: 'GET',
                url: 'getdata.php',
                data: {
                    'action_type': 'country_type_list',
                    'country_type': selectedCountry
                },
                success: function (data) {
                    var stateoptions = "<option value='0'>Select State</option>";
                    const obj = JSON.parse(data);
                    if (obj.success) {
                        $.each(obj.data, function (index, value) {
                            stateoptions += '<option value="' + value.id + '">' + value.name + '</option>';
                        });
                    }

                    $('#applicant_state').html(stateoptions);
                },
                error: function () {
                    alert('Error: Something went wrong.');
                }
            });
        }
    });
});



jQuery(document).ready(function ($) {
    $('#applicant_course').change(function () {
        changeCourse();
    });

    function changeCourse() {
        var selectedCourse = $('#applicant_course').val();
        // console.log(selectedCourse);

        $.ajax({
            type: 'GET',
            url: 'getdata.php',
            data: {
                'action_type': 'course_type_list',
                'course_type': selectedCourse
            },
            success: function (data) {
                var options = "<option value='0'>Select Branch</option>";
                const obj = JSON.parse(data);
                if (obj.success) {
                    $.each(obj.data, function (index, value) {
                        options += '<option value="' + value.id + '">' + value.name + '(' + value.duration + ' Years)</option>';
                    });
                }

                $('#course_branch').html(options);
            },
            error: function () {
                alert('Error: Something went wrong.');
            }
        });
    }
});

function refreshCaptcha() {
    var captchaImage = document.getElementById('captcha');
    captchaImage.src = 'generate-captcha.php?' + Date.now(); // Refresh the image by appending a timestamp
}

$(document).ready(function () {

    function resetFormFields() {
        $('#applicant_name').val('');
        $('#applicant_email_id').val('');
        $('#applicant_country').val('');
        $('#applicant_phone_no').val('');

        $('#applicant_course').val('');
        $('#course_branch').val('');

        var applicant_state2 = document.getElementById("applicant_state");
        if (applicant_state2) {
            $('#applicant_state').val('');
        }


        var course_branch2 = document.getElementById("course_branch");
        if (course_branch2) {
            $('#course_branch').val('');
        }

        document.getElementById('cloaemodalf').click();


    }

    function resetFormFields2() {
        document.getElementById('cloaemodalf').click();
    }

    document.getElementById('callBack').addEventListener('submit', function (event) {
        event.preventDefault();
        $('#applicant_name_validation').text('');
        $('#applicant_email_id_validation').text('');
        $('#applicant_country_validation').text('');
        $('#applicant_phone_no_validation').text('');
        $('#applicant_course_validation').text('');
        $('#applicant_state_validation').text('');
        $('#applicant_captcha_validation').text('');


        var course_branch = document.getElementById("course_branch");
        if (course_branch) {
            $('#course_branch_validation').text('');
            var course_branch = document.getElementById("course_branch").value;
        }


        var applicant_name = document.getElementById("applicant_name").value;

        var applicant_email_id = document.getElementById("applicant_email_id").value;
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        var applicant_country = document.getElementById("applicant_country").value;
        var applicant_phone_no = document.getElementById("applicant_phone_no").value;

        var applicant_stateid = document.getElementById("applicant_state");
        if (applicant_stateid) {
            var applicant_state = document.getElementById("applicant_state").value;
        }
        var applicant_course = document.getElementById("applicant_course").value;
        var captcha_input = document.getElementById("captcha_input").value;

        if (applicant_name == "") {
            $('#applicant_name_validation').text('enter name.');
        } else if (/\d/.test(applicant_name)) {
            $('#applicant_name_validation').text('invalid name. numbers are not allowed.');
        } else if (applicant_email_id == "") {
            $('#applicant_email_id_validation').text('enter email.');
        } else if (!emailRegex.test(applicant_email_id)) {
            $('#applicant_email_id_validation').text('invalid email.');
        } else if (applicant_country == "") {
            $('#applicant_country_validation').text('select country');
        } else if (applicant_phone_no == "") {
            $('#applicant_phone_no_validation').text('enter phone number');
        } else if (!/^[0-9]+$/.test(applicant_phone_no)) {
            $('#applicant_phone_no_validation').text('enter valid phone number');
        } else if (applicant_course == "0") {
            $('#applicant_course_validation').text('enter course');
        } else if (course_branch == "") {
            $('#course_branch_validation').text('enter branch');
        } else if (applicant_country == '99' && applicant_state == '0') {
            $('#applicant_state_validation').text('select state');
        } else if (captcha_input == '') {
            $('#applicant_captcha_validation').text('enter captcha code');

        } else {

            const formData = new FormData(this);
            formData.append('action_type', 'create_record');
            fetch('getdata.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {

                    console.log(data);
                    if (data.success) {
                        alert("Dear " + applicant_name + ",\nThank you for your inquiry. We appreciate your interest in our college. A representative will reach out to you shortly to address your questions and provide more information.");

                        this.reset();
                        refreshCaptcha();

                    } else {
                        alert(data.message);
                        // resetFormFields2();
                        this.reset();
                    }
                })
                .catch(error => {

                    alert("Something went wrong.");
                });

        }
    });
});

