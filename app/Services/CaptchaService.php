<?php

namespace App\Services;

use Illuminate\Http\Response;

class CaptchaService
{
    /**
     * Session key used for storing the captcha code
     */
    public const SESSION_KEY = 'login_captcha_code';

    /**
     * Generate a new 6-character captcha code guaranteed to contain
     * Capital letters, small letters, and digits, and store it in session
     */
    public static function generateCode(): string
    {
        // Character sets omitting easily confused symbols (O/0, I/l/1)
        $upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower = 'abcdefghjkmnpqrstuvwxyz';
        $digits = '23456789';

        // Guarantee at least two uppercase, two lowercase, and two digits
        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
        ];

        // Fisher-Yates cryptographically secure shuffle
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            $temp = $chars[$i];
            $chars[$i] = $chars[$j];
            $chars[$j] = $temp;
        }

        $code = implode('', $chars);

        session([self::SESSION_KEY => $code]);

        return $code;
    }

    /**
     * Validate the submitted captcha code against the session
     * Codes are strictly case-sensitive and single-use to prevent replay attacks.
     */
    public static function verify(?string $input): bool
    {
        $sessionCode = session(self::SESSION_KEY);

        // Invalidate current code immediately upon verification attempt
        session()->forget(self::SESSION_KEY);

        if (empty($sessionCode) || empty($input)) {
            return false;
        }

        // Strictly case-sensitive comparison
        return hash_equals(trim($sessionCode), trim($input));
    }

    /**
     * Return phonetic audio phrase for the current session's captcha
     */
    public static function getAudioPhrase(): string
    {
        $code = session(self::SESSION_KEY);
        if (empty($code)) {
            $code = self::generateCode();
        }

        $parts = [];
        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $char = $code[$i];
            if (ctype_upper($char)) {
                $parts[] = 'Capital ' . $char;
            } elseif (ctype_lower($char)) {
                $parts[] = 'Small ' . $char;
            } elseif (ctype_digit($char)) {
                $parts[] = 'Number ' . $char;
            } else {
                $parts[] = $char;
            }
        }

        return implode('. ', $parts) . '.';
    }

    /**
     * Render the visual Captcha image response with anti-OCR noise
     */
    public static function renderImage(): Response
    {
        $code = self::generateCode();

        $width = 180;
        $height = 48;
        $image = imagecreatetruecolor($width, $height);

        // Background: clean light slate/off-white
        $bgColor = imagecolorallocate($image, 246, 248, 251);
        imagefill($image, 0, 0, $bgColor);

        // 1. Subtle background security grid lines
        for ($i = 0; $i < 8; $i++) {
            $lineColor = imagecolorallocate($image, random_int(200, 230), random_int(205, 235), random_int(215, 240));
            imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $lineColor);
        }

        // 2. Background noise dots
        for ($i = 0; $i < 100; $i++) {
            $dotColor = imagecolorallocate($image, random_int(185, 225), random_int(185, 225), random_int(195, 230));
            imagesetpixel($image, random_int(0, $width), random_int(0, $height), $dotColor);
        }

        // Character text colors (dark, authoritative palette for clear human contrast)
        $colors = [
            imagecolorallocate($image, 16, 42, 84),    // Navy Blue
            imagecolorallocate($image, 140, 24, 28),   // Deep Maroon
            imagecolorallocate($image, 160, 68, 0),    // Dark Saffron
            imagecolorallocate($image, 18, 92, 52),    // Forest Green
            imagecolorallocate($image, 30, 41, 59),    // Slate Charcoal
            imagecolorallocate($image, 67, 36, 128),   // Deep Indigo
        ];

        $fontPath = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
        $useTtf = function_exists('imagettftext') && file_exists($fontPath);

        $codeLength = strlen($code);
        $spacing = (int) (($width - 26) / $codeLength);

        // 3. Render Characters
        for ($i = 0; $i < $codeLength; $i++) {
            $char = $code[$i];
            $color = $colors[$i % count($colors)];

            if ($useTtf) {
                $fontSize = random_int(18, 22);
                $angle = random_int(-15, 15);
                $x = 12 + ($i * $spacing) + random_int(-2, 2);
                $y = random_int(32, 36);
                imagettftext($image, $fontSize, $angle, $x, $y, $color, $fontPath, $char);
            } else {
                $x = 14 + ($i * $spacing);
                $y = random_int(14, 18);
                imagestring($image, 5, $x, $y, $char, $color);
                imagestring($image, 5, $x + 1, $y, $char, $color);
            }
        }

        // 4. Foreground Sine-Wave Interference Line (cuts across characters)
        $waveColor = imagecolorallocate($image, random_int(110, 160), random_int(110, 160), random_int(125, 175));
        $amplitude = random_int(5, 8);
        $freq = random_int(2, 3) * M_PI / $width;
        $yOffset = (int) ($height / 2 + random_int(-3, 3));
        for ($x = 0; $x < $width - 1; $x++) {
            $y1 = (int) ($yOffset + sin($x * $freq) * $amplitude);
            $y2 = (int) ($yOffset + sin(($x + 1) * $freq) * $amplitude);
            imageline($image, $x, $y1, $x + 1, $y2, $waveColor);
            imageline($image, $x, $y1 + 1, $x + 1, $y2 + 1, $waveColor);
        }

        // 5. Foreground Scratch Lines across characters
        for ($i = 0; $i < 5; $i++) {
            $strikeColor = imagecolorallocate($image, random_int(120, 165), random_int(120, 165), random_int(130, 175));
            imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $strikeColor);
        }

        // 6. Foreground Security Arcs
        for ($i = 0; $i < 3; $i++) {
            $arcColor = imagecolorallocate($image, random_int(130, 175), random_int(130, 175), random_int(140, 185));
            imagearc($image, random_int(15, $width - 15), random_int(10, $height - 10), random_int(20, 45), random_int(15, 30), 0, 360, $arcColor);
        }

        // 7. Foreground Noise Speckles (over characters)
        for ($i = 0; $i < 130; $i++) {
            $dotColor = imagecolorallocate($image, random_int(130, 185), random_int(130, 185), random_int(140, 195));
            imagesetpixel($image, random_int(0, $width), random_int(0, $height), $dotColor);
        }

        // Capture buffer
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);

        return response($imageData)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}
