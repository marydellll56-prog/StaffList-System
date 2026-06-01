<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blossom - Register</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap');
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Jost', sans-serif;
            background: #fce8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .bp-card {
            background: #fff5f9;
            border: 1px solid #f0c0d8;
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow: 0 4px 32px rgba(232, 160, 192, 0.2);
        }
        
        .bp-card-top {
            background: #f7d6e4;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid #f0c0d8;
        }
        
        .bp-card-top h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.7rem;
            font-weight: 600;
            color: #a04070;
            margin-bottom: 4px;
        }
        
        .bp-card-top p {
            font-size: 0.82rem;
            color: #c080a0;
            font-weight: 300;
            letter-spacing: 0.3px;
        }
        
        .bp-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e8a0c0;
            display: inline-block;
            margin: 8px 4px 0;
        }
        
        .bp-form {
            padding: 1.8rem 2rem 1.5rem;
        }
        
        .bp-label {
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 1px;
            color: #c07090;
            display: block;
            margin-bottom: 6px;
            text-transform: uppercase;
        }
        
        .bp-input {
            width: 100%;
            border: 1px solid #f0c0d8;
            border-radius: 10px;
            background: #fff0f5;
            color: #7a3058;
            font-family: 'Jost', sans-serif;
            font-size: 0.95rem;
            padding: 10px 14px;
            margin-bottom: 0.3rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        
        .bp-input:focus {
            border-color: #d080a8;
            box-shadow: 0 0 0 3px rgba(240, 192, 216, 0.5);
        }
        
        .bp-input::placeholder {
            color: #d8a0bc;
        }

        .bp-input.error {
            border-color: #dc3545 !important;
            background-color: #ffe5e5;
        }
        
        .bp-btn {
            width: 100%;
            background: #d4608a;
            color: #fff5f9;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1.5px;
            border: none;
            border-radius: 10px;
            padding: 12px;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 0.8rem;
            text-transform: uppercase;
        }
        
        .bp-btn:hover:not(:disabled) {
            background: #b8507a;
        }

        .bp-btn:disabled {
            background: #e0a0b8;
            cursor: not-allowed;
        }
        
        .bp-foot {
            text-align: center;
            font-size: 0.85rem;
            color: #c080a0;
            padding: 0.8rem 2rem 1.8rem;
        }
        
        .bp-foot a {
            color: #d4608a;
            text-decoration: none;
            font-weight: 500;
        }
        
        .bp-foot a:hover {
            text-decoration: underline;
        }
        
        .error-msg {
            color: #dc3545;
            font-size: 0.75rem;
            margin-bottom: 0.8rem;
            display: block;
            min-height: 18px;
        }
        
        .toast-area {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 9999;
        }
        
        .toast {
            background: #fff0f6;
            border: 1px solid #f0b0cc;
            border-left: 4px solid #d4608a;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.8rem;
            color: #a04070;
            font-weight: 500;
            min-width: 250px;
            animation: tIn 0.3s ease, tOut 0.4s ease 2.8s forwards;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .toast.err {
            border-left-color: #c84070;
            color: #c84070;
            background: #ffe5e5;
        }

        .toast.success {
            border-left-color: #28a745;
            color: #28a745;
            background: #e5ffe5;
        }
        
        @keyframes tIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes tOut {
            from { opacity: 1; }
            to { opacity: 0; transform: translateY(-6px); }
        }

        @media (max-width: 480px) {
            .bp-card { max-width: 95vw; }
            .bp-card-top h2 { font-size: 1.4rem; }
            .bp-form { padding: 1.2rem 1.5rem; }
            .toast-area { right: 10px; left: 10px; }
            .toast { min-width: auto; }
        }
    </style>
</head>
<body>
    <div class="toast-area" id="toasts"></div>
    
    <div class="bp-card">
        <div class="bp-card-top">
            <h2>Create Account</h2>
            <p>Register to get started</p>
            <div>
                <span class="bp-dot"></span>
                <span class="bp-dot"></span>
                <span class="bp-dot"></span>
            </div>
        </div>
        <div class="bp-form">
            <form id="registerForm">
                @csrf
                <label class="bp-label">Full Name</label>
                <input class="bp-input" type="text" id="name" name="name" placeholder="John Doe" required autocomplete="off" />
                <span id="nameError" class="error-msg"></span>
                
                <label class="bp-label">Email address</label>
                <input class="bp-input" type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="off" />
                <span id="emailError" class="error-msg"></span>
                
                <label class="bp-label">Password</label>
                <input class="bp-input" type="password" id="password" name="password" placeholder="••••••••" required autocomplete="new-password" />
                <span id="passwordError" class="error-msg"></span>
                
                <label class="bp-label">Confirm Password</label>
                <input class="bp-input" type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" />
                <span id="confirmError" class="error-msg"></span>
                
                <button type="submit" class="bp-btn" id="submitBtn">Register</button>
            </form>
        </div>
        <div class="bp-foot">
            Already have an account? <a href="/">Sign in here</a>
        </div>
    </div>
    
    <script>
        function showToast(message, type = 'success') {
            const toastArea = document.getElementById('toasts');
            const toast = document.createElement('div');
            toast.className = 'toast ' + type;
            toast.textContent = message;
            toastArea.appendChild(toast);
            setTimeout(() => toast.remove(), 3300);
        }

        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Clear errors
            document.getElementById('nameError').textContent = '';
            document.getElementById('emailError').textContent = '';
            document.getElementById('passwordError').textContent = '';
            document.getElementById('confirmError').textContent = '';
            
            ['name', 'email', 'password', 'password_confirmation'].forEach(id => {
                document.getElementById(id).classList.remove('error');
            });
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Registering...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("register.store") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    }
                });

                const data = await response.json();
                console.log('Response:', data);
                
                if (data.success) {
                    showToast('✅ ' + data.message, 'success');
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 1500);
                } else if (data.errors) {
                    let hasError = false;
                    Object.entries(data.errors).forEach(([field, messages]) => {
                        const errorEl = document.getElementById(field + 'Error');
                        if (errorEl) {
                            errorEl.textContent = messages[0];
                            document.getElementById(field).classList.add('error');
                            hasError = true;
                        }
                    });
                    if (hasError) {
                        showToast('❌ Please fix the errors above', 'err');
                    }
                } else {
                    showToast('❌ ' + (data.message || 'Registration failed'), 'err');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('❌ Network error: ' + error.message, 'err');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Register';
            }
        });
    </script>
</body>
</html>