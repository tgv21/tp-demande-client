const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#password');
const form = document.querySelector('form');

let emailReady = false;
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

    if(!emailReady || !passwordReady){
        result.textContent = "Un champ contient une erreur";
        result.style.color = "red";
        return;
    }

    const response = await fetch('/assets/php/api/signin.php', {
        method: "POST",
        body: new FormData(form),
    });

    const data = await response.json();

    if(!data.success){
        result.textContent = data.message;
        result.style.color = 'red';
    }else{
        result.textContent = "Connection réussie !";
        result.style.color = 'green';
    }
})