
<?php

session_start();
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");


if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

require_once "database.php";

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
$search = $_GET["search"] ?? "";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>META Dashboard</title>
    <link rel="stylesheet" href="/public/build/assets/main.css">
</head>

<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-blue-600">META</h1>
                <p class="text-slate-500">Administration Dashboard</p>
            </div>

            <a href="logout.php" class="bg-red-500 text-white bg-blue-600 px-5 py-2 rounded-lg">
                Logout
            </a>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm mb-8">
            <h2 class="text-xl font-semibold">
                Welcome, <?= $_SESSION["user"]["name"] ?>
            </h2>
            <p class="text-slate-500 mt-1">
                Employees Management
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            

            <h2 class="text-xl font-semibold mb-6">Employees</h2>
            <form method="GET" action="dashboard.php" class="mb-6 flex gap-3">
    <input
        type="text"
        name="search"
        placeholder="Search employees..."
        class="border border-slate-300 rounded-lg px-4 py-2 flex-1 outline-none"
    >

    <button
        type="submit"
        class="bg-blue-600 text-white px-5 py-2 rounded-lg"
    >
        Search
    </button>
</form>
<?php if ($search): ?>
    <p class="mt-4 text-slate-600">Search result: <?= $search ?></p>
    <br>
    <br>
<?php endif; ?>







 <!-- <?php if ($search !== ""): ?>
    <p class="mt-4 text-slate-600">
        Search result:
        <?= htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </p>
    <br>
 <?php endif; ?>  -->



            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-slate-500">
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Position</th>
                            <th class="p-3">Department</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="border-b">
                                <td class="p-3"><?= $user["name"] ?></td>
                                <td class="p-3"><?= $user["email"] ?></td>
                                <td class="p-3"><?= $user["position"] ?></td>
                                <td class="p-3"><?= $user["department"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</body>
</html>
