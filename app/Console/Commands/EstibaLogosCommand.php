<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class EstibaLogosCommand extends Command
{
    protected $signature = 'estiba:logos {--tolerance=40}';

    protected $description = 'Hapus latar putih logo JPEG/PNG di public/images menjadi PNG transparan';

    public function handle(): int
    {
        $tol = (int) $this->option('tolerance');

        foreach (['logo-smpn3batu', 'logo-um-mengajar', 'logo-um'] as $name) {
            $src = collect(['jpg', 'png'])->map(fn ($e) => public_path("images/{$name}.{$e}"))->first(fn ($p) => is_file($p));
            if (! $src) {
                continue;
            }

            $im = imagecreatefromstring((string) file_get_contents($src));
            [$w, $h] = [imagesx($im), imagesy($im)];
            $out = imagecreatetruecolor($w, $h);
            imagealphablending($out, false);
            imagesavealpha($out, true);
            imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));

            $seen = new \SplFixedArray($w * $h);
            $stack = [];
            foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]] as $p) {
                $stack[] = $p;
            }

            $isBg = function ($x, $y) use ($im, $tol) {
                $c = imagecolorat($im, $x, $y);
                $a = ($c >> 24) & 0x7F;
                if ($a > 100) {
                    return true;
                }

                return min(($c >> 16) & 255, ($c >> 8) & 255, $c & 255) >= 255 - $tol;
            };

            while ($stack) {
                [$x, $y] = array_pop($stack);
                if ($x < 0 || $y < 0 || $x >= $w || $y >= $h || $seen[$y * $w + $x]) {
                    continue;
                }
                $seen[$y * $w + $x] = 1;
                if (! $isBg($x, $y)) {
                    continue;
                }
                array_push($stack, [$x + 1, $y], [$x - 1, $y], [$x, $y + 1], [$x, $y - 1]);
            }

            for ($y = 0; $y < $h; $y++) {
                for ($x = 0; $x < $w; $x++) {
                    if ($seen[$y * $w + $x] && $isBg($x, $y)) {
                        continue;
                    }
                    imagesetpixel($out, $x, $y, imagecolorat($im, $x, $y) & 0x00FFFFFF);
                }
            }

            $dest = public_path("images/{$name}.png");
            imagepng($out, $dest, 9);
            if ($src !== $dest) {
                unlink($src);
            }
            $this->info("{$name}.png transparan ({$w}x{$h})");
        }

        return self::SUCCESS;
    }
}
