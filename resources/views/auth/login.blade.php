
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Dental Elite</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #F5F3EE;
            font-family: {{ app()->getLocale() == 'ar' ? "'Cairo'" : "'Inter'" }}, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(23, 36, 58, .10);
        }

        .login-brand {
            background: linear-gradient(145deg, #14243D, #263B58);
            color: white;
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-brand::before,
        .login-brand::after {
            content: '';
            position: absolute;
            border: 1px solid rgba(214, 182, 117, .2);
            border-radius: 50%;
        }

        .login-brand::before {
            width: 350px;
            height: 350px;
            right: -140px;
            top: -120px;
        }

        .login-brand::after {
            width: 250px;
            height: 250px;
            left: -120px;
            bottom: -100px;
        }

        [dir="rtl"] .login-brand::before {
            right: auto;
            left: -140px;
        }

        [dir="rtl"] .login-brand::after {
            left: auto;
            right: -120px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            font-family: Georgia, serif;
            font-size: 35px;
            color: #D6B675;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .brand-subtitle {
            color: #D3DCE8;
            letter-spacing: 4px;
            font-size: 10px;
            margin-top: 8px;
        }

        .brand-heading {
            font-family: Georgia, serif;
            font-size: 37px;
            line-height: 1.3;
            margin-top: 90px;
        }

        .brand-description {
            color: #CFD7E2;
            line-height: 1.9;
            margin-top: 20px;
            max-width: 330px;
        }

        .brand-footer {
            color: #AEBBCD;
            font-size: 12px;
        }

        .login-form-section {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            color: #17243A;
            font-size: 30px;
            font-weight: 700;
        }

        .form-description {
            color: #929AA5;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .form-label {
            color: #263B58;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .form-control {
            border: 1px solid #E6E4DE;
            border-radius: 10px;
            padding: 13px 15px;
            min-height: 49px;
        }

        .form-control:focus {
            border-color: #C5A365;
            box-shadow: 0 0 0 3px rgba(197, 163, 101, .12);
        }

        .login-button {
            width: 100%;
            background: #C5A365;
            color: #17243A;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 700;
            margin-top: 25px;
            transition: .3s;
        }

        .login-button:hover {
            background: #D9BD85;
            transform: translateY(-2px);
        }

        .remember-label {
            color: #7C8591;
            font-size: 13px;
        }

        .language-link {
            color: #9D783E;
            text-decoration: none;
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-brand {
                padding: 35px;
                min-height: 260px;
            }

            .brand-heading {
                font-size: 27px;
                margin-top: 35px;
            }

            .brand-description,
            .brand-footer {
                display: none;
            }

            .login-form-section {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-brand">

        <div class="brand-content">
            <div class="brand-logo">DENTAL ELITE</div>
            <div class="brand-subtitle">PREMIUM DENTAL CARE</div>

            <h1 class="brand-heading">
                Excellence in Every Smile.
            </h1>

            <p class="brand-description">
                A professional dental clinic management system
                designed to bring excellence to every detail.
            </p>
        </div>

        <div class="brand-footer">
            © {{ date('Y') }} Dental Elite. All rights reserved.
        </div>

    </div>

    <div class="login-form-section">

        <div class="d-flex justify-content-end mb-4">
            @if(app()->getLocale() == 'ar')
                <a href="{{ route('language.switch', 'en') }}"
                   class="language-link">English</a>
            @else
                <a href="{{ route('language.switch', 'ar') }}"
                   class="language-link">العربية</a>
            @endif
        </div>

        <h2 class="form-title">
            {{ app()->getLocale() == 'ar' ? 'مرحباً بعودتك' : 'Welcome Back' }}
        </h2>

        <p class="form-description">
            {{ app()->getLocale() == 'ar'
                ? 'سجّل الدخول للوصول إلى نظام العيادة.'
                : 'Sign in to access your clinic dashboard.' }}
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label class="form-label">
                    {{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="example@email.com"
                       value="{{ old('email') }}"
                       required
                       autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    {{ app()->getLocale() == 'ar' ? 'كلمة المرور' : 'Password' }}
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="••••••••"
                       required>
            </div>

            <div class="form-check">
                <input type="checkbox"
                       name="remember"
                       value="1"
                       class="form-check-input"
                       id="remember">

                <label class="form-check-label remember-label"
                       for="remember">
                    {{ app()->getLocale() == 'ar' ? 'تذكرني' : 'Remember me' }}
                </label>
            </div>

            <button type="submit" class="login-button">
                {{ app()->getLocale() == 'ar' ? 'تسجيل الدخول' : 'Sign In' }}
            </button>

        </form>

    </div>

</div>

</body>
</html>
