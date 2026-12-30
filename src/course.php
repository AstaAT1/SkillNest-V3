<?php
require_once __DIR__ . '/config/database.php';
$course_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$req = $pdo->prepare("SELECT c.id , c.title , c.description ,c.trainer , c.price , cat.name FROM courses c INNER JOIN categories cat ON c.category_id = cat.id WHERE c.status = 'published' AND c.id = :id");
$req->execute(['id' => $course_id]);
$course = $req->fetch();
if (!$course) {
    exit('Course not found');
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Course Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <nav class="bg-slate-900 text-white px-8 py-5">
        <a href="index.php" class="text-2xl font-bold">
            SkillNest
        </a>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-10">

        <a href="index.php" class="text-blue-600 hover:underline">
            &larr; Back to courses
        </a>

        <div class="bg-white rounded-xl shadow-sm p-8 mt-6">

            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                <?= htmlspecialchars($course['name']) ?>
            </span>

            <h1 class="text-3xl font-bold text-slate-900 mt-5">
                <?= htmlspecialchars($course['title']) ?>
            </h1>

            <p class="text-gray-500 mt-3">
                Instructor: <?= htmlspecialchars($course['trainer']) ?>
            </p>

            <hr class="my-6">

            <h2 class="text-xl font-semibold mb-3">
                About this course
            </h2>

            <p class="text-gray-600 leading-relaxed">
                <?= htmlspecialchars($course['description'] ?? '') ?>
            </p>

            <div class="mt-8 text-2xl font-bold text-blue-600">
                <?= htmlspecialchars($course['price']) ?> DH
            </div>

        </div>

    </main>

</body>
</html>