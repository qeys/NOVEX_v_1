<?php

declare(strict_types=1);

function customerNotificationSetting(string $name, string $default = ''): string
{
    $value = getenv($name);
    return $value === false ? $default : trim((string)$value);
}

function customerSmtpRead($connection): string
{
    $response = '';
    do {
        $line = fgets($connection, 515);
        if ($line === false) {
            throw new RuntimeException('The email server closed the connection unexpectedly.');
        }
        $response .= $line;
    } while (strlen($line) >= 4 && $line[3] === '-');

    return $response;
}

function customerSmtpExpect($connection, array $codes): string
{
    $response = customerSmtpRead($connection);
    $code = (int)substr($response, 0, 3);
    if (!in_array($code, $codes, true)) {
        throw new RuntimeException('The configured email server rejected the request.');
    }

    return $response;
}

function customerSmtpCommand($connection, string $command, array $codes): string
{
    if (fwrite($connection, $command . "\r\n") === false) {
        throw new RuntimeException('Could not write to the configured email server.');
    }
    return customerSmtpExpect($connection, $codes);
}

function sendCustomerEmail(string $recipient, string $subject, string $body): void
{
    $host = customerNotificationSetting('XISAABIYE_SMTP_HOST');
    $port = (int)customerNotificationSetting('XISAABIYE_SMTP_PORT', '587');
    $username = customerNotificationSetting('XISAABIYE_SMTP_USER');
    $password = customerNotificationSetting('XISAABIYE_SMTP_PASS');
    $sender = customerNotificationSetting('XISAABIYE_SMTP_FROM');
    $security = strtolower(customerNotificationSetting('XISAABIYE_SMTP_SECURITY', 'starttls'));

    if (
        $host === ''
        || $port < 1
        || $port > 65535
        || !filter_var($sender, FILTER_VALIDATE_EMAIL)
        || !filter_var($recipient, FILTER_VALIDATE_EMAIL)
        || !in_array($security, ['starttls', 'ssl', 'none'], true)
        || (($username === '') !== ($password === ''))
    ) {
        throw new RuntimeException('Email delivery is not configured. Set the XISAABIYE_SMTP_* environment variables.');
    }

    $target = ($security === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'peer_name' => $host,
        ],
    ]);
    $connection = @stream_socket_client(
        $target,
        $errorNumber,
        $errorMessage,
        10,
        STREAM_CLIENT_CONNECT,
        $context
    );
    if (!is_resource($connection)) {
        throw new RuntimeException('Could not connect to the configured email server.');
    }

    try {
        stream_set_timeout($connection, 10);
        customerSmtpExpect($connection, [220]);
        $hostname = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
        $hostname = preg_replace('/[^A-Za-z0-9.-]/', '', explode(':', $hostname)[0]) ?: 'localhost';
        customerSmtpCommand($connection, 'EHLO ' . $hostname, [250]);

        if ($security === 'starttls') {
            customerSmtpCommand($connection, 'STARTTLS', [220]);
            if (stream_socket_enable_crypto($connection, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) !== true) {
                throw new RuntimeException('Could not establish a secure email connection.');
            }
            customerSmtpCommand($connection, 'EHLO ' . $hostname, [250]);
        }

        if ($username !== '') {
            customerSmtpCommand($connection, 'AUTH LOGIN', [334]);
            customerSmtpCommand($connection, base64_encode($username), [334]);
            customerSmtpCommand($connection, base64_encode($password), [235]);
        }

        customerSmtpCommand($connection, 'MAIL FROM:<' . $sender . '>', [250]);
        customerSmtpCommand($connection, 'RCPT TO:<' . $recipient . '>', [250, 251]);
        customerSmtpCommand($connection, 'DATA', [354]);
        $safeSubject = preg_replace('/[\r\n]+/', ' ', $subject) ?? 'Xisaabiye account security';
        $message = implode("\r\n", [
            'From: Xisaabiye <' . $sender . '>',
            'To: <' . $recipient . '>',
            'Subject: ' . $safeSubject,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            '',
            preg_replace('/^\./m', '..', str_replace("\r\n", "\n", $body)) ?? $body,
            '',
            '.',
        ]);
        if (fwrite($connection, $message . "\r\n") === false) {
            throw new RuntimeException('Could not send the email message.');
        }
        customerSmtpExpect($connection, [250]);
        customerSmtpCommand($connection, 'QUIT', [221]);
    } finally {
        fclose($connection);
    }
}

function sendCustomerSms(string $phone, string $message): void
{
    $endpoint = customerNotificationSetting('XISAABIYE_SMS_URL');
    $token = customerNotificationSetting('XISAABIYE_SMS_TOKEN');
    if ($endpoint === '' || !filter_var($endpoint, FILTER_VALIDATE_URL)) {
        throw new RuntimeException('SMS delivery is not configured. Set XISAABIYE_SMS_URL and XISAABIYE_SMS_TOKEN.');
    }
    $scheme = strtolower((string)parse_url($endpoint, PHP_URL_SCHEME));
    $host = strtolower((string)parse_url($endpoint, PHP_URL_HOST));
    $isLocalDevelopment = in_array($host, ['127.0.0.1', 'localhost', '::1'], true);
    if ($scheme !== 'https' && !($scheme === 'http' && $isLocalDevelopment)) {
        throw new RuntimeException('The SMS endpoint must use HTTPS.');
    }
    if ($token === '') {
        throw new RuntimeException('SMS delivery is not configured. Set XISAABIYE_SMS_TOKEN.');
    }

    $headers = ['Content-Type: application/json', 'Accept: application/json'];
    if ($token !== '') {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    $handle = curl_init($endpoint);
    if ($handle === false) {
        throw new RuntimeException('The PHP cURL extension is required for SMS delivery.');
    }
    curl_setopt_array($handle, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(['to' => $phone, 'message' => $message], JSON_THROW_ON_ERROR),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $response = curl_exec($handle);
    $status = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    $error = curl_error($handle);
    curl_close($handle);
    if ($response === false || $status < 200 || $status >= 300) {
        error_log('Customer SMS provider request failed: HTTP ' . $status . ($error !== '' ? ' (' . $error . ')' : ''));
        throw new RuntimeException('The SMS provider could not deliver the message. Please try again later.');
    }
}
