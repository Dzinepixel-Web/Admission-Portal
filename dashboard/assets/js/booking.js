function somethingWrong(){
    Swal.fire({
        html: '<div class="mt-3"><lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon><div class="mt-4 pt-2 fs-15"><h4>Oops...! Something went Wrong !</h4></div></div>',
        showCancelButton: !0,
        showConfirmButton: !1,
        cancelButtonClass: "btn btn-primary w-xs mb-1",
        cancelButtonText: "Dismiss",
        buttonsStyling: !1,
        showCloseButton: !0
    })
}


function resetFormFields(){
    var inputFields = document.querySelectorAll('#booking_form input');
    inputFields.forEach(function(input) {
        if(input.type !== 'submit'){
            input.value = '';
        }
    });

     

        var selectIds = ['gender','category','course_program','stream','accomodation','highest_qualification',];
         
        selectIds.forEach(function(selectId) {
            var selectOption = document.getElementById(selectId);

            if(selectOption){
                selectOption.value = '';
            }
        });
		
		  if (document.getElementById("undertaking").checked) {
            document.getElementById("undertaking").remove();
           
        }
}

document.getElementById('booking_form').addEventListener('submit', function () {
    event.preventDefault();

    var name = document.getElementById("name").value;
    var dob = document.getElementById("dob").value;
    var gender = document.getElementById("gender").value;
    var category = document.getElementById("category").value;
    var phone = document.getElementById("phone").value;
    var address = document.getElementById("address").value;
    var course_program = document.getElementById("course_program").value;
    var stream = document.getElementById("stream").value;
    var accomodation = document.getElementById("accomodation").value;
    var highest_qualification = document.getElementById("highest_qualification").value;
    var grade = document.getElementById("grade").value;
	var declar = document.getElementById("undertaking").checked;


    if(name == "") {
        Swal.fire("Alert!", "Enter Your Name", "warning");
    }else if (/\d/.test(name)) {
        Swal.fire("Invalid Name!", "Name cannot contain numbers.", "error");
    }else if(/\d/.test(name)) {
        Swal.fire("Invalid Name!", "Name cannot contain numbers.", "error");
    }else if(dob =="") {
        Swal.fire("Alert!", "Enter Your Date Of Birth", "warning");
    // }else if(userDOB > new Date()){
    //     Swal.fire("Alert!", "Please Enter a Date of Birth before the current year", "warning");
    }else if(gender ==""){
        Swal.fire("Alert!", "Please Select Your Gender", "warning");
    }else if(category ==""){
        Swal.fire("Alert!", "Please Select Your Category", "warning");
    }else if (phone == "") {
        Swal.fire("Alert!", "Enter Contact Number", "warning");
    }else if (!/^[0-9]+$/.test(phone)) {
        Swal.fire("Alert!", "Input Contact Number(number only)", "warning");
    }else if (phone.length !== 10 || !/^[0-9]+$/.test(phone)) {
        Swal.fire("Alert!", "Input 10 digit Mobile Number", "warning");
    }else if(address =="") {
        Swal.fire("Alert!", "Please Enter Your Address", "warning");
    }else if(course_program =""){
        Swal.fire("Alert!", "Please Select Your Course Program", "warning");
    }else if(stream =="") {
        Swal.fire("Alert!", "Please Select Your Stream", "warning");
    }else if(accomodation ==""){
        Swal.fire("Alert!", "Please Select Your Accomodation", "warning");
    }else if(highest_qualification ==""){
        Swal.fire("Alert!", "Please Select Your Highest Qualification", "warning");
    }else if(grade ==""){
        Swal.fire("Alert!", "Please Enter your Grade", "warning");
    }else if(declar == false){
        Swal.fire("Alert!", "Please Select terms and conditions ", "warning");
    }else{
    // console.log('jsdfkjsdfbck');
        $('#form_book').prop('disabled', true);
        $('#form_book').text('Loading...');
        const formData = new FormData(this);
        formData.append('action_type', 'insert_booking_form');

        fetch('../dashboard/booking_insert.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                    $('#form_book').prop('disabled', false);
                    $('#form_book').text('SUBMIT');
                if (data.success) {
                    Swal.fire("success", "Your admission form has been successfully submitted!");
                    // resetFormFields();
                    this.reset();

                } else {
                    if (data.message) {
                        Swal.fire("Error!", data.message, "error");
                    } else {
                        Swal.fire("Error!", "Your admission form submission has failed.", "error");
                    }
                }
            })
            .catch(error => {
                    $('#form_book').prop('disabled', false);
                    $('#form_book').text('SUBMIT');
                    Swal.fire("Error!", "Something Went Wrong", "error")
            });
    }
});