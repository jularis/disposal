$("#inscriptionForm").validator().on("submit", function (event) {
    if (event.isDefaultPrevented()) {
        // handle the invalid form...
        formError();
        submitMSG(false, "");
    } else {
        // everything looks good!
        event.preventDefault();
        submitForm();
    }
});


function submitForm(){
    // Initiate Variables With Form Content
   /* var nom = $("#name").val();
    var email = $("#email").val();
    var objet = $("#subject").val();
    var message = $("#message").val();*/

    $.ajax({
        type: "POST",
        url: "php/form-process.php",
        data: $("#inscriptionForm").serialize(),
        success : function(text){
            if (text == "success"){
                formSuccess();
            } else {
                formError();
                submitMSG(false,text);
            }
        }
    });
}

function formSuccess(){
    $("#inscriptionForm")[0].reset();
    submitMSG(true, "Votre inscription a ete enregistre avec succes.!")
}

function formError(){
    $("#inscriptionForm").removeClass().addClass('shake animated').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function(){
        $(this).removeClass();
    });
}

function submitMSG(valid, msg){
    if(valid){
        var msgClasses = "h3 text-center tada animated text-success";
    } else {
        var msgClasses = "h3 text-center text-danger";
    }
    $("#success").removeClass().addClass(msgClasses).text(msg);
}