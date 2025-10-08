<?php
include('includes/auth.php');
date_default_timezone_set('Asia/Kolkata');

$currentDate = date('l, d F Y h:i A');

$stepsTaken = isset($_SESSION['steps_taken']) ? $_SESSION['steps_taken'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['steps'])) {
        $stepsInput = intval($_POST['steps']);
        if ($stepsInput >= 0) {
            $_SESSION['steps_taken'] = $stepsInput;
            $stepsTaken = $stepsInput;
        }
    }
    if (isset($_POST['age'])) {
        $age = intval($_POST['age']);
    }
}

$ageTips = "";
$ageDiet = "";
$ageReference = "";

if (isset($age)) {
    if ($age >= 16 && $age <= 20) {
        $ageTips = "Focus on building healthy habits and increasing physical activity. Include bodyweight exercises and stay active in sports.";
        $ageDiet = "Ensure high protein, whole grains, fruits, and enough calcium for bone development.";
        $ageReference = "<a href='https://www.cdc.gov/nutrition/index.html' class='text-blue-600 underline' target='_blank'>CDC Nutrition</a>";
    } elseif ($age > 20 && $age <= 25) {
        $ageTips = "This is your physical peak. Combine strength training with cardio and flexibility.";
        $ageDiet = "Balance macros, avoid excessive processed food, and hydrate well.";
        $ageReference = "<a href='https://www.healthline.com/nutrition/healthy-eating-tips' class='text-blue-600 underline' target='_blank'>Healthline Tips</a>";
    } elseif ($age > 25 && $age <= 30) {
        $ageTips = "Start focusing on long-term fitness consistency. Add stretching and mobility work.";
        $ageDiet = "Watch your metabolism. Focus on portion control and whole foods.";
        $ageReference = "<a href='https://www.nhs.uk/live-well/eat-well/' class='text-blue-600 underline' target='_blank'>NHS Eat Well</a>";
    } elseif ($age > 30 && $age <= 35) {
        $ageTips = "Include functional training and recovery routines. Joint care is important.";
        $ageDiet = "Include omega-3, vitamin D, and lean proteins. Minimize sugar and salt.";
        $ageReference = "<a href='https://www.webmd.com/diet/obesity/ss/slideshow-diet-myths' class='text-blue-600 underline' target='_blank'>WebMD Diet</a>";
    } elseif ($age > 35 && $age <= 40) {
        $ageTips = "Prioritize injury prevention, strength maintenance, and flexibility.";
        $ageDiet = "Focus on anti-inflammatory foods like leafy greens, berries, and healthy fats.";
        $ageReference = "<a href='https://www.medicalnewstoday.com/articles/anti-inflammatory-diet' class='text-blue-600 underline' target='_blank'>Anti-Inflammatory Diet</a>";
    }
}

$tips = [
  "Stay hydrated before, during, and after workouts.",
  "Consistency beats intensity — stick to your routine.",
  "Proper sleep is crucial for muscle recovery.",
  "Warm up before and cool down after every session.",
  "Track your meals to maintain calorie balance."
];
$quotes = [
  "Push yourself because no one else is going to do it for you.",
  "Your body can stand almost anything. It’s your mind you have to convince.",
  "The pain you feel today will be the strength you feel tomorrow.",
  "Success starts with self-discipline.",
  "Don’t count the days. Make the days count."
];
$facts = [
  "Muscle is denser than fat — you may lose inches before pounds.",
  "Exercising releases endorphins, which boost mood naturally.",
  "Walking 30 minutes a day can drastically improve cardiovascular health.",
  "Strength training boosts your metabolism for up to 48 hours after workout.",
  "Drinking water increases your calorie burn at rest."
];

$tip = $tips[array_rand($tips)];
$quote = $quotes[array_rand($quotes)];
$fact = $facts[array_rand($facts)];
?>

<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Fitness Tracker Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    main {
      padding-bottom: 6rem; /* space for bottom form */
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-900 h-screen flex flex-col">

<!-- Header -->
<header class="fixed top-0 left-0 right-0 bg-white shadow-md z-30 flex items-center justify-between px-6 h-16">
  <h1 class="text-xl font-semibold tracking-wide">Fitness Tracker</h1>
  <button class="md:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Toggle Menu">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
  </button>
</header>

<!-- Layout -->
<div class="flex flex-1 pt-16 h-[calc(100vh-4rem)] overflow-hidden flex-col md:flex-row">

  <!-- Sidebar -->
  <nav :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed md:static z-30 inset-y-0 left-0 w-72 bg-white border-r transform md:translate-x-0 transition-transform duration-200 ease-in-out overflow-y-auto">
    <div class="p-6 space-y-6 flex flex-col h-full">
      <div>
        <div class="text-lg font-semibold mb-4">Menu</div>
        <ul class="space-y-4">
          <li><a href="add_workout.php" class="block hover:text-indigo-600">Log Workout</a></li>
          <li><a href="add_diet.php" class="block hover:text-green-600">Log Diet</a></li>
          <li><a href="stats.php" class="block hover:text-blue-600">View Stats</a></li>
          <li><a href="goals.php" class="block hover:text-purple-600">Set Goals</a></li>
          <li><a href="logout.php" class="block text-red-500 font-semibold">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content + Right Section Wrapper -->
  <div class="flex flex-col flex-1 overflow-hidden">

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto px-6 py-8 max-w-7xl mx-auto">

      <!-- Welcome Section -->
      <section class="mb-8 bg-gradient-to-r from-indigo-600 via-purple-700 to-pink-600 text-white rounded-xl p-8 shadow-lg text-center">
        <h2 class="text-4xl font-extrabold mb-2">Welcome Back 👋</h2>
        <p class="text-lg opacity-90">Today is <?= $currentDate; ?></p>
      </section>

      <!-- Stats Cards -->
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-10">
        <div class="bg-white shadow rounded-xl p-6">
          <h3 class="text-xl font-semibold mb-2">Total Workouts</h3>
          <p class="text-4xl font-bold text-indigo-600">12</p>
          <p class="text-sm text-gray-500 mt-1">This week</p>
        </div>
        <div class="bg-white shadow rounded-xl p-6">
          <h3 class="text-xl font-semibold mb-2">Calories Consumed</h3>
          <p class="text-4xl font-bold text-green-600">1875 kcal</p>
          <p class="text-sm text-gray-500 mt-1">Today</p>
        </div>
        <div class="bg-white shadow rounded-xl p-6">
          <h3 class="text-xl font-semibold mb-2">Steps Taken</h3>
          <p class="text-4xl font-bold text-pink-600"><?= htmlspecialchars($stepsTaken) ?></p>
          <p class="text-sm text-gray-500 mt-1">Today</p>
        </div>
      </section>

      <!-- Weekly Fitness Progress Section -->
      <section class="w-full max-w-4xl mx-auto bg-white rounded-xl shadow-md p-6 mb-10">
        <h3 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Weekly Fitness Progress</h3>

        <div class="space-y-5">

          <div>
            <div class="flex justify-between mb-1">
              <span class="text-gray-700 font-medium">Workouts Completed</span>
              <span class="text-gray-900 font-semibold">8 / 12</span>
            </div>
            <div class="bg-gray-200 rounded-full h-4">
              <div class="bg-indigo-600 h-4 rounded-full transition-all" style="width: 66.6%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between mb-1">
              <span class="text-gray-700 font-medium">Calories Burned</span>
              <span class="text-gray-900 font-semibold">1350 / 2000 kcal</span>
            </div>
            <div class="bg-gray-200 rounded-full h-4">
              <div class="bg-green-600 h-4 rounded-full transition-all" style="width: 67.5%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between mb-1">
              <span class="text-gray-700 font-medium">Steps Taken</span>
              <span class="text-gray-900 font-semibold"><?= htmlspecialchars($stepsTaken) ?> / 12000</span>
            </div>
            <div class="bg-gray-200 rounded-full h-4">
              <?php $percent = min(100, ($stepsTaken / 12000) * 100); ?>
              <div class="bg-pink-600 h-4 rounded-full transition-all" style="width: <?= $percent ?>%"></div>
            </div>
          </div>

        </div>
      </section>

      <!-- Age-Specific Fitness Guide -->
      <?php if (!empty($ageTips)): ?>
      <section class="w-full max-w-4xl mx-auto bg-white rounded-xl shadow-md p-6 mb-8">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">🧠 Age-Specific Fitness Guide</h3>
        <p class="mb-2"><strong class="text-indigo-700">Tip:</strong> <?= htmlspecialchars($ageTips) ?></p>
        <p class="mb-2"><strong class="text-green-700">Diet:</strong> <?= htmlspecialchars($ageDiet) ?></p>
        <p><strong class="text-blue-700">Reference:</strong> <?= $ageReference ?></p>
      </section>
      <?php endif; ?>

    </main>

  </div>

  <!-- Right Section -->
  <aside class="hidden xl:block w-80 bg-white border-l p-6 overflow-y-auto">
    <div class="space-y-6">

      <div class="bg-indigo-50 p-4 rounded-lg shadow">
        <h4 class="text-lg font-bold text-indigo-600 mb-2">💡 Fitness Tip</h4>
        <p class="text-gray-700"><?= htmlspecialchars($tip) ?></p>
      </div>

      <div class="bg-green-50 p-4 rounded-lg shadow">
        <h4 class="text-lg font-bold text-green-600 mb-2">🔥 Motivation</h4>
        <p class="italic text-gray-700">"<?= htmlspecialchars($quote) ?>"</p>
      </div>

      <div class="bg-yellow-50 p-4 rounded-lg shadow">
        <h4 class="text-lg font-bold text-yellow-600 mb-2">📘 Did You Know?</h4>
        <p class="text-gray-700"><?= htmlspecialchars($fact) ?></p>
      </div>

    </div>
  </aside>

</div>

<!-- Sticky Bottom Log Steps & Age Form -->
<div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg p-4 z-40">
  <form method="POST" action="" class="max-w-5xl mx-auto flex flex-wrap items-center gap-4">
    <label for="steps" class="font-semibold text-indigo-700 whitespace-nowrap">
      🚶 Steps:
    </label>
    <input type="number" id="steps" name="steps" min="0" value="<?= htmlspecialchars($stepsTaken) ?>" required
      class="w-32 px-4 py-2 border border-indigo-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" />

    <label for="age" class="font-semibold text-purple-700 whitespace-nowrap">
      🎯 Age:
    </label>
    <input type="number" id="age" name="age" min="16" max="40"
      value="<?= isset($age) ? htmlspecialchars($age) : '' ?>"
      class="w-32 px-4 py-2 border border-purple-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" />

    <button type="submit"
      class="bg-indigo-600 text-white font-semibold px-6 py-2 rounded-md hover:bg-indigo-700 transition">
      Save
    </button>
  </form>
</div>

</body>

</html>
