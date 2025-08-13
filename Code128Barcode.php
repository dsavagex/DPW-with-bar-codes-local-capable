<?php

class Dimensions {
    private $width;
    private $height;

    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth() {
        return $this->width;
    }

    public function getHeight() {
        return $this->height;
    }
}

class Code128Barcode
{

    /**
     * Defines the starting base for Code 128 A, B, C. Formatted as numerical representations of "B S B S B S",
     * where B is the number of lines and S is the number of spaces
     */
    const CODES = array(
        212222, 222122, 222221, 121223, 121322, 131222, 122213, 122312, 132212, 221213,
        221312, 231212, 112232, 122132, 122231, 113222, 123122, 123221, 223211, 221132,
        221231, 213212, 223112, 312131, 311222, 321122, 321221, 312212, 322112, 322211,
        212123, 212321, 232121, 111323, 131123, 131321, 112313, 132113, 132311, 211313,
        231113, 231311, 112133, 112331, 132131, 113123, 113321, 133121, 313121, 211331,
        231131, 213113, 213311, 213131, 311123, 311321, 331121, 312113, 312311, 332111,
        314111, 221411, 431111, 111224, 111422, 121124, 121421, 141122, 141221, 112214,
        112412, 122114, 122411, 142112, 142211, 241211, 221114, 413111, 241112, 134111,
        111242, 121142, 121241, 114212, 124112, 124211, 411212, 421112, 421211, 212141,
        214121, 412121, 111143, 111341, 131141, 114113, 114311, 411113, 411311, 113141,
        114131, 311141, 411131, 211412, 211214, 211232, 23311120
    );

    const CODE128A_START_BASE = 103;
    const CODE128B_START_BASE = 103;
    const CODE128C_START_BASE = 103;
    const STOP = 106;

    /**
     * Generates a barcode image from the specified alpha-numeric code
     *
     * @param string $code - the code to translate
     * @param int $density - the density of the spaces and lines
     * @return resource
     */
public static function generate(string $code, int $density = 1)
{
    $density = (int)$density;

    // Fix: pass correct arg order to getDimensions
    $dimensions = self::getDimensions($density, $code);

    // Create the image
    $image = imagecreatetruecolor($dimensions->getWidth() * .5 , $dimensions->getHeight());

    if (!$image) {
        throw new Exception("Failed to create barcode image resource.");
    }

    imagefill($image, 0, 0, self::getWhiteColor($image));
    imagesetthickness($image, $density);

    $checksum = self::CODE128B_START_BASE;
    $encoding = array(self::CODES[self::CODE128B_START_BASE]);

    for ($i = 0; $i < strlen($code); $i++) {
        $checksum += (ord($code[$i]) - 32) * ($i + 1);
        $encoding[] = self::CODES[ord($code[$i]) - 32];
    }

    $encoding[] = self::CODES[$checksum % 103];
    $encoding[] = self::CODES[self::STOP];

    $enc_str = implode($encoding);

    for ($i = 0, $x = 0, $inc = round(($density / 72) * 100); $i < strlen($enc_str); $i++) {
        $val = intval($enc_str[$i]);
        if ($i % 2 === 0) {
            $black = self::getBlackColor($image);
            for ($n = 0; $n < $val; $n++, $x += $inc) {
                imageline($image, $x, 0, $x, $dimensions->getHeight(), $black);
            }
        } else {
            $x += $val * $inc;
        }
    }

    return $image;
}

    /**
     * @param $density
     * @param $code
     * @return Dimensions
     */
    private static function getDimensions($density, $code): Dimensions
    {

        // Get the width and height of the barcode
        // Determine the height of the barcode, which is >= .5 inches

        $width = (((11 * strlen($code)) + 35) * ($density / 72)); // density/72 determines bar width at image DPI of 72
        $height = ($width * .15 > .7) ? $width * .15 : .7;

        return new Dimensions(round($width * 72), ($height * 72));

    }

    /**
     * Gets the color white
     *
     * @param $image resource
     * @return int
     */
    private static function getWhiteColor($image)
    {
        return imagecolorallocate($image, 255, 255, 255);
    }

    /**
     * Gets the color black
     *
     * @param $image resource
     * @return int
     */
    private static function getBlackColor($image)
    {
        return imagecolorallocate($image, 0, 0, 0);
    }

}