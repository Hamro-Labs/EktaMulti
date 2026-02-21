<?php
require '../config.php';
require '../functions.php';

// Simple Calendar Implementation
$year = date('Y');
$month = date('m');
$day = date('d');
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar - <?php echo get_setting('org_name_en'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
    <style>
        .calendar-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            text-align: center;
        }
        .calendar-day-name {
            font-weight: bold;
            color: var(--primary);
            padding: 10px 0;
            border-bottom: 2px solid var(--secondary);
        }
        .calendar-day {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            position: relative;
        }
        .calendar-day.today {
            background: var(--primary);
            color: #fff;
            font-weight: bold;
        }
        .calendar-day:hover {
            background: var(--primary-light);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="calendar-container">
        <div class="calendar-header">
            <h2><i class="bi bi-calendar-event"></i> <?php echo date('F Y'); ?></h2>
            <div>
                <span class="badge bg-primary">Today: <?php echo date('l, d F Y'); ?></span>
                <!-- Note: Real Nepali date conversion requires complex logic/library. Showing Gregorian for now. -->
            </div>
        </div>

        <div class="calendar-grid">
            <div class="calendar-day-name">Sun</div>
            <div class="calendar-day-name">Mon</div>
            <div class="calendar-day-name">Tue</div>
            <div class="calendar-day-name">Wed</div>
            <div class="calendar-day-name">Thu</div>
            <div class="calendar-day-name">Fri</div>
            <div class="calendar-day-name">Sat</div>

            <?php
            // Calculate days in month
            $daysInMonth = date('t');
            $firstDayOfMonth = date('w', strtotime("$year-$month-01"));

            // Empty slots for previous month
            for ($i = 0; $i < $firstDayOfMonth; $i++) {
                echo '<div></div>';
            }

            // Days of the month
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $currentDate = "$year-$month-" . str_pad($day, 2, '0', STR_PAD_LEFT);
                $isToday = ($currentDate == $today) ? 'today' : '';
                echo "<div class='calendar-day $isToday'>$day</div>";
            }
            ?>
        </div>
        <div class="mt-3 text-muted text-center small">
            <i class="bi bi-info-circle"></i> Showing Gregorian Calendar.
        </div>
    </div>

    <?php include '../footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
