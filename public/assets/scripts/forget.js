$(()=>{
    if ($("#user_email").value != ""){

        let input_value = $("#user_email").val()
        $.post("../features/authentication.php",{key_word:input_value},(response)=>{
            if (response != ""){
                $("#user_email_check_div").html(response)

            }
            else {
                $("#user_email_check_div").html("")
            }

        })
    }
    $("#user_email").on("input",(input)=>{
        let input_value = input.target.value
        $.post("../features/authentication.php",{key_word:input_value},(response)=>{
            if (response != ""){
                $("#user_email_check_div").html(response)

            }
            else {
                $("#user_email_check_div").html("")
            }

        })
    })



})