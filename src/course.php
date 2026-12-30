<?php
require_once __DIR__ . '/config/database.php';
$course_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$req = $pdo->prepare("SELECT c.id , c.title , c.description ,c.trainer , c.price , cat.name FROM courses c INNER JOIN categories cat ON c.category_id = cat.id WHERE c.status = 'published' AND c.id = :id");
$req->execute(['id' => $course_id]);
$course = $req->fetch();
if (!$course) {
    exit('Course not found');
}

$req2 = $pdo->prepare("SELECT l.id , l.course_id , l.title , l.position , l.duration_minutes  from lessons l WHERE l.course_id = :id  ORDER BY l.position ASC");
$req2->execute(['id' => $course_id]);
$lessons = $req2->fetchAll();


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

        <!-- Course lessons -->
<section class="bg-white rounded-xl shadow-sm p-8 mt-6">

    <h2 class="text-2xl font-bold text-slate-900 mb-6">
        Course Content
    </h2>

    <div class="space-y-3">

        <?php foreach ($lessons as $lesson): ?>

            <div class="flex items-center justify-between border border-gray-200 rounded-lg p-4">

                <div class="flex items-center gap-4">

                    <span class="bg-blue-100 text-blue-600 font-bold rounded-lg px-4 py-2">
                        <?= htmlspecialchars($lesson['position']) ?>
                    </span>

                    <h3 class="font-semibold text-slate-800">
                        <?= htmlspecialchars($lesson['title']) ?>
                    </h3>

                </div>

                <span class="text-gray-500 text-sm">
                    <?= htmlspecialchars($lesson['duration_minutes']) ?> min
                </span>

            </div>

        <?php endforeach; ?>

    </div>

</section>

    </main>

</body>
</html>