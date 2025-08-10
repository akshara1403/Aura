<?php 
session_start();
include("config.php");

if(!isset($_SESSION['valid'])){
    header("Location: formindex.php");
}


if(isset($_POST['submit'])){
  $username = $_POST['username'];
  $email = $_POST['email'];
  $age = $_POST['age'];

  $id = $_SESSION['id'];

  $edit_query = mysqli_query($con,"UPDATE users SET Username='$username', Email='$email', Age='$age' WHERE Id=$id ") or die("Error occurred");

  if($edit_query){
      // Redirect to the home section after updating
      echo "<script>window.location.href = 'o.php';</script>";
      exit;
  }
}



$suggestedPlans = [];
$newPlanCreated = false;
$redirectPage = '';

// Function to determine plan based on all inputs
function determinePlan($weight, $height, $heartrate, $bp, $goal) {
    if ($goal == "Lose Weight") {
        if ($bp == "High" && $heartrate == "High") {
            return ["Low-Impact Cardio Plan", "Dietary Adjustments Plan"];
        } elseif ($weight >= 70 && $weight <= 90 && $height >= 170 && $height <= 190) {
            return ["High-Intensity Interval Training (HIIT) Plan", "Balanced Diet Plan"];
        } else {
            return ["General Fitness Plan", "Standard Diet Plan"];
        }
    } elseif ($goal == "Gain Muscle") {
        if ($bp == "Low" && $heartrate == "Normal") {
            return ["Strength Training Plan", "High-Protein Diet Plan"];
        } else {
            return ["General Strength Training Plan", "Standard Protein Diet Plan"];
        }
    } elseif ($goal == "Maintain Health") {
        if ($bp == "Normal" && $heartrate == "Normal") {
            return ["Moderate Exercise Plan", "Balanced Lifestyle Plan"];
        } else {
            return ["General Health Plan", "Standard Lifestyle Plan"];
        }
    } else {
        return ["General Plan", "Standard Plan"];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $goal = $_POST['goal'];
    $bp = $_POST['bp'];
    $heartrate = $_POST['heartrate'];

    // Fetch UserId based on Username
    $stmt_user = $con->prepare("SELECT Id FROM users WHERE Username = ?");
    $stmt_user->bind_param("s", $username);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    if ($result_user->num_rows > 0) {
        $row_user = $result_user->fetch_assoc();
        $userId = $row_user['Id'];

        // Determine suggested plans based on user input
        $suggestedPlans = determinePlan($weight, $height, $heartrate, $bp, $goal);

        // Prepare and bind
        $stmt = $con->prepare("INSERT INTO plan (UserId, Weight, Height, FitnessGoal, BpLevel, HeartRate) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iidsss", $userId, $weight, $height, $goal, $bp, $heartrate);

        // Execute the statement
        if ($stmt->execute()) {
            $newPlanCreated = true;

            // Determine redirection page based on plans
            if (in_array("Low-Impact Cardio Plan", $suggestedPlans) && in_array("Dietary Adjustments Plan", $suggestedPlans)) {
                $redirectPage = 'p1.php';
            } elseif (in_array("High-Intensity Interval Training (HIIT) Plan", $suggestedPlans) && in_array("Balanced Diet Plan", $suggestedPlans)) {
                $redirectPage = 'p2.php';
            } elseif (in_array("General Fitness Plan", $suggestedPlans) && in_array("Standard Diet Plan", $suggestedPlans)) {
                $redirectPage = 'p3.php';
            } elseif (in_array("Strength Training Plan", $suggestedPlans) && in_array("High-Protein Diet Plan", $suggestedPlans)) {
                $redirectPage = 'p4.php';
            } elseif (in_array("General Strength Training Plan", $suggestedPlans) && in_array("Standard Protein Diet Plan", $suggestedPlans)) {
                $redirectPage = 'p5.php';
            } elseif (in_array("Moderate Exercise Plan", $suggestedPlans) && in_array("Balanced Lifestyle Plan", $suggestedPlans)) {
                $redirectPage = 'p6.php';
            } elseif (in_array("General Health Plan", $suggestedPlans) && in_array("Standard Lifestyle Plan", $suggestedPlans)) {
                $redirectPage = 'p7.php';
            } else {
                $redirectPage = 'p8.php';
            }
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement for user
        $stmt_user->close();
    } else {
        $userNotFound = true;
    }



    // Set session variable to indicate popup has been shown
    $_SESSION['popup_shown'] = true;

    // Redirect to appropriate page
    if (!empty($redirectPage)) {
        header("Location: $redirectPage");
        exit();
    }
}


// Fetch user data
$id = $_SESSION['id'];
$query = mysqli_query($con, "SELECT * FROM users WHERE Id=$id");
while($result = mysqli_fetch_assoc($query)){
    $res_Uname = $result['Username'];
    $res_Email = $result['Email'];
    $res_Age = $result['Age'];
    $res_id = $result['Id'];
}

// Fetch user plans
$plans_query = mysqli_query($con, "SELECT * FROM plan WHERE UserId=$id");
$plans = [];
while($plan = mysqli_fetch_assoc($plans_query)){
    $plans[] = $plan;
}

// Determine plan page based on the plan names
function getPlanPage($planName) {
  switch ($planName) {
      case "Low-Impact Cardio Plan":
      case "Dietary Adjustments Plan":
          return 'p1.php';
      case "High-Intensity Interval Training (HIIT) Plan":
      case "Balanced Diet Plan":
          return 'p2.php';
      case "General Fitness Plan":
      case "Standard Diet Plan":
          return 'p3.php';
      case "Strength Training Plan":
      case "High-Protein Diet Plan":
          return 'p4.php';
      case "General Strength Training Plan":
      case "Standard Protein Diet Plan":
          return 'p5.php';
      case "Moderate Exercise Plan":
      case "Balanced Lifestyle Plan":
          return 'p6.php';
      case "General Health Plan":
      case "Standard Lifestyle Plan":
          return 'p7.php';
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Wellness</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="ys.css">
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="k.css">
    <style>
        .plan-container {
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
        }
        .plan-list {
            list-style-type: none;
            padding: 0;
        }
        .plan-item {
            background: #fff;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .plan-item p {
            margin: 0;
        }
        .plan-item button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .plan-item button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2 id="heading">Aura Wellness</h2><br>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-item active" data-category="home">
                <i class="fa fa-home"></i>
                <span>Home</span>
            </li>
            <li class="menu-item" data-category="plan">
                <i class="fa fa-fire"></i>
                <span>Plans</span>
            </li>
            <li class="menu-item" data-category="update">
                <i class="fa fa-play-circle"></i>
                <span>Update</span>
            </li>
            <li class="menu-item" data-category="library">
                <i class="fa fa-folder-open"></i>
                <span>Library</span>
            </li>
        </ul>
        <ul class="sidebar-menu">
            <li class="logout">
                <a href="index.php">
                    <i class='bx bx-log-out icon'></i>
                    <span class="text nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div id="home-content" class="category-content active">
            <h2>Home Content</h2>
            <div class="main-box top">
                <div class="top">
                    <div class="box">
                        <p>Hello <b><?php echo $res_Uname ?></b>, Welcome</p>
                    </div>
                    <div class="box">
                        <p>Your email is <b><?php echo $res_Email ?></b>.</p>
                    </div>
                </div>
                <div class="bottom">
                    <div class="box">
                        <p>And you are <b><?php echo $res_Age ?> years old</b>.</p> 
                    </div>
                </div>
            </div>
        </div>

        <div id="plan-content" class="category-content">
            <div class="container">
                <div class="form-box">
                    <header>Select Your Plan</header>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <div class="field">
                            <label for="username">Username:</label>
                            <input type="text" name="username" id="username" required>
                        </div>
                        <div class="field">
                            <label for="weight">Weight (kg):</label>
                            <input type="number" name="weight" id="weight" required>
                        </div>
                        <div class="field">
                            <label for="height">Height (cm):</label>
                            <input type="number" name="height" id="height" required>
                        </div>
                        <div class="field">
                            <label for="goal">Fitness Goal:</label>
                            <select name="goal" id="goal" required>
                                <option value="Lose Weight">Lose Weight</option>
                                <option value="Gain Muscle">Gain Muscle</option>
                                <option value="Maintain Health">Maintain Health</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="bp">Choose your BP level:</label>
                            <select name="bp" id="bp" required>
                                <option value="Normal">Normal</option>
                                <option value="Low">Low</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="heartrate">Choose your Heart Rate:</label>
                            <select name="heartrate" id="heartrate" required>
                                <option value="Normal">Normal</option>
                                <option value="Low">Low</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="field">
                            <input type="submit" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="update-content" class="category-content">
            <h2>Update Profile</h2>
            <div class="container">
                <div class="form-box">
                    <header>Change Profile</header>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="field input">
                            <label for="username">Username</label>
                            <input type="text" name="username" id="username" value="<?php echo $res_Uname; ?>" autocomplete="off" required>
                        </div>
                        <div class="field input">
                            <label for="email">Email</label>
                            <input type="text" name="email" id="email" value="<?php echo $res_Email; ?>" autocomplete="off" required>
                        </div>
                        <div class="field input">
                            <label for="age">Age</label>
                            <input type="number" name="age" id="age" value="<?php echo $res_Age; ?>" autocomplete="off" required>
                        </div>
                        <div class="field">
                            <input type="submit" class="btn" name="submit" value="Update" required>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="library-content" class="category-content">
            <h2>Your Selected Plans</h2>
            <div class="container">
                <div class="plan-container">
                    <?php if (!empty($plans)): ?>
                        <ul class="plan-list">
                            <?php foreach ($plans as $plan): ?>
                                <li class="plan-item">
                                    <p><?php echo "Plan: " . $plan['PlanId'] ; ?></p>
                                    <form action="<?php echo getPlanPage($plan['FitnessGoal']); ?>" method="get">
                                        <button type="submit">Go To</button>
                                    </form>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No plans selected yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="yj.js"></script>
</body>
</html>
