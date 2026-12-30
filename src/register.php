<?php

require_once __DIR__ . '/config/database.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '') {
        $errors[] = 'name is important';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (strlen($password) < 8) {
        $errors[] = 'length of password not enough';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white rounded-xl shadow-md p-8 w-full max-w-md">

        <h1 class="text-3xl font-bold text-slate-900 text-center">
            SkillNest<span class="text-blue-600">.</span>
        </h1>

        <h2 class="text-xl font-semibold text-center mt-4">
            Create your account
        </h2>

        <form method="post" class="space-y-5 mt-8">

            <div>
                <label class="block font-medium mb-2">Full name</label>
                <input type="text" name="name"
                       placeholder="Your full name"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-medium mb-2">Email</label>
                <input type="email" name="email"
                       placeholder="Your email"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-medium mb-2">Password</label>
                <input type="password" name="password"
                       placeholder="Your password"
                       class="w-full border rounded-lg p-3">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Create account
            </button>

        </form>

        <p class="text-center text-gray-500 mt-6">
            Already have an account?
            <a href="login.php" class="text-blue-600">Login</a>
        </p>

        <a href="index.php"
           class="block text-center text-gray-500 mt-4">
            Back to courses
        </a>

    </div>

</body>
</html>