const form = document.getElementById("loginForm");

form.addEventListener("submit", function(e){

    e.preventDefault();

    let valid = true;

    const username = document.getElementById("username");
    const password = document.getElementById("password");

    const usernameError = document.getElementById("usernameError");
    const passwordError = document.getElementById("passwordError");

    usernameError.textContent = "";
    passwordError.textContent = "";

    if(username.value.trim() === ""){
        usernameError.textContent = "Username tidak boleh kosong.";
        valid = false;
    }

    if(password.value.trim() === ""){
        passwordError.textContent = "Password tidak boleh kosong.";
        valid = false;
    }

    if(valid){
        form.submit();
    }
});
    const togglePassword = document.getElementById("togglePassword");
    const password = document.getElementById("password");

    togglePassword.addEventListener("click", function(){

    if(password.type === "password"){
        password.type = "text";
        togglePassword.textContent = "🙈";
    }else{
        password.type = "password";
        togglePassword.textContent = "👁";
    }

    });

