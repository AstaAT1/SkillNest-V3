<?php

require_once __DIR__ . '/config/database.php';
$category_id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
if ($category_id > 0) {
$req = $pdo->prepare("SELECT c.id , c.title , c.description ,c.trainer , c.price , cat.name FROM courses c INNER JOIN categories cat on c.category_id = cat.id WHERE c.status = 'published' AND c.category_id = :cat");
$req->execute(['cat' => $category_id]);
}
else{
    // affiche with select
$req = $pdo->query("SELECT c.id , c.title , c.description ,c.trainer , c.price , cat.name FROM courses c INNER JOIN categories cat on c.category_id = cat.id WHERE c.status = 'published'");
}


$courses = $req->fetchAll();

$req2 = $pdo->query("SELECT cat.id , cat.name FROM categories cat");
$categories = $req2->fetchAll();
// foreach ($courses as $course) {
//     echo $course['title'];
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-slate-900 text-white px-8 py-5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">

            <a href="index.php" class="text-2xl font-bold">
                SkillNest<span class="text-blue-400">.</span>
            </a>

            <span class="text-slate-300 text-sm">
                Online Learning Platform
            </span>

        </div>
    </nav>

    <!-- Hero section -->
    <section class="bg-slate-900 text-white px-6 py-16">
        <div class="max-w-7xl mx-auto">

            <span class="text-blue-400 text-sm font-semibold uppercase tracking-widest">
                Learn. Build. Grow.
            </span>

            <h1 class="text-4xl md:text-5xl font-bold mt-4">
                Explore our courses
            </h1>

            <p class="text-slate-400 mt-4 max-w-xl">
                Develop new skills, explore new technologies
                and prepare for your next opportunity.
            </p>

        </div>
    </section>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Category filter -->
        <div class="bg-white rounded-xl shadow-sm p-5 mb-8">

            <form method="get"
                  class="flex flex-col sm:flex-row gap-4 sm:items-center">

                <label class="font-semibold text-slate-700">
                    Category
                </label>

                <select name="category_id"
                        class="border border-gray-300 rounded-lg px-4 py-3 flex-1 outline-none focus:border-blue-500">

                    <option value="">All categories</option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= $category['id'] ?>">
                            <?= htmlspecialchars($category['name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg transition">
                    Filter
                </button>

            </form>

        </div>

        <!-- Course catalogue -->
        <h2 class="text-2xl font-bold text-slate-900 mb-6">
            Available courses
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php foreach ($courses as $course): ?>

                <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition">

                    <div class="h-2 bg-blue-600"></div>

                    <div class="p-6">

                        <span class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                            Course
                        </span>

                        <h3 class="text-xl font-bold text-slate-900 mt-3">
                            <a href="course.php?id=<?= $course['id'] ?>"
                               class="hover:text-blue-600 transition">

                                <?= htmlspecialchars($course['title']) ?>

                            </a>
                        </h3>

                        <p class="text-gray-500 text-sm mt-3">
                            Instructor: <?= htmlspecialchars($course['trainer']) ?>
                        </p>

                        <hr class="my-5">

                        <div class="flex justify-between items-center gap-3">

                            <span class="text-xl font-bold text-slate-900">
                                <?= htmlspecialchars($course['price']) ?> DH
                            </span>

                            <a href="course.php?id=<?= $course['id'] ?>"
                               class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                View course
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 text-center text-gray-500 py-8 mt-10">
        SkillNest &copy; 2026. All rights reserved.
    </footer>

</body>
</html>