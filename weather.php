<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$weather = "";
$error = "";

if(isset($_POST['search']))
{
    $city = trim($_POST['city']);

    if(!empty($city))
    {
        $url = "https://wttr.in/" . urlencode($city) . "?format=j1";

        $response = @file_get_contents($url);

        if($response)
        {
            $data = json_decode($response, true);

            if(isset($data['current_condition'][0]))
            {
                $current = $data['current_condition'][0];

                $weather = [
                    "city" => ucfirst($city),
                    "temperature" => $current['temp_C'],
                    "description" => $current['weatherDesc'][0]['value'],
                    "humidity" => $current['humidity'],
                    "wind" => $current['windspeedKmph']
                ];
            }
            else
            {
                $error = "Weather information not found.";
            }
        }
        else
        {
            $error = "Unable to fetch weather data.";
        }
    }
    else
    {
        $error = "Please enter a city name.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Weather Information</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>User Management System</h2>

    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>

        <?php if($_SESSION['role']=="Admin"){ ?>
            <a href="manage_users.php">Manage Users</a>
        <?php } ?>

        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="card">

<h2>Weather Information</h2>

<form method="POST">

<input
type="text"
name="city"
placeholder="Enter City Name"
required>

<button
type="submit"
name="search">
Search
</button>

</form>

<br>

<?php if($error!=""){ ?>

<div class="error">
<?php echo $error; ?>
</div>

<?php } ?>

<?php if($weather){ ?>

<h3><?php echo $weather['city']; ?></h3>

<p><strong>Temperature:</strong> <?php echo $weather['temperature']; ?> °C</p>

<p><strong>Weather:</strong> <?php echo $weather['description']; ?></p>

<p><strong>Humidity:</strong> <?php echo $weather['humidity']; ?>%</p>

<p><strong>Wind Speed:</strong> <?php echo $weather['wind']; ?> km/h</p>

<?php } ?>

<br>

<a href="dashboard.php">
<button>Back to Dashboard</button>
</a>

</div>

</body>
</html>