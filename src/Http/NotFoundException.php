<?php

declare(strict_types=1);

namespace App\Http;

use RuntimeException;

/**
 * Thrown when no route matches or a requested record does not exist; rendered as HTTP 404.
 */
final class NotFoundException extends RuntimeException
{
}
