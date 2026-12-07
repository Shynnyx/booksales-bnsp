<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookSales</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Georgia, 'Times New Roman', serif;
            background: #f5f1e9;
            color: #263650;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #fffefa;
            border: 1px solid #e8e1d5;
            box-shadow: 0 18px 50px rgba(38, 54, 80, 0.08);
        }

        .intro-panel {
            background: #263650;
            color: #fffefa;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand {
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .brand span {
            color: #d2aa69;
        }

        .intro-content {
            position: relative;
            z-index: 1;
            max-width: 390px;
        }

        .eyebrow {
            color: #d2aa69;
            font-family: Arial, sans-serif;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .intro-content h1 {
            font-size: clamp(38px, 5vw, 55px);
            line-height: 1.12;
            font-weight: normal;
            margin-bottom: 22px;
        }

        .intro-content p {
            color: #d5dbe3;
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.9;
        }

        .book-decoration {
            position: absolute;
            right: 25px;
            bottom: 95px;
            font-size: 120px;
            opacity: 0.08;
            transform: rotate(-12deg);
        }

        .intro-footer {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #b8c0cc;
            letter-spacing: 1px;
        }

        .form-panel {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 34px;
        }

        .form-heading .eyebrow {
            color: #b68b4e;
            margin-bottom: 13px;
        }

        .form-heading h2 {
            font-size: 34px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .form-heading p {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #777d86;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
            color: #35435a;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            background: #fffefa;
            border: 1px solid #dedbd3;
            outline: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #263650;
            transition: border 0.2s;
        }

        input:focus {
            border-color: #b68b4e;
        }

        input::placeholder {
            color: #a6a6a6;
        }

        button {
            width: 100%;
            padding: 15px;
            margin-top: 7px;
            border: none;
            background: #263650;
            color: white;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover {
            background: #b68b4e;
        }

        .error {
            padding: 12px 14px;
            margin-bottom: 20px;
            background: #fff0ed;
            border-left: 3px solid #c45c4c;
            color: #a43d32;
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }

        .success {
            padding: 12px 14px;
            margin-bottom: 20px;
            background: #edf5ed;
            border-left: 3px solid #56845c;
            color: #386340;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .form-note {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e9e5dd;
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #999;
            line-height: 1.7;
            text-align: center;
        }

        @media (max-width: 700px) {
            body {
                padding: 18px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .intro-panel {
                min-height: 260px;
                padding: 30px;
            }

            .intro-content h1 {
                font-size: 37px;
            }

            .intro-footer {
                margin-top: 30px;
            }

            .form-panel {
                padding: 38px 30px;
            }

            .book-decoration {
                font-size: 80px;
                bottom: 20px;
            }
        }
    </style>
</head>

<body>

    <main class="login-wrapper">

        <section class="intro-panel">
            <div class="brand">
                BOOK<span>SALES.</span>
            </div>

            <div class="intro-content">
                <div class="eyebrow">A place for every story</div>

                <h1>Stories worth spending time with.</h1>

                <p>
                    Temukan berbagai pilihan buku dan jelajahi
                    koleksi bacaan melalui BookSales.
                </p>
            </div>

            <div class="book-decoration">▤</div>

            <div class="intro-footer">
                BOOKS • STORIES • KNOWLEDGE
            </div>
        </section>

        <section class="form-panel">

            <div class="form-heading">
                <div class="eyebrow">Welcome back</div>
                <h2>Sign in.</h2>
                <p>
                    Silakan masuk menggunakan akun
                    BookSales Anda untuk melanjutkan.
                </p>
            </div>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">EMAIL ADDRESS</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password">PASSWORD</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit">SIGN IN</button>
            </form>

            <div class="form-note">
                BookSales — Your reading journey starts here.
            </div>

        </section>

    </main>

</body>
</html>
