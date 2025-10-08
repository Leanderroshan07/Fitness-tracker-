<?php
include('includes/auth.php');
include('includes/db.php');
$user_id = $_SESSION['user_id'];

// Get filter date range (or fallback to last 7 days)
$startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-6 days'));
$endDate = $_GET['end_date'] ?? date('Y-m-d');

// Fetch overall stats
$workoutStats = $conn->query("SELECT COUNT(*) AS total_workouts, SUM(calories_burned) AS total_burned FROM workouts WHERE user_id = $user_id")->fetch_assoc();
$dietStats = $conn->query("SELECT COUNT(*) AS total_meals, SUM(calories) AS total_consumed FROM diet_logs WHERE user_id = $user_id")->fetch_assoc();

// Workout data for burned calories (fixed last 7 days)
$workoutData = $conn->query("
    SELECT workout_date, SUM(calories_burned) AS total_burned
    FROM workouts
    WHERE user_id = $user_id AND workout_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY workout_date
    ORDER BY workout_date ASC
");

$workoutArray = [];
while ($row = $workoutData->fetch_assoc()) {
    $workoutArray[] = [$row['workout_date'], (int)$row['total_burned']];
}

// Filtered diet data for chart
$dietQuery = $conn->prepare("
    SELECT meal_date, SUM(calories) AS total_consumed
    FROM diet_logs
    WHERE user_id = ? AND meal_date BETWEEN ? AND ?
    GROUP BY meal_date
    ORDER BY meal_date ASC
");
$dietQuery->bind_param("iss", $user_id, $startDate, $endDate);
$dietQuery->execute();
$dietResult = $dietQuery->get_result();

$dietArray = [];
while ($row = $dietResult->fetch_assoc()) {
    $dietArray[] = [$row['meal_date'], (int)$row['total_consumed']];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Fitness Stats Dashboard</title>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 40px;
            color: #333;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            font-weight: 700;
            color: #222;
            margin-bottom: 40px;
            font-size: 2.8rem;
        }
        .stats-overview {
            display: flex;
            justify-content: space-around;
            margin-bottom: 50px;
            gap: 30px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: white;
            padding: 25px 35px;
            border-radius: 15px;
            flex: 1 1 250px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
            text-align: center;
        }
        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: #4f46e5;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 1.3rem;
            color: #555;
        }
        .charts-wrapper {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .chart-card {
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
            flex: 1 1 480px;
        }
        .chart-title {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.7rem;
            color: #222;
            text-align: center;
        }
        #chart_summary, #chart_burned, #chart_consumed {
            width: 100%;
            height: 350px;
        }
        .filter-form {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-form input,
        .filter-form button {
            padding: 6px 12px;
            font-size: 1rem;
        }
        .filter-form label {
            font-weight: bold;
        }
        .filter-form button {
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .back-link {
            text-align: center;
            margin-top: 60px;
        }
        .back-link a {
            text-decoration: none;
            font-size: 1.1rem;
            color: #4f46e5;
            font-weight: 600;
            border: 2px solid #4f46e5;
            padding: 10px 30px;
            border-radius: 30px;
            transition: background-color 0.3s ease, color 0.3s ease;
            display: inline-block;
        }
        .back-link a:hover {
            background-color: #4f46e5;
            color: white;
        }
    </style>
    <script>
        google.charts.load('current', {'packages':['corechart', 'bar']});
        google.charts.setOnLoadCallback(drawCharts);

        function parseDate(dateStr) {
            const parts = dateStr.split('-');
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function drawCharts() {
            const workoutData = <?= json_encode($workoutArray); ?>;
            const dietData = <?= json_encode($dietArray); ?>;

            // Summary Chart
            const workoutsCountData = new google.visualization.DataTable();
            workoutsCountData.addColumn('string', 'Metric');
            workoutsCountData.addColumn('number', 'Count');
            workoutsCountData.addRows([
                ['Total Workouts', <?= (int)($workoutStats['total_workouts'] ?? 0) ?>],
                ['Total Calories Burned', <?= (int)($workoutStats['total_burned'] ?? 0) ?>],
                ['Total Calories Consumed', <?= (int)($dietStats['total_consumed'] ?? 0) ?>]
            ]);
            const chartSummary = new google.visualization.BarChart(document.getElementById('chart_summary'));
            chartSummary.draw(workoutsCountData, {
                title: '🏋️‍♂️ Overall Summary',
                chartArea: {width: '70%'},
                colors: ['#6366F1', '#EF4444', '#10B981'],
                legend: {position: 'none'},
                hAxis: {minValue: 0, format: 'short'},
                bars: 'horizontal',
                animation: {startup: true, duration: 800, easing: 'out'}
            });

            // Burned Calories Chart
            const burnedData = new google.visualization.DataTable();
            burnedData.addColumn('date', 'Date');
            burnedData.addColumn('number', 'Calories Burned');
            workoutData.forEach(item => {
                burnedData.addRow([parseDate(item[0]), item[1]]);
            });
            const chartBurned = new google.visualization.LineChart(document.getElementById('chart_burned'));
            chartBurned.draw(burnedData, {
                title: '🔥 Calories Burned This Week',
                hAxis: {title: 'Date', format: 'MMM d'},
                vAxis: {title: 'Calories', minValue: 0},
                colors: ['#EF4444'],
                curveType: 'function',
                pointSize: 6,
                legend: 'none',
                lineWidth: 3,
                chartArea: {left: 60, right: 20, top: 50, bottom: 60},
                animation: {startup: true, duration: 1000, easing: 'out'}
            });

            // 🍽️ Calories Consumed This Week (Professional Line Chart)
            const consumedData = new google.visualization.DataTable();
            consumedData.addColumn('date', 'Date');
            consumedData.addColumn('number', 'Calories Consumed');
            dietData.forEach(item => {
                consumedData.addRow([parseDate(item[0]), item[1]]);
            });

            const chartConsumed = new google.visualization.LineChart(document.getElementById('chart_consumed'));
            chartConsumed.draw(consumedData, {
                title: '🍽️ Calories Consumed This Week',
                hAxis: {
                    title: 'Date',
                    format: 'MMM d',
                    gridlines: {count: 7},
                    textStyle: {fontSize: 12, color: '#555'},
                    titleTextStyle: {fontSize: 14, bold: true}
                },
                vAxis: {
                    title: 'Calories',
                    minValue: 0,
                    gridlines: {color: '#eee'},
                    textStyle: {fontSize: 12, color: '#555'},
                    titleTextStyle: {fontSize: 14, bold: true}
                },
                colors: ['#0EA5E9'],
                pointSize: 5,
                curveType: 'function',
                legend: 'none',
                tooltip: {textStyle: {fontSize: 13}},
                animation: {startup: true, duration: 1000, easing: 'out'},
                chartArea: {left: 60, top: 50, right: 20, bottom: 60},
                lineWidth: 3
            });
        }

        window.addEventListener('resize', () => {
            google.charts.setOnLoadCallback(drawCharts);
        });
    </script>
</head>
<body>
<div class="container">
    <h1>🏋️‍♂️ Fitness Stats Dashboard</h1>

    <div class="stats-overview">
        <div class="stat-card">
            <div class="stat-number"><?= (int)($workoutStats['total_workouts'] ?? 0) ?></div>
            <div class="stat-label">Total Workouts</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= (int)($workoutStats['total_burned'] ?? 0) ?> kcal</div>
            <div class="stat-label">Calories Burned</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= (int)($dietStats['total_consumed'] ?? 0) ?> kcal</div>
            <div class="stat-label">Calories Consumed</div>
        </div>
    </div>

    <div class="charts-wrapper">
        <div class="chart-card">
            <div class="chart-title">Overall Summary</div>
            <div id="chart_summary"></div>
        </div>

        <div class="chart-card">
            <div class="chart-title">🔥 Calories Burned This Week</div>
            <div id="chart_burned"></div>
        </div>

        <div class="chart-card">
            <div class="chart-title">🍽️ Calories Consumed This Week</div>

            <form method="GET" class="filter-form">
                <label for="start">Start Date:</label>
                <input type="date" name="start_date" id="start" value="<?= htmlspecialchars($startDate) ?>" required>
                <label for="end">End Date:</label>
                <input type="date" name="end_date" id="end" value="<?= htmlspecialchars($endDate) ?>" required>
                <button type="submit">Filter</button>
            </form>

            <div id="chart_consumed"></div>
        </div>
    </div>

    <div class="back-link">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
