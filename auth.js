// Login
const loginForm = document.getElementById('loginForm');
if(loginForm){
    loginForm.addEventListener('submit', e => {
        e.preventDefault();
        const formData = new FormData(loginForm);
        fetch('api/login.php', {
            method: 'POST',
            body: formData
        }).then(res => res.text())
        .then(res => {
            if(res.includes('inválidos')){
                alert(res);
            } else {
                window.location.href = 'index.html';
            }
        });
    });
}

// Cadastro
const registerForm = document.getElementById('registerForm');
if(registerForm){
    registerForm.addEventListener('submit', e => {
        e.preventDefault();
        const formData = new FormData(registerForm);
        fetch('api/register.php', {
            method: 'POST',
            body: formData
        }).then(() => {
            window.location.href = 'login.html';
        });
    });
}

// Perfil
const profileForm = document.getElementById('profileForm');
if(profileForm){
    profileForm.addEventListener('submit', e => {
        e.preventDefault();
        const formData = new FormData(profileForm);
        fetch('api/update_profile.php', {
            method: 'POST',
            body: formData
        }).then(() => {
            alert('Perfil atualizado!');
            window.location.reload();
        });
    });
}
