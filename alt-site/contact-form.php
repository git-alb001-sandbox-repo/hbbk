<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fromEmail = "info@hbbk-bodensee.org";
    // Email recipient address.
    $to = "info@hbbk-bodensee.org";    
    $subject = "Neue Nachricht via hbbk-bodensee.org";

    // Collect and sanitize form inputs.
    $name    = strip_tags(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);
    $privacy = isset($_POST["privacy"]) ? "Ja" : "Nein";

    // Basic input validation.
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {        
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=1");
        exit;
    }

    // Cloudflare Turnstile secret key
    $turnstile_secret = '0x4AAAAAABdiY5fw0S42ML0m2ZSH3m2_INM';
    $turnstile_token = $_POST['cf-turnstile-response'] ?? ''; // The token from the Turnstile widget
    //Verify Turnstile token with Cloudflare
    $turnstile_verify_url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';    
    $post_fields          = "secret=$turnstile_secret&response=$turnstile_token";

    $ch = curl_init($turnstile_verify_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
    $turnstile_response = curl_exec($ch);

    $turnstile_result = json_decode($turnstile_response, true);

    // Check if the Turnstile verification succeeded
    if (!$turnstile_result['success']) {
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=1");
        exit;
    }

    // Construct the email message.
    $email_content  = "Name: $name\n";
    $email_content .= "Absender E-Mail Adresse: $email\n";
    $email_content .= "Datenschutzerklärung bestätigt: $privacy\n\n";
    $email_content .= "Nachricht:\n$message\n";

    // email headers.
    $headers = "From: " . mb_encode_mimeheader("hbbk Kontaktformular", "UTF-8") . " <$fromEmail>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n";

    // Send the email.  Check the return value of mail().
    if (mail($to, mb_encode_mimeheader($subject, "UTF-8"), $email_content, $headers)) {
        // Redirect with success status.
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?success=1");
        exit;
    } else {
        // Handle email sending failure (more specific error handling is better).
        error_log("Email sending failed for contact form submission."); // Log the error
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=2"); // Use a different error code
        exit;
    }
} else {    
    header("HTTP/1.1 400 Bad Request");
    echo "Invalid Request.";
    exit;
}
?>
