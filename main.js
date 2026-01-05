// Variables
const singupForm = document.querySelector("#sign-form");
const loginForm = document.querySelector("#log-form");
const userInput = document.querySelector("#user");
const emailInput = document.querySelector("#email");
const passInput = document.querySelector("#pass");
const loginEmail = document.querySelector("#login-email");
const loginPass = document.querySelector("#login-pass");
const passRepeateInput = document.querySelector("#pass-repeate");
const signErrorMsg = document.querySelector("#error");
const logErrorMsg = document.querySelector("#error-msg");
const signupPassEye = document.querySelector("#signup-eye");
const loginPassEye = document.querySelector("#login-eye");
const loginPage = document.querySelector("#login");
const signupPage = document.querySelector("#signup");
const inputs = [userInput, emailInput, passInput, passRepeateInput, loginEmail, loginPass];

// showing the signup form first
loginPage.addEventListener("click", () => {
    loginForm.style.display = "block";
    singupForm.style.display = "none";
})

// toggling to signup form by the link
signupPage.addEventListener("click", () => {
    singupForm.style.display = "block";
    loginForm.style.display = "none";
})

singupForm.addEventListener("submit", (e) => {
    // errors of the signup page
    let errors = [];

    errors = signupPageErrors(user.value, email.value, pass.value, passRepeateInput.value);
    // preventing the submmition if there is errors
    if(errors.length > 0) {
        e.preventDefault();
        signErrorMsg.textContent = errors.join(". ");
    }
}
)

loginForm.addEventListener("submit", (e) => {
    // errors of the login page
    let errors = [];

    errors = loginPageErrors(loginEmail.value, loginPass.value);
    // preventing the submmition if there is errors
    if(errors.length > 0) {
        e.preventDefault();
        logErrorMsg.textContent = errors.join(". ");
    }
}
)

function signupPageErrors(user, email, pass, passrepeate){
    let errors = [];

    if (user == "" || user == null) {
        errors.push("Username is required");
        userInput.parentElement.classList.add("error");
    }
    if (email == "" || email == null) {
        errors.push("Email is required");
        emailInput.parentElement.classList.add("error");
    }
    else if(! /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|.(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/.test(email)) {
        errors.push("Email is not valid");
        emailInput.parentElement.classList.add("error");
    }
    if (pass == "" || pass == null) {
        errors.push("Password is required");
        passInput.parentElement.classList.add("error");
    }
    if (passrepeate == "" || passrepeate == null) {
        errors.push("You should repeate the password");
        passRepeateInput.parentElement.classList.add("error");
    }
    else if(pass !== passrepeate) {
        errors.push("Passwords are not identical.");
        passInput.parentElement.classList.add("error");
        passRepeateInput.parentElement.classList.add("error");
    }
    else if(pass.length < 6) {
        errors.push("Password should contain at least 6 characters");
        passInput.parentElement.classList.add("error");
    }

    return errors;
}

function loginPageErrors(email, pass){
    let errors = [];

     if (email == "" || email == null) {
        errors.push("Email is required");
        loginEmail.parentElement.classList.add("error");
    }
    if (pass == "" || pass == null) {
        errors.push("Password is required");
        loginPass.parentElement.classList.add("error");
    }

    return errors;
}

// remove the error
inputs.forEach(input => {
    input.addEventListener("input", () => {
        if(input.parentElement.classList.contains("error")){
        input.parentElement.classList.remove("error");
        logErrorMsg.textContent = "";
        signErrorMsg.textContent = "";
    }
    })
})

// show and hide password
signupPassEye.addEventListener("click", () => {
        signupPassEye.classList.toggle("fa-eye-slash");
        let type1 = passInput.getAttribute("type");
        let type2 = passRepeateInput.getAttribute("type");
        type1 = type1 == "password" ? "text" : "password";
        type2 = type2 == "password" ? "text" : "password";
        passInput.setAttribute("type", type1);
        passRepeateInput.setAttribute("type", type2);
})
loginPassEye.addEventListener("click", () => {
        loginPassEye.classList.toggle("fa-eye-slash");
        let type = loginPass.getAttribute("type");
        type = type == "password" ? "text" : "password";
        loginPass.setAttribute("type", type);
})