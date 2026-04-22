<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NPIWC PHASE-II - MIS Dashboard - National Project of Improvement of Watercourses</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/media/app/favicon-16x16.png') }}" rel="apple-touch-icon" sizes="180x180" />
    <link href="{{ asset('assets/media/app/favicon-32x32.png') }}" rel="icon" sizes="32x32" type="image/png" />
    <link href="{{ asset('assets/media/app/favicon-16x16.png') }}" rel="icon" sizes="16x16" type="image/png" />
    <link href="{{ asset('assets/media/app/favicon-16x16.png') }}" rel="shortcut icon" />
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&display=swap" rel="stylesheet">


    <style>
/* BASE STYLING - DESKTOP */
* {
    box-sizing: border-box;
    font-family: Oswald !important;
}

body {
    font-family: 'Open Sans', sans-serif;
    background: url('{{ asset('assets/media/images/SPHF-Background.webp') }}') no-repeat center center fixed;
    background-size: cover;
    background-position: center center;
    min-height: 100vh;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    margin: 0;
    overflow-x: hidden;
}

body::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    /* background: rgba(0, 0, 0, 0.45); */
    z-index: 1;
}

.login-card {
    position: relative;
    z-index: 2;
    /* background: rgba(39, 173, 82, 0.7); */
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    width: 100%;
    max-width: 850px;
    color: #fff;
    margin: 0 auto;
}

/* TOP LOGO */
.top-header {
    background: #fff;
    border-radius: 4px;
    display: flex;
    justify-content: space-between;
    /* align-items: center; */
    padding: 1rem;
    /* flex-wrap: wrap; */
}

.top-header img {
    max-width: 100%;
    height: auto;
    max-height: 80px;
}

/* PROJECT TITLE */
.project-title {
    text-align: center;
    color: #27AD52;
    font-size: 2.4em !important;
    font-weight: 700;
    padding: 10px;
    line-height: 1.3;
    /* word-wrap: break-word;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis; */
}

/* FORM CONTROLS */
.form-control {
    background: transparent !important;
    border: none;
    border-bottom: 2px solid #fff;
    color: #fff;
    border-radius: 0;
    font-size: 1rem;
    padding: 12px 5px;
    width: 100%;
    position: relative;
}
.form-container{
    background: rgba(39, 173, 82, 0.7);
    padding:1em;
    border-radius: 4px
}

.header-container{
    background: rgba(255, 255, 255, 0.7);
    border-radius: 4px
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.8);
}

.form-control:focus {
    color: #fff !important;
    box-shadow: none;
    border-color: #fff;
    background: transparent !important;
    outline: none;
}

/* REMEMBER ME + FORGOT PASSWORD */
.remember-forgot {
    display: flex !important;
    flex-direction: row !important;
    justify-content: space-between !important;
    align-items: center;
    flex-wrap: nowrap;
    gap: 10px;
}

.remember-forgot a {
    white-space: nowrap;
    font-size: 0.875rem;
    color: #FFD700 !important;
}

/* LOGIN BUTTON */
.btn-login {
    background: #FFD700;
    border: none;
    color: #fff;
    font-weight: 700;
    padding: 10px 0;
    border-radius: 4px;
    width: 100%;
    font-size: 1rem !important;
    margin-top: 0.5rem;
    transition: all 0.2s ease;
    cursor: pointer;
    min-height: 50px;
    font-family: 'Montserrat' !important;
}

.btn-login:hover {
    background: #ffcd00;
}

/* PASSWORD EYE ICON */
#togglePassword {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    z-index: 10;
}

#togglePassword svg {
    width: 20px;
    height: 20px;
    stroke: #FFD700;
}

/* ERROR MESSAGE */
.error-message {
    color: #ff4d4d;
    font-size: 0.9rem;
    margin-top: 5px;
    word-wrap: break-word;
}

/* POWERED BY */
.powered-by {
    margin-top: 10px;
    text-align: center;
    font-size: 0.8125em;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
    font-family: 'Open Sans' !important;
}

.powered-by strong {
    color: #ffcc00;
    font-family: "Open Sans" !important;
}

.powered-by:hover strong {
    color: #FFD700;
}

/* AUTOFILL FIXES */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-background-clip: text;
    -webkit-text-fill-color: #ffffff;
    transition: background-color 5000s ease-in-out 0s;
    box-shadow: inset 0 0 20px 20px transparent;
    background-color: transparent !important;
}

input[type="password"]:-webkit-autofill,
input[type="password"]:-webkit-autofill:hover,
input[type="password"]:-webkit-autofill:focus {
    -webkit-text-fill-color: #fff !important;
    -webkit-box-shadow: 0 0 0px 1000px transparent inset !important;
    background-color: transparent !important;
    caret-color: #fff !important;
}

/* RESPONSIVE STYLING */
@media(max-width: 768px) {
    .login-card {
        padding: 1rem;
    }

    .project-title {
        white-space: normal;
        text-overflow: clip;
        word-wrap: break-word;
        font-size: 1.3rem;
    }

    .btn-login {
        font-size: 0.95rem;
        padding: 12px 0;
    }

    .form-control {
        font-size: 0.95rem;
        padding: 10px 5px;
    }

    /* Keep Remember Me + Forgot Password on same line */
/* REMEMBER ME + FORGOT PASSWORD */
.remember-forgot {
    display: flex !important;
    flex-direction: row !important;
    justify-content: space-between !important;
    align-items: center;
    flex-wrap: nowrap;
    gap: 10px;
}

.remember-forgot .form-check-label,
.remember-forgot a {
    font-size: 0.875rem; /* make both same size */
    color: #FFD700 !important;
    white-space: nowrap;
}


    .top-header {
        flex-direction: column;
        justify-content: space-between;;
        padding: 0.8rem;
    }

    .top-header img {
        max-height: 70px;
        margin-bottom: 8px;
    }

    #togglePassword {
        right: 8px;
    }
}

@media(max-width: 480px) {
    .login-card {
        padding: 0.8rem;
        margin: 0 10px;
    }

    .project-title {
        font-size: 1.1rem;
        margin: 1rem 0;
    }

    .btn-login {
        min-height: 50px;
        font-size: 0.9rem;
    }

    .form-control {
        font-size: 0.9rem;
        padding: 8px 5px;
    }

    .powered-by {
        font-size: 0.75rem;
        margin-top: 10px;
    }

    #togglePassword {
        right: 6px;
    }
}

@media(max-width: 360px) {
    .project-title {
        font-size: 1rem;
    }

    .btn-login {
        min-height: 48px;
        font-size: 0.85rem;
    }

    .login-card {
        padding: 0.6rem;
    }
}

@media(max-width: 320px) {
    .project-title {
        font-size: 0.95rem;
    }

    .btn-login {
        min-height: 45px;
        font-size: 0.85rem;
    }

    body {
        padding: 10px;
    }
}


    </style>
</head>

<body>
    <div class="login-card">
        <div class="top-header py-1">
            <img src="{{ asset('assets/media/images/login-logo-1.png') }}" alt="NPIWC-logo">
            <img src="{{ asset('assets/media/images/login-logo-2.png') }}" alt="NPIWC-logo">
        </div>

        <div class="header-container">

             <h5 class="project-title mb-0">Sindh People's Housing For Flood Affectees (SPHF)</h5>

        @if ($errors->any())
        <div class="text-danger mb-3">{{ $errors->first() }}</div>
        @endif
        </div>

       

<div class="form-container">

     <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-1">
                <input type="text" name="email" class="form-control" placeholder="Enter username" value="{{ old('email') }}" required>
            </div>

            <div class="mb-2 position-relative">
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" style="padding-right: 40px;">

                <span id="togglePassword" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; z-index: 10;">
                    <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFD700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <!-- Eye outline -->
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <!-- Pupil -->
                        <circle cx="12" cy="12" r="3"></circle>
                        <!-- Slash line (hidden by default) -->
                        <line id="eyeSlash" x1="1" y1="1" x2="23" y2="23" stroke="#FFD700" stroke-width="2" stroke-linecap="round" style="display:none;"></line>
                    </svg>
                </span>
            </div>



            @if ($errors->has('password'))
            <span class="error-message">{{ $errors->first('password') }}</span>
            @endif

        <div class="remember-forgot mb-1 d-flex" style="justify-content: space-between;">
                        <div class="form-check ">
                            <input type="checkbox" class="form-check-input custom-checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember" style="font-family: Open Sans !important;color: #fff">Remember Me</label>
                        </div>
                        <a href="{{ route('password.request') }}" style="font-family: Open Sans !important;color: #FFD700 !important" class="text-success">Forgot Password?</a>
                    </div>

            <button type="submit" class="btn-login">LOGIN</button>
        </form>
        <div class="powered-by">
            Powered by
            <a href="https://algogtech.com/" target="_blank" style="text-decoration:none;">
                <strong>Algo Genius Technologies Pvt. Ltd</strong>
            </a>
        </div>
</div>
       
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const inputs = document.querySelectorAll('input[type="password"], input[type="text"]');
                inputs.forEach(input => {
                    input.style.backgroundColor = 'transparent';
                    input.style.backgroundImage = 'none';
                });
            }, 100);
        });

        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('animationstart', function(e) {
                if (e.animationName === 'autofill') {
                    this.style.backgroundColor = 'transparent';
                    this.style.backgroundImage = 'none';
                }
            });
        });
        if (window.innerWidth <= 768) {
            document.querySelectorAll('input, select, textarea').forEach(element => {
                element.addEventListener('focus', function() {
                    window.scrollTo(0, 0);
                    document.body.style.zoom = "1.0";
                });
            });
        }
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeSlash = document.getElementById('eyeSlash');

        togglePassword.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            if (type === 'password') {
                // Eye open
                eyeSlash.setAttribute('stroke', '#FFD700');
                eyeSlash.style.display = 'none';
                eyeIcon.querySelectorAll('path, circle').forEach(el => el.setAttribute('stroke', '#FFD700')); // dark blue
            } else {
                // Eye closed
                eyeSlash.setAttribute('stroke', '#FFD700');
                eyeSlash.style.display = 'block';
                eyeIcon.querySelectorAll('path, circle').forEach(el => el.setAttribute('stroke', '#FFD700')); // gold
            }
        });
    </script>
</body>

</html>