<!DOCTCYPE html>
<html>
<head>
    <title>Circle Radius Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; background: linear-gradient(135deg, #66eab7 0%, #d80d0d 100%); color: white; }
        .container { background: rgba(12, 11, 11, 0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px); box-shadow: 0 8px 32px rgba(0,0,0,0.3); }
        input[type="number"] { width: 100%; padding: 12px; margin: 10px 0; border: none; border-radius: 8px; font-size: 16px; }
        input[type="submit"] { background: #ff528c; color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; width: 100%; }
        input[type="submit"]:hover { background: #52ff94; }
        .result { background: rgba(8, 7, 7, 0.2); padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center; font-size: 18px; }
        h1 { text-align: center; color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
    <div class="container">
        <h1> Circle Radius Calculator</h1>
        <form method="post">
            <label>Enter Radius of Circle:</label>
            <input type="number" step="any" name="radius" placeholder="e.g., 5.0" required autofocus>
            <input type="submit" value="Calculate Area & Radius">
        </form>

        <?php
        if ($_POST) {
            // Define PI constant using pi()
            define('PI', pi());
            
            // Get radius from form
            $radius_input = (float)$_POST['radius'];
            
            // Compute area of circle: A = π * r²
            $area = PI * pow($radius_input, 2);
            
            // Compute radius using formula: radius = √(area / π)
            $computed_radius = sqrt($area / PI);
            
            // Round radius to 2 decimal places
            $rounded_radius = round($computed_radius, 2);
        ?>
            <div class="result">
                <h3> Results:</h3>
                <p><strong>Input Radius:</strong> <?php echo $radius_input; ?></p>
                <p><strong>Area of Circle:</strong> <?php echo round($area, 2); ?> square units</p>
                <p><strong>Computed Radius:</strong> <?php echo $rounded_radius; ?> units</p>
            </div>
        <?php } ?>
    </div>
</body>
</html>