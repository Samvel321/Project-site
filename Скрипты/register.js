document.getElementById('registerForm').addEventListener('submit', async (event) => {
    event.preventDefault();

    const formData = {
        name: event.target.name.value,
        email: event.target.email.value,
        password: event.target.password.value
    };

    try {
        const response = await fetch('src/actions/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (response.ok) {
            document.getElementById('registerMessage').textContent = 'Регистрация успешна! Пожалуйста, подтвердите ваш email.';
        } else {
            document.getElementById('registerMessage').textContent = `Ошибка: ${result.message}`;
        }
    } catch (error) {
        document.getElementById('registerMessage').textContent = `Ошибка: ${error.message}`;
    }
});

function toggleRegisterButton() {
    document.getElementById('registerButton').disabled = !document.getElementById('terms').checked;
}
