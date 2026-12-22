
<?php
require_once "database.php";
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Meta Admin</title>
    <link rel="stylesheet" href="/public/build/assets/main.css">
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-600">META</h1>
            <p class="text-slate-500 mt-2">Administration Portal</p>
        </div>

        <div class="mb-7">
            <h2 class="text-2xl font-semibold text-slate-800">
                Welcome back
            </h2>
            <?php if (isset($_GET["error"])): ?>
    <p class="text-red-500 text-sm mb-4">
        Invalid email or password.
    </p>
<?php endif; ?>

            <p class="text-slate-500 text-sm mt-2">
                Sign in to access your administration account.
            </p>
        </div>

        <form action="login.php" method="POST" class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Email Address
                </label>

                <input
                    type="text"
                    name="email"
                    placeholder="admin@meta.com"
                 required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
            >
                Sign In
            </button>

        </form>

        <p class="text-center text-xs text-slate-400 mt-8">
            © 2026 Meta Administration Portal
        </p>

    </div>

</body>
</html>
