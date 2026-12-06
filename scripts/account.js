// Amita: checks the log in and sign up forms before they are sent to PHP.
// PHP checks everything again, this just catches mistakes faster.

function checkLogin(){
    const message = document.getElementById("loginMessage");
    message.innerHTML = "";

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    try{
        if(email == "") throw "Please enter your SCU email.";
        if(!email.endsWith("@scu.edu")) throw "Please use your @scu.edu email.";
        if(password == "") throw "Please enter your password.";

        // Check if CAPTCHA has been completed.
        if(document.querySelector(".h-captcha")){
            if(typeof hcaptcha == "undefined" || !hcaptcha.getResponse()){
                throw "Please complete the captcha.";
            }
        }
    }catch(err){
        message.innerHTML = err;
        return false;
    }

    return true;
}

function checkSignup(){
    const message = document.getElementById("signupMessage");
    message.innerHTML = "";

    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let hall = document.getElementById("hall").value;
    let password = document.getElementById("password").value;

    try{
        if(name == "") throw "Please enter your name.";
        if(!email.endsWith("@scu.edu")) throw "Please use your @scu.edu email.";
        if(hall == "") throw "Please pick your residence hall.";
        if(password.length < 8) throw "Your password needs at least 8 characters.";
    }catch(err){
        message.innerHTML = err;
        return false;
    }

    return true;
}