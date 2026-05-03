const emailInput = document.querySelector('#email');
const usernameInput = document.querySelector('#username');
const passwordInput = document.querySelector('#password');
const form = document.querySelector('form');

let emailReady = false;
let usernameReady = false;
let passwordReady = false;

emailInput.addEventListener('input', () => {
    const value = emailInput.value;
    const p = document.querySelector('#email_error');
    emailReady = false;

    if(value === '') p.textContent = '';

    else if(!(/^[^\s@]+@[^\s@]+\.[^\s@]+$/).test(value)){
        p.textContent = "Email invalide";
    }

    else if(value.length > 99){
        p.textContent = "Email trop long";
    }

    else{
        p.textContent = '';
        emailReady = true;
    };
});

usernameInput.addEventListener('input', () => {
    const value = usernameInput.value;
    const p = document.querySelector('#username_error');
    usernameReady = false;

    if(value === '') p.textContent = '';

    else if(!(/^[a-zA-Z0-9]+$/).test(value)){
        p.textContent = "Le pseudo ne peut contenir que des majuscules, minuscules et chiffres";
    }

    else if(value.length < 4){
        p.textContent = "4 caractères minimum";
    }

    else if(value.length > 49){
        p.textContent = "49 caractères maximum";
    }

    else{
        p.textContent = '';
        usernameReady = true;
    }
});

passwordInput.addEventListener('input', () => {
    const value = passwordInput.value;
    const p = document.querySelector('#password_error');
    passwordReady = false;

    if(value === '') p.textContent = '';

    else if(value.length < 8){
        p.textContent = "8 caractères minimum";
    }

    else if(value.length > 49){
        p.textContent = "49 caractères maximum";
    }

    else {
        p.textContent = '';
        passwordReady = true;
    }
});

form.addEventListener('submit', async(e) => {
    e.preventDefault();
    let result = document.querySelector('#result');

    if(!emailReady || !usernameReady || !passwordReady){
        result.textContent = "Un champ contient une erreur";
        result.style.color = "red";
        return;
    }

    const response = await fetch('/assets/php/api/signup.php', {
        method: "POST",
        body: new FormData(form),
    });

    const data = await response.json();

    if(!data.success){
        result.textContent = data.message;
        result.style.color = 'red';
    }else{
        result.textContent = "Compte créé !";
        result.style.color = 'green';
    }
})