<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #f7f7f7, #e5e5e5);
        }
        
        .glassmorphic {
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .gradient {
            background-image: linear-gradient(to bottom, #f7f7f7, #e5e5e5);
            padding: 10px;
            border-radius: 10px;
        }
        
        .login-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        
        .login-form input {
            padding: 10px;
            border: none;
            border-radius: 5px;
            margin-bottom: 10px;
            width: 100%;
        }
        
        .login-form input[type="submit"] {
            background-color: #04AA6D;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .login-form input[type="submit"]:hover {
            background-color: #03A879;
        }
        
        .register-link {
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="glassmorphic mx-auto w-1/2 p-10">
        <div class="gradient p-5">
            <h1 class="text-3xl text-emerald-600 font-bold mb-5">Login</h1>
            <form class="login-form" id="login-form">
                <input type="text" name="username" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="submit" value="Login">
            </form>
            <p class="register-link">Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error(error);
                alert('Error occurred while logging in. Please try again.');
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. It uses the Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout with gradients. The form includes validation rules for username and password input using standard HTML input pattern validators. The AJAX JavaScript code uses the fetch API to submit the credentials to the backend PHP script and handle the response or error alerts dynamically. The direct link to the register page is also included.