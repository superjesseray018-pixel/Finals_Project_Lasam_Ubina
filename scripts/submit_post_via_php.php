<?php
// submit_post_via_php.php
// Logs in and submits a multipart post with a sample image.
$base = 'http://127.0.0.1:8000';
$cookie = sys_get_temp_dir() . '/php_cookies.txt';
@unlink($cookie);

function curl_get($url, $cookie) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $res = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);
    return [$res, $info];
}

function curl_post($url, $fields, $cookie) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    $res = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);
    return [$res, $info];
}

// 1) GET login page to extract CSRF token
list($html, $info) = curl_get($base . '/login', $cookie);
if (!$html) { echo "Failed to fetch login page\n"; exit(1); }
$token = null;
if (preg_match('/name="_token" value="([^"]+)"/', $html, $m)) {
    $token = $m[1];
} elseif (preg_match('/<meta name="csrf-token" content="([^"]+)">/', $html, $m)) {
    $token = $m[1];
}
if (!$token) { echo "CSRF token not found\n"; exit(1); }

// 2) POST login
$loginFields = [
    'email' => 'tester@example.com',
    'password' => 'password',
    '_token' => $token
];
list($loginRes, $loginInfo) = curl_post($base . '/login', $loginFields, $cookie);
if ($loginInfo['http_code'] >= 400) { echo "Login failed: HTTP " . $loginInfo['http_code'] . "\n"; exit(1); }

// 3) GET create page to refresh token and ensure logged in
list($createHtml, $cinfo) = curl_get($base . '/posts/create', $cookie);
if ($cinfo['http_code'] >= 400) { echo "Failed to access create page: HTTP " . $cinfo['http_code'] . "\n"; }
// extract token again (may be same)
if (preg_match('/name="_token" value="([^"]+)"/', $createHtml, $m2)) {
    $token = $m2[1];
} elseif (preg_match('/<meta name="csrf-token" content="([^"]+)">/', $createHtml, $m2)) {
    $token = $m2[1];
}

// 4) POST to /posts with multipart file
$pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=';
$tmp = sys_get_temp_dir() . '/sample_upload.png';
file_put_contents($tmp, base64_decode($pngBase64));
$file = new CURLFile($tmp, 'image/png', basename($tmp));
$fields = [
    '_token' => $token,
    'title' => 'UI Automated Post',
    'content' => 'Created by automated PHP cURL test',
    'images[0]' => $file
];
list($postRes, $postInfo) = curl_post($base . '/posts', $fields, $cookie);
echo "POST HTTP: " . $postInfo['http_code'] . "\n";
if ($postInfo['redirect_url']) { echo "Redirected to: " . $postInfo['redirect_url'] . "\n"; }
// Save response for inspection
file_put_contents(__DIR__ . '/post_response.html', $postRes);

// 5) Fetch feed
list($feedHtml, $feedInfo) = curl_get($base . '/feed', $cookie);
file_put_contents(__DIR__ . '/feed_after_php_post.html', $feedHtml);

echo "Feed fetch HTTP: " . $feedInfo['http_code'] . "\n";
if ($postInfo['http_code'] >= 200 && $postInfo['http_code'] < 400) {
    echo "Post submission likely succeeded. See scripts/post_response.html and scripts/feed_after_php_post.html\n";
} else {
    echo "Post submission may have failed. Check scripts/post_response.html for details.\n";
}

?>