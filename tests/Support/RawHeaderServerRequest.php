<?php

declare(strict_types=1);

namespace Rasuvaeff\Yii3CorrelationId\Tests\Support;

use Nyholm\Psr7\ServerRequest;

/**
 * Hands one header value to the reader exactly as given. How strictly a header
 * value is validated differs between PSR-7 implementations and their versions
 * (nyholm/psr7 1.8.3 refuses a trailing line feed that 1.8.0 lets through), so
 * the middleware's own guards are tested without relying on either.
 */
final class RawHeaderServerRequest extends ServerRequest
{
    public function __construct(
        private readonly string $headerName,
        private readonly string $rawValue,
    ) {
        parent::__construct('GET', '/');
    }

    #[\Override]
    public function getHeaderLine($header): string
    {
        return strcasecmp($header, $this->headerName) === 0
            ? $this->rawValue
            : parent::getHeaderLine($header);
    }
}
