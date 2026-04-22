<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - NWMC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: url('{{ asset('assets/media/images/NPIWC-home-bg.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 1;
            background: rgba(0, 0, 0, 0.45);
        }

        .login-wrapper {
            width: 44%;
            max-width: 900px;
            z-index: 2;
        }

        .logo-strip, .top-header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0 0;
        }

        .logo-strip img, .top-header img {
            max-width: 57%;
            height: auto;
            max-height: 80px;
        }

        .form-wrapper {
            background: transparent;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .title-bar {
            background: rgba(5, 53, 5, 0.7);
            color: #fff;
            text-align: center;
            font-weight: 700;
            padding: 16px 12px;
            font-size: 1.625em;
        }

        .form-area {
            background: rgba(255, 255, 255, 0.75);
            padding: 18px;
        }

        .form-control {
            border: none;
            border-bottom: 1px solid #2c3e50;
            border-radius: 0;
            background: transparent;
            padding: 12px 6px;
            font-size: 16px;
            color: #000;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: rgba(5, 53, 5, 0.7);
            outline: none;
        }

        .btn-login {
            background: rgba(5, 53, 5, 0.7);
            color: #fff;
            border: none;
            padding: 10px;
            font-size: 16px;
            border-radius: 4px;
            width: 100%;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: rgba(5, 53, 5, 0.85);
        }

        .powered-by {
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
            color: #333;
        }

        .powered-by strong {
            color: rgba(5, 53, 5, 0.7);
        }

        /* REMEMBER ME / FORGOT PASSWORD STYLE */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: nowrap;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .remember-forgot .form-check-label,
        .remember-forgot a {
            font-size: 0.875rem;
            color: rgba(5, 53, 5, 0.7) !important;
            white-space: nowrap;
        }

        /* MOBILE RESPONSIVENESS */
        @media(max-width:768px) {
            .login-wrapper {
                width: 90%;
            }

            .form-wrapper {
                width: 100%;
                margin: 0 auto;
            }

            .form-area {
                padding: 20px;
            }

            .title-bar {
                font-size: 1.25em;
                padding: 14px 10px;
            }

            .form-control {
                font-size: 14px;
                padding: 12px 6px;
            }

            .btn-login {
                font-size: 14px;
                padding: 12px 0;
            }

            .remember-forgot {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                gap: 8px;
            }
        }

        @media(max-width:480px) {
            .form-control {
                font-size: 13px;
                padding: 10px 6px;
            }

            .btn-login {
                font-size: 13px;
                padding: 10px 0;
            }

            .remember-forgot {
                flex-direction: column;
                gap: 5px;
                align-items: flex-start;
            }

            .remember-forgot .form-check-label,
            .remember-forgot a {
                font-size: 0.85rem;
            }
        }

        @media(max-width:360px) {
            .login-wrapper {
                width: 95%;
            }

            .title-bar {
                font-size: 1.2em;
            }

            .btn-login {
                font-size: 12.5px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">

        <!-- LOGO -->
        <div class="logo-strip top-header">
            <img src="{{ asset('assets/media/images/logo.png') }}" alt="NWMC Logo">
        </div>

        <div class="form-wrapper">
            <div class="title-bar">Reset Password</div>

            <div class="form-area">

                @if ($errors->any())
                    <div class="text-danger mb-3 text-center">{{ $errors->first() }}</div>
                @endif

                @if (session('status'))
                    <div class="text-success mb-3 text-center">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="mb-3">
                        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" placeholder="Email" required autofocus>
                    </div>

                    <div class="mb-3 position-relative">
    <input id="password" type="password" name="password" class="form-control" placeholder="New Password" style="padding-right: 40px;" required>
    <span id="togglePassword" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; z-index: 10;">
        <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
            <line id="eyeSlash" x1="1" y1="1" x2="23" y2="23" stroke="#000" stroke-width="2" stroke-linecap="round" style="display:none;"></line>
        </svg>
    </span>
</div>

<div class="mb-3 position-relative">
    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" style="padding-right: 40px;" required>
    <span id="togglePasswordConfirm" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; z-index: 10;">
        <svg id="eyeIconConfirm" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
            <line id="eyeSlashConfirm" x1="1" y1="1" x2="23" y2="23" stroke="#000" stroke-width="2" stroke-linecap="round" style="display:none;"></line>
        </svg>
    </span>
</div>


                    <button type="submit" class="btn-login">Reset Password</button>
                </form>

                <div class="powered-by">
                    Powered by
                    <a href="https://algogtech.com/" target="_blank" style="text-decoration:none;">
                        <strong>Algo Genius Technologies Pvt. Ltd</strong>
                    </a>
                </div>

            </div>
        </div>
    </div>
</body>
<script>
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');
const eyeIcon = document.getElementById('eyeIcon');
const eyeSlash = document.getElementById('eyeSlash');

togglePassword.addEventListener('click', () => {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    eyeSlash.style.display = type === 'password' ? 'none' : 'block';
});

const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
const passwordConfirm = document.getElementById('password_confirmation');
const eyeIconConfirm = document.getElementById('eyeIconConfirm');
const eyeSlashConfirm = document.getElementById('eyeSlashConfirm');

togglePasswordConfirm.addEventListener('click', () => {
    const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordConfirm.setAttribute('type', type);
    eyeSlashConfirm.style.display = type === 'password' ? 'none' : 'block';
});
</script>

</html>
