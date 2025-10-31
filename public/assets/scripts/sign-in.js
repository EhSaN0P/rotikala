var onloadCallback = function() {
    grecaptcha.render('html_element', {
        'sitekey' : '6LeGEeorAAAAALB6HN8FJLRYSyfqqNsjr89QBihx'
    });
};


$(()=>{
    $("#email").on("input",(input)=>{
        let input_value = input.target.value
        $.post("../features/authentication.php",{sign_in_email:input_value},(response)=>{
            if (response != ""){
                $("#user_email_check_div").html(response)

            }
            else {
                $("#user_email_check_div").html("<br>")
            }

        })



    })

})

