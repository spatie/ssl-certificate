<?php

namespace Spatie\SslCertificate;

use Spatie\SslCertificate\Exceptions\InvalidUrl;

class Url
{
    protected string $url;

    protected array $parsedUrl;

    public function __construct(string $url)
    {
        if (! starts_with($url, ['http://', 'https://', 'ssl://'])) {
            $url = "https://{$url}";
        }

        if (! $this->isValidUrl($url)) {
            throw InvalidUrl::couldNotValidate($url);
        }

        $this->url = $url;

        $this->parsedUrl = parse_url($url);

        if (! isset($this->parsedUrl['host'])) {
            throw InvalidUrl::couldNotDetermineHost($this->url);
        }

        // Convert only the host name: passing the whole url to idn_to_ascii()
        // turns "https://bücher.de" into a different, wrong host.
        if (function_exists('idn_to_ascii')) {
            $asciiHost = idn_to_ascii($this->parsedUrl['host'], IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);

            if ($asciiHost !== false) {
                $this->parsedUrl['host'] = $asciiHost;
            }
        }
    }

    public function isValidUrl(string $url): bool
    {
        return parse_url($url, PHP_URL_HOST) !== false;
    }

    public function getHostName(): string
    {
        return $this->parsedUrl['host'];
    }

    public function getPort(): int
    {
        return $this->parsedUrl['port'] ?? 443;
    }
}
