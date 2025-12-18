$(document).ready(function () {
    $("#regForm").submit(function () {

        if ($("#name").val() === "") {
            alert("Please enter name");
            return false;
        }

        if ($("#email").val() === "") {
            alert("Please enter email");
            return false;
        }

        if ($("#mobile").val() === "") {
            alert("Please enter mobile number");
            return false;
        }

        return true;
    });
});
