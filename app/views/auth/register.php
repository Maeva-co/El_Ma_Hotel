
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EL MA Hotel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .register-box {
            background: white;
            width: 350px;
            max-width: calc(100% - 60px);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            text-align: center;
            color: #243447;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 11px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            background: #243447;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #344d66;
        }

        .error {
            background: #ffe5e5;
            color: #a40000;
            padding: 10px;
            border-radius: 5px;
        }

        a {
            color: #243447;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h1>EL MA Hotel</h1>
        <h2>Inscription</h2>

        <?php if (!empty($error)): ?>
            <p class="error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="/register" method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input
                type="text"
                id="username"
                name="username"
                required
            >

            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                required
            >

            <label for="password">Mot de passe</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="6"
                required
            >

            <label for="confirm_password">Confirmer le mot de passe</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="6"
                required
            >

            <button type="submit">Créer mon compte</button>
        </form>

        <p>Déjà un compte ? <a href="/login">Se connecter</a></p>
    </div>
</body>
</html>
