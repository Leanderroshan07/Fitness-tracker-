<?php
session_start();

// --- DB Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$database = "fitness_tracker";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// ----------------------

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $meal_type = $_POST['meal_type'];
    $meal = $_POST['meal'];
    $quantity = $_POST['quantity'];
    $calories_per_100g = $_POST['calories'];
    $meal_date = $_POST['meal_date'];

    $total_calories = ($calories_per_100g * $quantity) / 100;

    $stmt = $conn->prepare("INSERT INTO diet_logs (user_id, meal, meal_type, quantity, calories, meal_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issids", $user_id, $meal, $meal_type, $quantity, $total_calories, $meal_date);

    if ($stmt->execute()) {
        $message = "Diet log added successfully.";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$diet_entries = [];
try {
    $stmt = $conn->prepare("SELECT meal, meal_type, quantity, calories, meal_date FROM diet_logs WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $diet_entries[] = $row;
    }
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $message = "Database error: " . $e->getMessage();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Diet Log - Fitness Tracker Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
<div class="max-w-3xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4 text-center">Add Diet Log</h2>

    <?php if (!empty($message)): ?>
        <div class="mb-4 p-4 rounded bg-blue-100 text-blue-800"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block mb-1 font-medium">Meal Type</label>
            <select name="meal_type" id="meal_type" class="w-full border border-gray-300 rounded px-3 py-2" required>
                <option value="Breakfast">Breakfast</option>
                <option value="Lunch">Lunch</option>
                <option value="Dinner">Dinner</option>
                <option value="Snack">Snack</option>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Meal</label>
            <select name="meal" id="meal" class="w-full border border-gray-300 rounded px-3 py-2" required></select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Quantity (g)</label>
            <input type="number" name="quantity" id="quantity" class="w-full border border-gray-300 rounded px-3 py-2" value="100" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Calories per 100g</label>
            <input type="number" name="calories" id="calories" class="w-full border border-gray-300 rounded px-3 py-2" readonly required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Meal Date</label>
            <input type="date" name="meal_date" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <button type="submit" class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600">Add Diet Log</button>
    </form>

    <?php if (!empty($diet_entries)): ?>
        <h3 class="text-xl font-semibold mt-8 mb-4">Your Diet Logs</h3>
        <div class="overflow-auto">
            <table class="w-full text-left border">
                <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">Meal</th>
                    <th class="p-2">Type</th>
                    <th class="p-2">Qty (g)</th>
                    <th class="p-2">Calories</th>
                    <th class="p-2">Date</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($diet_entries as $entry): ?>
                    <tr class="border-t">
                        <td class="p-2"><?php echo htmlspecialchars($entry['meal']); ?></td>
                        <td class="p-2"><?php echo htmlspecialchars($entry['meal_type']); ?></td>
                        <td class="p-2"><?php echo htmlspecialchars($entry['quantity']); ?></td>
                        <td class="p-2"><?php echo round($entry['calories']); ?></td>
                        <td class="p-2"><?php echo htmlspecialchars($entry['meal_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="mt-6 text-center">
        <a href="dashboard.php" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded">
            ← Back to Dashboard
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mealData = {
        Breakfast: {"Oatmeal": 150, "Eggs": 140, "Toast": 120},
        Lunch: {"Sandwich": 350, "Salad": 250, "Pasta": 400},
        Dinner: {"Steak": 600, "Chicken": 450, "Vegetables": 150},
        Snack: {"Nuts": 180, "Fruit": 90, "Protein Bar": 210}
    };

    const mealTypeSelect = document.getElementById('meal_type');
    const mealSelect = document.getElementById('meal');
    const caloriesInput = document.getElementById('calories');

    function populateMeals() {
        const type = mealTypeSelect.value;
        const meals = mealData[type] || {};

        mealSelect.innerHTML = '';
        for (let meal in meals) {
            const option = document.createElement('option');
            option.value = meal;
            option.textContent = meal;
            mealSelect.appendChild(option);
        }

        updateCalories();
    }

    function updateCalories() {
        const type = mealTypeSelect.value;
        const meal = mealSelect.value;
        const cals = mealData[type]?.[meal] || '';
        caloriesInput.value = cals;
    }

    mealTypeSelect.addEventListener('change', populateMeals);
    mealSelect.addEventListener('change', updateCalories);

    populateMeals(); // initialize
});
</script>
</body>
</html>
