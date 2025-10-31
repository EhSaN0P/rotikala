$(()=>{
    $("#password").on("input",(input)=>{
        let inputValue = input.target.value
        if (inputValue != "" && inputValue.length >=8){
            $(".change_pass_btn").attr("disabled",false)
        }
        else {
            $(".change_pass_btn").attr("disabled",true)
        }
    })

})