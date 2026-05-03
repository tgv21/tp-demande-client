const button = document.querySelector('#themeButton');
const body = document.querySelector('body');

if(body.className == '' || body.className == 'light'){
    button.textContent = 'Mode sombre';
}else button.textContent = 'Mode clair';

button.addEventListener('click', async () => {

    const res = await fetch('assets/php/api/themeButton.php');

    const data = await res.json();

    if(data.theme){
        body.className = 'light';
        button.textContent = "Mode sombre";
    }else{
        body.className = 'dark';
        button.textContent = 'Mode clair';
    }

    
});