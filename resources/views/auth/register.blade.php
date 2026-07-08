<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SMART GROCERY PLANNER</title>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, 
                rgba(209, 250, 229, 0.95) 0%,
                rgba(236, 253, 245, 0.95) 100%),
                url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, 
                #708238, 
                #7a8f2a, 
                #9aa64a);
            z-index: 10;
        }

        .container {
            width: 100%;
            max-width: 440px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 
                0 20px 60px rgba(5, 150, 105, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, 
                #708238, 
                #7a8f2a, 
                #9aa64a);
            border-radius: 1.5rem 1.5rem 0 0;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #708238, #7a8f2a);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.8rem;
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.3);
        }

        h1 {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #708238, #7a8f2a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
        }

        input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border-radius: 0.75rem;
            border: 2px solid #e5e7eb;
            background: #f9fafb;
            font-size: 0.9375rem;
            transition: all 0.3s ease;
            color: #111827;
        }

        input:focus {
            outline: none;
            border-color: #708238;
            background: white;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
            transform: translateY(-1px);
        }

        input::placeholder {
            color: #9ca3af;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 0.25rem;
            transition: all 0.2s;
            font-size: 1rem;
        }

        .password-toggle:hover {
            color: #708238;
            background: #f7f8ed;
        }

        .error-message {
            font-size: 0.8125rem;
            color: #dc2626;
            margin-top: 0.375rem;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        .error-message i {
            font-size: 0.75rem;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #708238, #7a8f2a);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-size: 0.9375rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
            margin-top: 1rem;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #556b2f, #6b7d2a);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .login-link p {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .login-link a {
            color: #708238;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            transition: all 0.2s;
        }

        .login-link a:hover {
            color: #556b2f;
            gap: 0.5rem;
        }

        /* Session Status */
        .session-status {
            background: #f7f8ed;
            border: 1px solid #d7de9b;
            border-radius: 0.75rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1.5rem;
            color: #065f46;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .session-status i {
            color: #708238;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .card {
                padding: 2rem 1.5rem;
            }
            
            h1 {
                font-size: 1.75rem;
            }
            
            .logo {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .logo {
            animation: float 4s ease-in-out infinite;
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            border-radius: 2px;
            background: #e5e7eb;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-weak {
            background: #ef4444;
            width: 25%;
        }

        .strength-medium {
            background: #f59e0b;
            width: 50%;
        }

        .strength-strong {
            background: #8a9a3a;
            width: 75%;
        }

        .strength-very-strong {
            background: #708238;
            width: 100%;
        }

        .strength-text {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.25rem;
            text-align: right;
        }

        /* Smart Grocery auth theme */
        :root {
            --sg-pink: #F5788B;
            --sg-orange: #FFAE56;
            --sg-yellow: #F7E49B;
            --sg-green: #A4CE8B;
            --sg-teal: #86BCBD;
            --sg-ink: #243238;
            --sg-muted: #66757b;
        }

        body {
            font-family: "Plus Jakarta Sans", Figtree, system-ui, sans-serif;
            background:
                linear-gradient(115deg, rgba(36, 50, 56, .78), rgba(36, 50, 56, .48)),
                url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1800&q=80') center / cover fixed;
        }

        body::before {
            background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
        }

        .container {
            max-width: 430px;
        }

        .card {
            background: linear-gradient(145deg, rgba(255,255,255,.97), rgba(255,248,236,.92));
            border-radius: 2rem;
            padding: 2rem;
            box-shadow: 0 30px 90px rgba(0,0,0,.25);
            border: 1px solid rgba(255,255,255,.72);
        }

        .card::before {
            background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
        }

        .logo {
            background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
            border-radius: 20px;
            box-shadow: 0 16px 34px rgba(245, 120, 139, .28);
        }

        h1 {
            font-size: 1.55rem;
            letter-spacing: 0;
            background: linear-gradient(135deg, var(--sg-ink), var(--sg-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle,
        label,
        .login-link p {
            color: var(--sg-muted);
        }

        input {
            border: 1px solid rgba(36,50,56,.12);
            background: rgba(255,255,255,.86);
            border-radius: 1rem;
        }

        input:focus {
            border-color: var(--sg-orange);
            box-shadow: 0 0 0 4px rgba(255, 174, 86, .22);
        }

        .input-icon,
        .login-link a {
            color: var(--sg-pink);
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
            border-radius: 999px;
            font-weight: 800;
            box-shadow: 0 16px 34px rgba(245,120,139,.28);
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #df6275, #f59b3a);
            box-shadow: 0 20px 42px rgba(245,120,139,.34);
        }

        .strength-strong,
        .strength-very-strong {
            background: var(--sg-green);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        
        <!-- Session Status -->
        @if(session('status'))
            <div class="session-status">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
        @endif

        <!-- Header -->
        <div class="header">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>CREATE ACCOUNT</h1>
            <p class="subtitle">Join Smart Grocery Planner today</p>
        </div>

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name">Full Name</label>
                <div class="input-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder="John Doe"
                    >
                </div>
                @error('name')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="email"
                        placeholder="you@example.com"
                    >
                </div>
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Create a password"
                        oninput="checkPasswordStrength(this.value)"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="password-strength">
                    <div id="strength-bar" class="strength-bar"></div>
                </div>
                <div id="strength-text" class="strength-text"></div>
                @error('password')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Confirm your password"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                <i class="fas fa-user-plus"></i>
                CREATE ACCOUNT
            </button>
        </form>

        <!-- Login Link -->
        <div class="login-link">
            <p>Already have an account?</p>
            <a href="{{ route('login') }}">
                Sign in instead
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const passwordInput = document.getElementById(fieldId);
    const toggleButton = passwordInput.nextElementSibling.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.className = 'fas fa-eye-slash';
    } else {
        passwordInput.type = 'password';
        toggleButton.className = 'fas fa-eye';
    }
}

// Check password strength
function checkPasswordStrength(password) {
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');
    
    let score = 0;
    
    // Length check
    if (password.length >= 8) score++;
    if (password.length >= 12) score++;
    
    // Complexity checks
    if (/[A-Z]/.test(password)) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;
    
    // Update strength bar and text
    strengthBar.className = 'strength-bar';
    strengthBar.classList.add(getStrengthClass(score));
    strengthText.textContent = getStrengthText(score);
}

function getStrengthClass(score) {
    if (score <= 2) return 'strength-weak';
    if (score <= 3) return 'strength-medium';
    if (score <= 5) return 'strength-strong';
    return 'strength-very-strong';
}

function getStrengthText(score) {
    if (score <= 2) return 'Weak password';
    if (score <= 3) return 'Medium strength';
    if (score <= 5) return 'Strong password';
    return 'Very strong password';
}

// Password match check
const password = document.getElementById('password');
const confirmPassword = document.getElementById('password_confirmation');

function checkPasswordMatch() {
    if (password.value && confirmPassword.value) {
        if (password.value !== confirmPassword.value) {
            confirmPassword.style.borderColor = '#ef4444';
        } else {
            confirmPassword.style.borderColor = '#8a9a3a';
        }
    }
}

password.addEventListener('input', checkPasswordMatch);
confirmPassword.addEventListener('input', checkPasswordMatch);

// Add focus effect to inputs
document.querySelectorAll('input').forEach(input => {
    input.addEventListener('focus', function() {
        this.style.borderColor = '#708238';
        this.style.boxShadow = '0 0 0 3px rgba(5, 150, 105, 0.1)';
    });
    
    input.addEventListener('blur', function() {
        this.style.boxShadow = 'none';
        if (!this.value) {
            this.style.borderColor = '#e5e7eb';
        }
    });
});
</script>

</body>
</html>
