<?php
include('includes/auth.php');
include('includes/db.php');

$errors = [];
$success = "";

$user_id = $_SESSION['user_id'];

// Handle goal deletion
if (isset($_POST['delete_goal_id'])) {
    $delete_id = intval($_POST['delete_goal_id']);
    $stmt = $conn->prepare("DELETE FROM goals WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    if ($stmt->execute()) {
        $success = "Goal removed successfully.";
    } else {
        $errors[] = "Failed to delete goal. Please try again.";
    }
}

// Handle new goal submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['goal_title'])) {
    $goal_title = trim($_POST['goal_title']);
    $target_value = $_POST['target_value'];
    $goal_type = $_POST['goal_type'];
    $target_date = $_POST['target_date'];

    if (empty($goal_title) || empty($target_value) || empty($goal_type) || empty($target_date)) {
        $errors[] = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO goals (user_id, goal_title, goal_type, target_value, target_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issds", $user_id, $goal_title, $goal_type, $target_value, $target_date);
        if ($stmt->execute()) {
            $success = "Goal set successfully!";
        } else {
            $errors[] = "Database error. Please try again.";
        }
    }
}

$goals = $conn->query("SELECT * FROM goals WHERE user_id = $user_id ORDER BY target_date DESC");
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Set Goals - Fitness Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<header class="bg-white shadow p-6 mb-8">
    <h1 class="text-3xl font-bold text-center text-gray-800">Set Your Fitness Goals</h1>
    <p class="text-center text-gray-500 mt-2">Track and achieve your fitness milestones!</p>
</header>

<main class="container mx-auto px-4 flex flex-col md:flex-row gap-8">
    <!-- Form -->
    <section class="bg-white p-8 rounded-xl shadow-md md:w-1/2">
        <h2 class="text-xl font-semibold mb-6 text-gray-700">Add a New Goal</h2>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error) echo "<li>" . htmlspecialchars($error) . "</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 animate-fadeIn" role="alert">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate class="space-y-5">
            <div>
                <label for="goal_title" class="block mb-1 font-medium text-gray-700">Goal Title</label>
                <input
                    type="text"
                    id="goal_title"
                    name="goal_title"
                    placeholder="e.g., Lose Weight"
                    required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    value="<?= isset($_POST['goal_title']) ? htmlspecialchars($_POST['goal_title']) : '' ?>"
                >
            </div>

            <div>
                <label for="target_value" class="block mb-1 font-medium text-gray-700">Target Value</label>
                <input
                    type="number"
                    step="0.1"
                    id="target_value"
                    name="target_value"
                    placeholder="e.g., 5 (kg), 100 (km)"
                    required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    value="<?= isset($_POST['target_value']) ? htmlspecialchars($_POST['target_value']) : '' ?>"
                >
            </div>

            <div>
                <label for="goal_type" class="block mb-1 font-medium text-gray-700">Goal Focus Area</label>
                <select
                    id="goal_type"
                    name="goal_type"
                    required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="" disabled <?= !isset($_POST['goal_type']) ? 'selected' : '' ?>>Select Focus Area</option>
                    <?php
                    $focus_areas = [
                        "Body Composition (weight, fat loss)",
                        "Cardio (distance, duration)",
                        "Strength Training (weights lifted, reps)",
                        "Flexibility (stretching goals)",
                        "Activity Frequency (number of workouts)",
                        "Custom"
                    ];
                    foreach ($focus_areas as $area):
                        $selected = (isset($_POST['goal_type']) && $_POST['goal_type'] === $area) ? "selected" : "";
                    ?>
                        <option value="<?= $area ?>" <?= $selected ?>><?= $area ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="target_date" class="block mb-1 font-medium text-gray-700">Target Date</label>
                <input
                    type="date"
                    id="target_date"
                    name="target_date"
                    required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    value="<?= isset($_POST['target_date']) ? htmlspecialchars($_POST['target_date']) : '' ?>"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-md hover:bg-indigo-700 transition"
            >
                Add Goal
            </button>
        </form>
    </section>

    <!-- Goals List -->
    <section class="md:w-1/2">
        <h2 class="text-xl font-semibold mb-6 text-gray-700">Your Current Goals</h2>
        <?php if ($goals->num_rows > 0): ?>
            <div class="space-y-4">
                <?php while ($goal = $goals->fetch_assoc()): ?>
                    <article class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition flex flex-col">
                        <header class="flex justify-between items-center mb-2">
                            <h3 class="text-lg font-bold text-gray-800"><?= htmlspecialchars($goal['goal_title']) ?></h3>
                            <span class="text-sm font-semibold text-indigo-600 px-3 py-1 rounded-full border border-indigo-600">
                                <?= htmlspecialchars($goal['goal_type']) ?>
                            </span>
                        </header>
                        <p class="text-gray-600 mb-1">
                            Target: <span class="font-medium"><?= htmlspecialchars($goal['target_value']) ?></span>
                        </p>
                        <p class="text-gray-600 mb-4">
                            Deadline: <time datetime="<?= htmlspecialchars($goal['target_date']) ?>" class="font-medium"><?= date('F j, Y', strtotime($goal['target_date'])) ?></time>
                        </p>
                        <form method="POST" class="self-end">
                            <input type="hidden" name="delete_goal_id" value="<?= $goal['id'] ?>">
                            <button
                                type="submit"
                                class="text-red-600 font-semibold hover:underline text-sm"
                                onclick="return confirm('Are you sure you want to delete this goal?');"
                            >
                                Remove
                            </button>
                        </form>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500 italic">No goals set yet. Start by adding a new goal!</p>
        <?php endif; ?>
    </section>
</main>

<footer class="mt-auto p-6 text-center text-gray-600">
    <a href="dashboard.php" class="text-indigo-600 hover:underline">← Back to Dashboard</a>
</footer>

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
