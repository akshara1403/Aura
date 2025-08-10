<!DOCTYPE html>
<html>
<head>
    <title>Select Plan</title>
</head>
<body>

    <h1>Select Your Plan</h1>
    <form action="save_plan.php" method="POST">
        <label for="plan">Choose a plan:</label>
        <select name="plan" id="plan">
            <option value="Basic">Basic Plan</option>
            <option value="Premium">Premium Plan</option>
            <option value="Pro">Pro Plan</option>
        </select>
        <br><br>
        <label for="details">Plan Details:</label>
        <textarea name="details" id="details" rows="4" cols="50"></textarea>
        <br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
