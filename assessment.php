<?php
session_start();
include "connection.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$bmi = null;
$result = null;
$error = null;
$level = "";
$advice = "";
$showPopup = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $gender = $_POST["Gender"] ?? "Male";
    $age = floatval($_POST["Age"] ?? 21);
    $height = floatval($_POST["Height"] ?? 0);
    $weight = floatval($_POST["Weight"] ?? 0);

    $family = $_POST["family_history_with_overweight"] ?? "yes";
    $favc = $_POST["FAVC"] ?? "yes";
    $fcvc = floatval($_POST["FCVC"] ?? 2);
    $ncp = floatval($_POST["NCP"] ?? 3);
    $caec = $_POST["CAEC"] ?? "Sometimes";

    $smoke = $_POST["SMOKE"] ?? "no";
    $ch2o = floatval($_POST["CH2O"] ?? 2);
    $scc = $_POST["SCC"] ?? "no";

    $faf = floatval($_POST["FAF"] ?? 1);
    $tue = floatval($_POST["TUE"] ?? 1);
    $calc = $_POST["CALC"] ?? "no";
    $mtrans = $_POST["MTRANS"] ?? "Public_Transportation";

    if ($height <= 0 || $weight <= 0) {
        $error = "Please enter valid height and weight.";
        $showPopup = true;
    } else {

        $heightMeter = $height / 100;
        $bmi = $weight / ($heightMeter * $heightMeter);

        /*
            IMPORTANT:
            Your Python path based on your PowerShell:
            C:/Users/RISA/AppData/Local/Python/pythoncore-3.14-64/python.exe
        */
        $python = "C:\\Users\\RISA\\AppData\\Local\\Python\\pythoncore-3.14-64\\python.exe";
        $projectPath = __DIR__;

        $cmd =
            'cd /d ' . escapeshellarg($projectPath) . ' && ' .
            escapeshellarg($python) . ' predict.py ' .
            escapeshellarg($gender) . ' ' .
            escapeshellarg($age) . ' ' .
            escapeshellarg($heightMeter) . ' ' .
            escapeshellarg($weight) . ' ' .
            escapeshellarg($family) . ' ' .
            escapeshellarg($favc) . ' ' .
            escapeshellarg($fcvc) . ' ' .
            escapeshellarg($ncp) . ' ' .
            escapeshellarg($caec) . ' ' .
            escapeshellarg($smoke) . ' ' .
            escapeshellarg($ch2o) . ' ' .
            escapeshellarg($scc) . ' ' .
            escapeshellarg($faf) . ' ' .
            escapeshellarg($tue) . ' ' .
            escapeshellarg($calc) . ' ' .
            escapeshellarg($mtrans) .
            ' 2>&1';

        $output = shell_exec($cmd);
        $result = trim($output ?? "");

        if ($result === "") {
            $error = "Prediction failed. No output from Python. Check if shell_exec is enabled in PHP.";
            $showPopup = true;
        } elseif (
            stripos($result, "traceback") !== false ||
            stripos($result, "error") !== false ||
            stripos($result, "exception") !== false
        ) {
            $error = "Prediction failed: " . $result;
            $showPopup = true;
        } else {

            if (strpos($result, "Normal") !== false) {
                $level = "Healthy";
                $advice = "Maintain your healthy lifestyle.";
            } elseif (strpos($result, "Overweight") !== false) {
                $level = "Moderate Risk";
                $advice = "Increase physical activity and improve your diet.";
            } elseif (strpos($result, "Obesity") !== false) {
                $level = "High Risk";
                $advice = "Consult a health professional and improve your lifestyle habits.";
            } elseif (strpos($result, "Insufficient") !== false) {
                $level = "Underweight";
                $advice = "Your BMI is below the normal range. Eat balanced meals and monitor your health.";
            } else {
                $level = "Result";
                $advice = "Maintain balanced habits.";
            }

            $user_id = $_SESSION["user_id"];

            $stmt = $conn->prepare("
                INSERT INTO predictions (user_id, bmi, category, created_at)
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->bind_param("ids", $user_id, $bmi, $result);
            $stmt->execute();

            $showPopup = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Risk Assessment</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="assessment.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="page-bg">
<div class="dashboard-card">

<aside class="sidebar">
    <div class="brand-box">
        <img src="logo.png" class="logo">
        <h2>ORP System</h2>
        <p>Obesity Risk Prediction</p>
    </div>

    <nav class="sidebar-menu">
        <a href="profile.php">Profile</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="assessment.php" class="active">Risk Assessment</a>
        <a href="history.php">Prediction History</a>
        <a href="logout.php">Logout</a>
    </nav>
</aside>

<main class="main-panel">

<div class="topbar">
    <div>
        <h1>Risk Assessment</h1>
        <p>Answer the questions below to check your obesity risk.</p>
    </div>
    <div class="back-btn">
    <a href="javascript:history.back()">
        ← Back
    </a>
</div>
</div>

<div class="assessment-wrapper">
<div class="info-card">

<h3>Student Health Assessment Form</h3>

<form method="POST" class="assessment-form">

<div class="form-group">
    <label>Gender</label>
    <select name="Gender">
        <option value=""></option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>
</div>

<div class="form-group">
    <label>Age</label>
    <input type="number" name="Age" placeholder="Enter your age" required>
</div>

<div class="form-group">
    <label>What is your height in centimeters?</label>
    <small>Example: 160, 165, 170</small>
    <input type="number" name="Height" placeholder="Enter height in cm" required>
</div>

<div class="form-group">
    <label>What is your weight in kilograms?</label>
    <small>Example: 45, 55, 70</small>
    <input type="number" step="0.1" name="Weight" placeholder="Enter weight in kg" required>
</div>

<div class="form-group">
    <label>Does anyone in your family have a history of being overweight?</label>
    <select name="family_history_with_overweight">
        <option value=""></option>
        <option value="yes">Yes</option>
        <option value="no">No</option>
    </select>
</div>

<div class="form-group">
    <label>Do you often eat high-calorie foods?</label>
    <select name="FAVC">
        <option value=""></option>
        <option value="yes">Yes</option>
        <option value="no">No</option>
    </select>
</div>

<div class="form-group">
    <label>How often do you eat vegetables?</label>
    <select name="FCVC">
        <option value=""></option>
        <option value="1">Rarely</option>
        <option value="2">Sometimes</option>
        <option value="3">Often</option>
    </select>
</div>

<div class="form-group">
    <label>How many main meals do you eat per day?</label>
    <select name="NCP">
        <option value=""></option>
        <option value="1">1 meal</option>
        <option value="2">2 meals</option>
        <option value="3">3 meals</option>
        <option value="4">More than 3 meals</option>
    </select>
</div>

<div class="form-group">
    <label>Do you eat snacks between meals?</label>
    <select name="CAEC">
        <option value=""></option>
        <option value="no">No</option>
        <option value="Sometimes">Sometimes</option>
        <option value="Frequently">Frequently</option>
        <option value="Always">Always</option>
    </select>
</div>

<div class="form-group">
    <label>How many glasses of water do you drink daily?</label>
    <input type="number" name="CH2O" placeholder="Enter number of glasses" required>
</div>

<div class="form-group">
    <label>How many days per week do you exercise?</label>
    <select name="FAF">
        <option value=""></option>
        <option value="0">Never</option>
        <option value="1">1 day per week</option>
        <option value="2">2 days per week</option>
        <option value="3">3 or more days per week</option>
    </select>
</div>

<div class="form-group">
    <label>How many hours do you use gadgets daily?</label>
    <input type="number" step="0.1" name="TUE" placeholder="Enter hours per day" required>
</div>

<div class="form-group">
    <label>Do you drink alcohol?</label>
    <select name="CALC">
        <option value=""></option>
        <option value="no">No</option>
        <option value="Sometimes">Sometimes</option>
        <option value="Frequently">Frequently</option>
        <option value="Always">Always</option>
    </select>
</div>

<div class="form-group">
    <label>Do you smoke?</label>
    <select name="SMOKE">
        <option value=""></option>
        <option value="no">No</option>
        <option value="yes">Yes</option>
    </select>
</div>

<div class="form-group">
    <label>Do you monitor calorie intake?</label>
    <select name="SCC">
        <option value=""></option>
        <option value="no">No</option>
        <option value="yes">Yes</option>
    </select>
</div>

<div class="form-group">
    <label>What transportation do you usually use?</label>
    <select name="MTRANS">
        <option value=""></option>
        <option value="Public_Transportation">Public Transport</option>
        <option value="Automobile">Car</option>
        <option value="Walking">Walking</option>
        <option value="Bike">Bike</option>
    </select>
</div>

<button type="submit" class="predict-btn">Predict Risk</button>

</form>

</div>
</div>

</main>
</div>
</div>

<?php if ($showPopup): ?>
<div class="popup-overlay">
    <div class="popup-card">

        <?php if ($error): ?>
            <h2>Prediction Error</h2>
            <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
        <?php else: ?>
            <div class="popup-badge"><?php echo htmlspecialchars($level); ?></div>
            <h2>Prediction Result</h2>

            <p class="bmi-score"><?php echo round($bmi, 2); ?></p>
            <p class="bmi-label">BMI Score</p>

            <p><strong>Category:</strong> <?php echo str_replace("_", " ", htmlspecialchars($result)); ?></p>
            <p><?php echo htmlspecialchars($advice); ?></p>
        <?php endif; ?>

        <button onclick="document.querySelector('.popup-overlay').style.display='none'" class="close-popup">
            Close
        </button>

    </div>
</div>
<?php endif; ?>

</body>
</html>