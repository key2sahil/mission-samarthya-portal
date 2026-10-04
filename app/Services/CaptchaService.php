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
     * Generate a new 5-character captcha code and store it in session
     */
    public static function generateCode(): string
    {
        // Alphanumeric characters omitting easily confused symbols (0, O, 1, I, L)
        $characters = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $charLength = strlen($characters);
        $code = '';

        for ($i = 0; $i < 5; $i++) {
            $code .= $characters[random_int(0, $charLength - 1)];
        }

        session([self::SESSION_KEY => $code]);

        return $code;
    }

    /**
     * Validate the submitted captcha code against the session
     * Codes are strictly single-use to prevent replay attacks.
     */
    public static function verify(?string $input): bool
    {
        $sessionCode = session(self::SESSION_KEY);

        // Invalidate current code immediately upon verification attempt
        session()->forget(self::SESSION_KEY);

        if (empty($sessionCode) || empty($input)) {
            return false;
        }

        return hash_equals(strtoupper(trim($sessionCode)), strtoupper(trim($input)));
    }

    /**
     * Render the visual Captcha image response
     */
    public static function renderImage(): Response
    {
        $code = self::generateCode();

        $width = 160;
        $height = 46;
        $image = imagecreatetruecolor($width, $height);

        // Background: clean light slate/off-white
        $bgColor = imagecolorallocate($image, 248, 250, 252);
        imagefill($image, 0, 0, $bgColor);

        // Add subtle background security grid / noise lines
        for ($i = 0; $i < 5; $i++) {
            $lineColor = imagecolorallocate($image, random_int(200, 230), random_int(210, 235), random_int(220, 245));
            imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $lineColor);
        }

        // Add security noise dots
        for ($i = 0; $i < 80; $i++) {
            $dotColor = imagecolorallocate($image, random_int(180, 220), random_int(180, 220), random_int(200, 230));
            imagesetpixel($image, random_int(0, $width), random_int(0, $height), $dotColor);
        }

        // Government palette text colors for characters
        $colors = [
            imagecolorallocate($image, 16, 42, 84),    // Official Navy
            imagecolorallocate($image, 27, 85, 164),   // Slate Blue
            imagecolorallocate($image, 184, 84, 0),    // Dark Saffron
            imagecolorallocate($image, 21, 115, 71),   // Forest Green
            imagecolorallocate($image, 30, 41, 59),    // Dark Slate
        ];

        $fontPath = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
        $useTtf = function_exists('imagettftext') && file_exists($fontPath);

        $codeLength = strlen($code);
        $spacing = (int) (($width - 24) / $codeLength);

        for ($i = 0; $i < $codeLength; $i++) {
            $char = $code[$i];
            $color = $colors[$i % count($colors)];

            if ($useTtf) {
                $fontSize = random_int(18, 21);
                $angle = random_int(-12, 12);
                $x = 14 + ($i * $spacing) + random_int(-2, 3);
                $y = random_int(31, 35);
                imagettftext($image, $fontSize, $angle, $x, $y, $color, $fontPath, $char);
            } else {
                $x = 16 + ($i * $spacing);
                $y = random_int(12, 16);
                // Draw bold bitmap character
                imagestring($image, 5, $x, $y, $char, $color);
                imagestring($image, 5, $x + 1, $y, $char, $color);
            }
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
