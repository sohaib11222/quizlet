<?php
require_once __DIR__ . '/../config/mail_config.php';

// Send email using SMTP
function sendEmail($to, $subject, $body, $isHTML = true) {
    $config = require __DIR__ . '/../config/mail_config.php';
    
    // For Gmail, we need to use SMTP with proper authentication
    // Try SMTP first
    $smtpResult = sendEmailSMTP($to, $subject, $body, $isHTML, $config);
    
    // Log the result for debugging
    if (!$smtpResult['success']) {
        error_log("SMTP failed for $to: " . $smtpResult['message']);
    }
    
    return $smtpResult;
}

// Send email via SMTP
function sendEmailSMTP($to, $subject, $body, $isHTML, $config) {
    $smtp_host = $config['MAIL_HOST'];
    $smtp_port = $config['MAIL_PORT'];
    $smtp_user = $config['MAIL_USERNAME'];
    $smtp_pass = $config['MAIL_PASSWORD'];
    $smtp_secure = $config['MAIL_ENCRYPTION'] === 'tls' ? 'tls' : 'ssl';
    $from_email = $config['MAIL_FROM_ADDRESS'];
    $from_name = $config['MAIL_FROM_NAME'];
    
    // Create socket connection
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);
    
    // For TLS, connect without encryption first, then upgrade
    if ($smtp_secure === 'tls') {
        $socket = @stream_socket_client(
            $smtp_host . ':' . $smtp_port,
            $errno,
            $errstr,
            30,
            STREAM_CLIENT_CONNECT,
            $context
        );
    } else {
        $socket = @stream_socket_client(
            'ssl://' . $smtp_host . ':' . $smtp_port,
            $errno,
            $errstr,
            30,
            STREAM_CLIENT_CONNECT,
            $context
        );
    }
    
    if (!$socket) {
        return ['success' => false, 'message' => "SMTP connection failed: $errstr ($errno)"];
    }
    
    // Read server response
    $response = fgets($socket, 515);
    if (substr($response, 0, 3) != '220') {
        fclose($socket);
        return ['success' => false, 'message' => "SMTP server error: $response"];
    }
    
    // Send EHLO
    fputs($socket, "EHLO " . $smtp_host . "\r\n");
    $response = '';
    while ($line = fgets($socket, 515)) {
        $response .= $line;
        if (substr($line, 3, 1) == ' ') break;
    }
    
    // Start TLS if needed
    if ($smtp_secure === 'tls') {
        fputs($socket, "STARTTLS\r\n");
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) == '220') {
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($socket);
                return ['success' => false, 'message' => 'Failed to enable TLS encryption'];
            }
            fputs($socket, "EHLO " . $smtp_host . "\r\n");
            $response = '';
            while ($line = fgets($socket, 515)) {
                $response .= $line;
                if (substr($line, 3, 1) == ' ') break;
            }
        } else {
            fclose($socket);
            return ['success' => false, 'message' => 'STARTTLS not supported: ' . $response];
        }
    }
    
    // Authenticate
    fputs($socket, "AUTH LOGIN\r\n");
    $response = fgets($socket, 515);
    if (substr($response, 0, 3) != '334') {
        fclose($socket);
        return ['success' => false, 'message' => 'AUTH LOGIN failed: ' . trim($response)];
    }
    
    fputs($socket, base64_encode($smtp_user) . "\r\n");
    $response = fgets($socket, 515);
    if (substr($response, 0, 3) != '334') {
        fclose($socket);
        return ['success' => false, 'message' => 'Username authentication failed: ' . trim($response)];
    }
    
    fputs($socket, base64_encode($smtp_pass) . "\r\n");
    $response = fgets($socket, 515);
    
    if (substr($response, 0, 3) != '235') {
        fclose($socket);
        return ['success' => false, 'message' => 'SMTP authentication failed: ' . trim($response) . ' (Check if you are using an App Password for Gmail)'];
    }
    
    // Send email
    fputs($socket, "MAIL FROM: <$from_email>\r\n");
    $response = fgets($socket, 515);
    if (substr($response, 0, 3) != '250') {
        fclose($socket);
        return ['success' => false, 'message' => 'MAIL FROM failed: ' . trim($response)];
    }
    
    fputs($socket, "RCPT TO: <$to>\r\n");
    $response = fgets($socket, 515);
    if (substr($response, 0, 3) != '250' && substr($response, 0, 3) != '251') {
        fclose($socket);
        return ['success' => false, 'message' => 'RCPT TO failed: ' . trim($response)];
    }
    
    fputs($socket, "DATA\r\n");
    $response = fgets($socket, 515);
    if (substr($response, 0, 3) != '354') {
        fclose($socket);
        return ['success' => false, 'message' => 'DATA command failed: ' . trim($response)];
    }
    
    // Email headers
    $headers = "From: $from_name <$from_email>\r\n";
    $headers .= "To: <$to>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    if ($isHTML) {
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    } else {
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    }
    $headers .= "\r\n";
    
    fputs($socket, $headers . $body . "\r\n.\r\n");
    
    // Read response - might be multiple lines
    $response = '';
    while ($line = fgets($socket, 515)) {
        $response .= $line;
        if (substr($line, 3, 1) == ' ') break;
    }
    
    fputs($socket, "QUIT\r\n");
    fclose($socket);
    
    if (substr($response, 0, 3) == '250') {
        return ['success' => true, 'message' => 'Email sent successfully'];
    }
    
    return ['success' => false, 'message' => 'Failed to send email via SMTP. Server response: ' . trim($response)];
}

// Fallback to native mail function
function sendEmailNative($to, $subject, $body, $isHTML, $config) {
    $headers = [];
    $headers[] = "MIME-Version: 1.0";
    
    if ($isHTML) {
        $headers[] = "Content-type: text/html; charset=UTF-8";
    } else {
        $headers[] = "Content-type: text/plain; charset=UTF-8";
    }
    
    $headers[] = "From: " . $config['MAIL_FROM_NAME'] . " <" . $config['MAIL_FROM_ADDRESS'] . ">";
    $headers[] = "Reply-To: " . $config['MAIL_FROM_ADDRESS'];
    $headers[] = "X-Mailer: PHP/" . phpversion();
    
    $headers_string = implode("\r\n", $headers);
    
    $result = @mail($to, $subject, $body, $headers_string);
    
    if ($result) {
        return ['success' => true, 'message' => 'Email sent successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to send email'];
    }
}

// Function to send assignment emails to all students
function sendAssignmentEmailsToStudents($conn, $assignment, $shareLink) {
    // Get all students
    $students_query = "SELECT id, username, email FROM users WHERE role = 'student' AND email IS NOT NULL AND email != ''";
    $students_result = mysqli_query($conn, $students_query);
    
    $sent = 0;
    $failed = 0;
    $total_students = 0;
    
    if (!$students_result) {
        error_log("Failed to query students: " . mysqli_error($conn));
        return ['sent' => 0, 'failed' => 0, 'total_students' => 0, 'error' => 'Database query failed'];
    }
    
    $total_students = mysqli_num_rows($students_result);
    error_log("Found $total_students students to send emails to");
    
    if ($total_students > 0) {
        // Build join link
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $basePath = dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])));
        $joinLink = $protocol . "://" . $host . $basePath . "/view/admin/pages/join-activity.php?code=" . $shareLink;
        
        // Format join code with spaces
        $joinCode = strtoupper($shareLink);
        $joinCodeFormatted = implode(' ', str_split($joinCode));
        
        while ($student = mysqli_fetch_assoc($students_result)) {
            if (empty($student['email'])) {
                error_log("Skipping student {$student['username']} - no email address");
                $failed++;
                continue;
            }
            
            error_log("Attempting to send email to: {$student['email']}");
            
            $result = sendAssignmentEmail(
                $student['email'],
                $student['username'],
                $assignment['title'],
                $assignment['set_title'],
                $assignment['activity_type'],
                $assignment['due_at'],
                $joinLink,
                $joinCodeFormatted,
                $assignment['note'] ?? ''
            );
            
            if ($result['success']) {
                $sent++;
                error_log("Successfully sent email to: {$student['email']}");
            } else {
                $failed++;
                error_log("Failed to send email to {$student['email']}: {$result['message']}");
            }
            
            // Small delay to avoid rate limiting
            usleep(100000); // 0.1 second delay between emails
        }
    } else {
        error_log("No students found with email addresses");
    }
    
    return ['sent' => $sent, 'failed' => $failed, 'total_students' => $total_students];
}

// Send assignment notification email
function sendAssignmentEmail($studentEmail, $studentName, $assignmentTitle, $flashcardSetTitle, $activityType, $dueDate, $joinLink, $joinCode, $note = '') {
    $activityTypeLabels = [
        'learn' => 'Learn',
        'flashcards' => 'Flashcards',
        'test' => 'Test',
        'match' => 'Match'
    ];
    
    $activityTypeName = $activityTypeLabels[$activityType] ?? $activityType;
    $formattedDueDate = date('F j, Y \a\t g:i A', strtotime($dueDate));
    
    $subject = "New Assignment: " . $assignmentTitle;
    
    $body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #3b82f6; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; }
            .assignment-info { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #3b82f6; }
            .button { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
            .code-box { background: #1f2937; color: #60a5fa; padding: 15px; border-radius: 6px; text-align: center; font-size: 24px; letter-spacing: 5px; font-weight: bold; margin: 20px 0; }
            .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New Assignment Available!</h1>
            </div>
            <div class='content'>
                <p>Hello " . htmlspecialchars($studentName) . ",</p>
                
                <p>A new activity has been assigned to you:</p>
                
                <div class='assignment-info'>
                    <h2 style='margin-top: 0; color: #1f2937;'>" . htmlspecialchars($assignmentTitle) . "</h2>
                    <p><strong>Flashcard Set:</strong> " . htmlspecialchars($flashcardSetTitle) . "</p>
                    <p><strong>Activity Type:</strong> " . htmlspecialchars($activityTypeName) . "</p>
                    <p><strong>Due Date:</strong> " . htmlspecialchars($formattedDueDate) . "</p>
                </div>
                
                " . (!empty($note) ? "<p><strong>Note from instructor:</strong><br>" . nl2br(htmlspecialchars($note)) . "</p>" : "") . "
                
                <h3>Join the Activity</h3>
                <p>Click the button below to join the activity:</p>
                <a href='" . htmlspecialchars($joinLink) . "' class='button'>Join Activity</a>
                
                <p style='margin-top: 30px;'>Or use this code to join:</p>
                <div class='code-box'>" . htmlspecialchars($joinCode) . "</div>
                
                <p>You can access this activity until the due date.</p>
            </div>
            <div class='footer'>
                <p>This is an automated email from Quizyall. Please do not reply to this email.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($studentEmail, $subject, $body, true);
}
?>

