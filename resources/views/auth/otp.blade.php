<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP | QMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-hover: #2563eb;
            --primary-gradient: linear-gradient(45deg, #3b82f6, #818cf8);
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --text-on-dark-bg: #e5e7eb;
            --text-muted-on-dark-bg: #9ca3af;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #1a1a1a;
            background-image: linear-gradient(rgba(17, 24, 39, 0.9), rgba(17, 24, 39, 0.9)), url('{{ asset('images/KH image.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #fff;
        }

        .page-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
        }

        .otp-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border-radius: 20px;
            padding: 2.25rem;
            max-width: 380px;
            width: 100%;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.5);
            text-align: center;
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .otp-header {
            margin-bottom: 1.75rem;
        }

        .logo-icon {
            display: inline-block;
            font-size: 2rem;
            margin-bottom: 1rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
        }
        
        .otp-header h2 {
            font-weight: 700;
            font-size: 1.75rem;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .otp-header p {
            color: var(--text-dark);
            font-size: 0.95rem;
            font-weight: 500;
            opacity: 0.8;
        }
        
        .form-group {
            margin-bottom: 1.1rem;
            text-align: left;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            background: #fff;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }
        
        .form-group input::placeholder {
            color: var(--text-light);
        }

        .form-group input:focus {
            outline: none;
            background: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .form-group input:focus ~ i {
            color: var(--primary-color);
        }

        .form-actions {
            margin-top: 1.5rem;
        }

        .form-actions button {
            width: 100%;
            background-image: var(--primary-gradient);
            border: none;
            color: #fff;
            padding: 0.85rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.25);
        }

        .form-actions button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }

        .form-actions button:active {
            transform: translateY(0);
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.25);
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #991b1b;
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
            text-align: left;
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }

        .back-to-login {
            margin-top: 1.5rem;
            text-align: center;
        }

        .back-to-login a {
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            opacity: 0.8;
            transition: all 0.2s ease;
        }

        .back-to-login a:hover {
            color: var(--primary-color);
            text-decoration: underline;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <main class="otp-container">
            <div class="otp-header">
                <div class="logo-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2>Enter OTP</h2>
                <p>Please enter the OTP sent to your email</p>
            </div>

            @if ($errors->any())
                <div class="error-message">
                    <ul style="padding-left: 1.25rem; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('otp.verify') }}">
                @csrf

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-key"></i>
                        <input type="text" id="otp" name="otp" placeholder="Enter OTP" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit">Verify OTP</button>
                </div>

                <div class="back-to-login">
                    <a href="{{ route('login') }}">Back to Login</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
