<?php
include('includes/auth.php');
include('includes/db.php');

$errors = [];
$success = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $workout_type = $_POST['workout_type'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $calories_burned = $_POST['calories_burned'] ?? '';
    $workout_date = $_POST['workout_date'] ?? '';

    if (empty($workout_type) || empty($duration) || empty($calories_burned) || empty($workout_date)) {
        $errors[] = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO workouts (user_id, workout_type, duration, calories_burned, workout_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isids", $user_id, $workout_type, $duration, $calories_burned, $workout_date);
        if ($stmt->execute()) {
            $success = "Workout logged successfully!";
        } else {
            $errors[] = "Database error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Workout - Fitness Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<header class="bg-white shadow p-6 mb-8">
    <h1 class="text-3xl font-bold text-center text-gray-800">Log Your Workout</h1>
    <p class="text-center text-gray-500 mt-2">Stay consistent and track your progress!</p>
</header>

<main class="container mx-auto px-4 max-w-md">
    <!-- Form Section -->
    <section class="bg-white p-8 rounded-xl shadow-md">
        <h2 class="text-xl font-semibold mb-6 text-gray-700">Add New Workout</h2>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error) echo "<li>" . htmlspecialchars($error) . "</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 animate-fadeIn">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5" oninput="updateCalories()">
            <div>
                <label for="workout_type" class="block mb-1 font-medium text-gray-700">Workout Type</label>
                <select
                    id="workout_type"
                    name="workout_type"
                    required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="" disabled <?= !isset($_POST['workout_type']) ? 'selected' : '' ?>>Select workout type</option>
                    <option value="Running" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Running') ? 'selected' : '' ?>>Running</option>
                    <option value="Cycling" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Cycling') ? 'selected' : '' ?>>Cycling</option>
                    <option value="Gym Workout" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Gym Workout') ? 'selected' : '' ?>>Gym Workout</option>
                    <option value="Swimming" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Swimming') ? 'selected' : '' ?>>Swimming</option>
                    <option value="Yoga" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Yoga') ? 'selected' : '' ?>>Yoga</option>
                    <option value="Walking" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Walking') ? 'selected' : '' ?>>Walking</option>
                    <option value="HIIT" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'HIIT') ? 'selected' : '' ?>>HIIT</option>
                    <option value="Dancing" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Dancing') ? 'selected' : '' ?>>Dancing</option>
                    <option value="Custom" <?= (isset($_POST['workout_type']) && $_POST['workout_type'] === 'Custom') ? 'selected' : '' ?>>Custom</option>
                </select>
            </div>

            <div>
                <label for="duration" class="block mb-1 font-medium text-gray-700">Duration (minutes)</label>
                <input
                    type="number"
                    id="duration"
                    name="duration"
                    min="1"
                    step="1"
                    required
                    value="<?= isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : '' ?>"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
            </div>

            <div>
                <label for="workout_date" class="block mb-1 font-medium text-gray-700">Workout Date</label>
                <input
                    type="date"
                    id="workout_date"
                    name="workout_date"
                    required
                    value="<?= isset($_POST['workout_date']) ? htmlspecialchars($_POST['workout_date']) : date('Y-m-d') ?>"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">Estimated Calories Burned</label>
                <input
                    type="number"
                    id="calories_burned"
                    name="calories_burned"
                    readonly
                    value="<?= isset($_POST['calories_burned']) ? htmlspecialchars($_POST['calories_burned']) : '' ?>"
                    class="w-full border border-gray-300 bg-gray-100 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                <p class="text-sm text-gray-500 mt-1">* Automatically calculated based on workout type and duration.</p>
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-md hover:bg-indigo-700 transition"
            >
                Add Workout
            </button>
        </form>
    </section>
</main>

<footer class="mt-auto p-6 text-center text-gray-600">
    <a href="dashboard.php" class="text-indigo-600 hover:underline">← Back to Dashboard</a>
</footer>

<script>
const burnRates = {
    "Running": 10,
    "Cycling": 8,
    "Gym Workout": 7,
    "Swimming": 9,
    "Yoga": 4,
    "Walking": 3.5,
    "HIIT": 12,
    "Dancing": 6,
    "Custom": 5
};

function updateCalories() {
    const type = document.getElementById('workout_type').value;
    const duration = parseFloat(document.getElementById('duration').value);
    const caloriesField = document.getElementById('calories_burned');

    if (!isNaN(duration) && burnRates[type]) {
        caloriesField.value = (burnRates[type] * duration).toFixed(2);
    } else {
        caloriesField.value = '';
    }
}
</script>

<style>
@keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
}
.animate-fadeIn {
    animation: fadeIn 0.6s ease forwards;
}
</style>

</body>
</html>
