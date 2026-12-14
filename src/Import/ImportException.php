<?php

declare(strict_types=1);

namespace App\Import;

use RuntimeException;

/**
 * The file cannot be imported at all; the message is shown to the administrator.
 */
final class ImportException extends RuntimeException
{
}
