<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Support;

final class File
{
    public static function has(string $path): bool
    {
        return is_file($path) || is_file(Utility::basePath($path));
    }
}
