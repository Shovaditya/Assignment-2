
$(document).ready(function() {

    $("#registrationForm").submit(function(event) {

        var name = $("#name").val().trim();
        var phone = $("#phone").val().trim();

        if (name === "") {
            alert("Please enter student name");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Enter a valid 10 digit phone number");
            event.preventDefault();
            return;
        }

        alert("Registration submitted successfully!");

    });

});
