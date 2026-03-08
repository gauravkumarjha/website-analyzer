<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Analyzer</title>
</head>
<body>
    <h1>Welcome to Website Analyzer</h1>
    <form action="/analyze" method="post">
        <label for="url">Enter Website URL:</label>
        <input type="url" id="url" name="url" required>
        <button type="submit">Analyze</button>
    </form>
</body>
</html>
