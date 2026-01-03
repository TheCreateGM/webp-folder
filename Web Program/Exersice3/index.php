<?php
// input global
$activity = ["reading", "writing", "running", "cooking"];
$name = $_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$select_act = $_POST["activity"] ?? [];
$error = "";

// post call
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($name) || !is_string($name) || strlen(trim($name)) < 2) {
        $error .=
            "<p class='text-red-600 bg-red-50 rounded-md px-3 py-2 mb-2'>Please enter a valid name (at least 2 characters)</p>";
    }
    if (empty($age) || !is_numeric($age) || $age < 1 || $age > 120) {
        $error .=
            "<p class='text-red-600 bg-red-50 rounded-md px-3 py-2 mb-2'>Please enter a valid age (1-120)</p>";
    }
}
?>

<!-- HTML code -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Exercise 3</title>
</head>
<body class="min-h-screen flex flex-col items-center justify-start bg-blue-50 font-sans">
    <?php // error call

if (!empty($error)) {
        echo $error;
    } ?>
    <h1 class="mt-10 mb-6 text-blue-600 font-bold tracking-wide text-2xl">Forum Example</h1>
    <form action="" method="post" class="bg-white rounded-2xl shadow-lg p-8 mb-8 max-w-md w-full flex flex-col gap-5 border border-blue-100">
        <label for="name" class="text-base text-gray-700 mb-1 font-medium">Name</label>
        <input type="text" name="name" id="name" placeholder="Name" required value="<?php echo htmlspecialchars(
            $name,
        ); ?>" class="bg-blue-50 border border-gray-300 rounded-lg px-3 py-2 text-base focus:border-blue-500 focus:outline-none">

        <label for="age" class="text-base text-gray-700 mb-1 font-medium">Age</label>
        <input type="text" name="age" id="age" placeholder="Age" required value="<?php echo htmlspecialchars(
            $age,
        ); ?>" class="bg-blue-50 border border-gray-300 rounded-lg px-3 py-2 text-base focus:border-blue-500 focus:outline-none">

        <label class="text-base text-gray-700 mb-1 font-medium">Activities you're interested in:</label>
        <div class="flex flex-col gap-2 mb-2">
        <?php // call array

foreach ($activity as $a): ?>
            <div class="flex items-center">
                <input type="checkbox" name="activity[]" id="<?php echo $a; ?>" value="<?php echo $a; ?>" <?php if (
    in_array($a, $select_act)
) {
    echo "checked";
} ?> class="accent-blue-600 mr-2 scale-110">
                <label class="text-sm text-gray-800" for="<?php echo $a; ?>">
                <?php echo ucfirst($a); ?>
                </label>
            </div>
        <?php
            // close array

            endforeach; ?>
        </div>
        <input type="submit" value="Submit" class="bg-blue-600 text-white rounded-lg py-3 text-base font-semibold cursor-pointer shadow hover:bg-blue-700 mt-2 transition-colors">
    </form>
    <?php // post call

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) {
        echo "<div class='text-green-700 bg-green-50 rounded-md px-4 py-3 mt-6 mb-2 font-medium inline-block'><h3 class='m-0 text-inherit'>Form submit success</h3></div>";
        echo "<div class='bg-blue-100 rounded-lg px-5 py-3 mx-auto mb-4 max-w-md text-gray-900 text-base shadow'>";
        echo "<p><b>Name:</b> " . htmlspecialchars($name) . "</p>";
        echo "<p><b>Age:</b> " . htmlspecialchars($age) . "</p>";
        echo "<p><b>Activities:</b> " .
            htmlspecialchars(implode(", ", $select_act)) .
            "</p>";
        echo "</div>";
    } ?>
</body>
</html>
