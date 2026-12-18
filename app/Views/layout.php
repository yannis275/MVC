<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) . ' - ' : '' ?><?= $_ENV['APP_NAME'] ?? 'Mon App' ?></title>
    <style>
        /* Reset et base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 1.8rem;
            font-weight: 300;
        }

        .logout-link {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-link:hover {
            text-decoration: underline;
        }

        /* Navigation */
        .nav {
            background-color: #2c3e50;
            padding: 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .nav ul {
            list-style: none;
            display: flex;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav li a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            transition: background-color 0.3s;
        }

        .nav li a:hover {
            background-color: #34495e;
        }

        /* Container principal */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .content {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Messages de succès */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid transparent;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        /* Formulaires */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }

        /* Connexion */
        .auth-container {
            max-width: 450px;
            margin: 0 auto;
        }

        .auth-container h1 {
            margin-bottom: 25px;
        }

        /* Boutons */
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-right: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-danger {
            background: #dc3545;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #dee2e6;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }

        table tr:hover {
            background-color: #f8f9fa;
        }

        /* Footer */
        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }

        /* Page titles */
        h1,
        h2,
        h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        h2 {
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav ul {
                flex-direction: column;
            }

            .container {
                margin: 1rem auto;
                padding: 0 1rem;
            }

            .content {
                padding: 1rem;
            }

            .nav li a.active {
                background-color: #007bff;
                color: white;
                font-weight: bold;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <h1>🚀 Mon Application MVC PHP</h1>

        <?php if (isset($_SESSION['user'])): ?>
            <p>
                Connecté : <?= htmlspecialchars($_SESSION['user']['username']) ?>
                |
                <a href="/index.php?uri=auth/logout" class="logout-link">Déconnexion</a>
            </p>
        <?php endif; ?>
    </header>

    <nav class="nav">
        <ul>
            <li>
                <a href="/index.php?uri=/" class="<?= str_contains($_SERVER['REQUEST_URI'], 'uri=/') ? 'active' : '' ?>">Accueil</a>
            </li>
            <li>
                <a href="/index.php?uri=contacts" class="<?= str_contains($_SERVER['REQUEST_URI'], 'uri=contacts') ? 'active' : '' ?>">Contacts</a>
            </li>
            <li>
                <a href="/index.php?uri=contact/create" class="<?= str_contains($_SERVER['REQUEST_URI'], 'contact/create') ? 'active' : '' ?>">Nouveau Contact</a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <div class="content">
            <?= $content ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Mon App