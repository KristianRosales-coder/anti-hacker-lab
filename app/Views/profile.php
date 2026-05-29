<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Anti-Hacker Lab Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; color: #333; }
        .container { max-width: 600px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input[type="text"] { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #007BFF; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .box { background: #eee; padding: 10px; border-left: 5px solid #007BFF; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>🛡️ The Anti-Hacker Lab Form</h2>

    <form action="<?= current_url() ?>" method="post">
        
        <?= csrf_field() ?>

        <label for="username"><b>Enter Vulnerable Content / Script Payloads:</b></label>
        <input type="text" id="username" name="username" placeholder="Type <b>John</b> or <script> scripts...">
        
        <button type="submit">Submit Secure Form</button>
    </form>

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ccc;">

    <h3>🔍 Output Rendering Results:</h3>
    
    <p><b>Raw Output (Vulnerable to XSS):</b></p>
    <div class="box"><?= $user_input ?? '<i>No data submitted yet</i>' ?></div>

    <p><b>Secured Output (Protected with esc()):</b></p>
    <div class="box"><?= isset($user_input) ? esc($user_input) : '<i>No data submitted yet</i>' ?></div>
</div>

</body>
</html>