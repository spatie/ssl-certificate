<?php

use Spatie\SslCertificate\Exceptions\InvalidUrl;
use Spatie\SslCertificate\Url;

it('can determine a host name', function () {
    $url = new Url('https://spatie.be/opensource');

    expect($url->getHostName())->toEqual('spatie.be');
});

it('can determine a host name when not specifying a protocol', function () {
    $url = new Url('spatie.be');

    expect($url->getHostName())->toEqual('spatie.be');
});

it('throws an exception when creating an url from an empty string')
    ->defer(fn () => new Url(''))
    ->throws(InvalidUrl::class);

it('can assume a default port when not explicitly defined', function () {
    $url = new Url('spatie.be');

    expect($url->getPort())->toEqual(443);
});

it('can retrieve the custom port when defined', function () {
    $url = new Url('https://spatie.be:12345');

    expect($url->getPort())->toEqual(12345);
});

it('can parse really long paths', function () {
    $url = new Url('https://random.host/this-is-a-very/and-i-mean-very/long-path/to-work/with/and-somehow/the-idna-functions-in-php/are-limited-to/61-chars/yes?really=true&ohmy');

    expect($url->getHostName())->toEqual('random.host');
});

it('converts an internationalized host name to its ascii form', function (string $input, string $hostName, int $port) {
    $url = new Url($input);

    expect($url->getHostName())->toEqual($hostName)
        ->and($url->getPort())->toEqual($port);
})->with([
    ['bücher.de', 'xn--bcher-kva.de', 443],
    ['https://münchen.de/path', 'xn--mnchen-3ya.de', 443],
    ['https://user:password@BÜCHER.de:8443/über?next=münchen.de', 'xn--bcher-kva.de', 8443],
    ['ssl://bücher.de:9443/'.str_repeat('path/', 20), 'xn--bcher-kva.de', 9443],
    ['https://xn--bcher-kva.de', 'xn--bcher-kva.de', 443],
]);

it('preserves an ipv6 host', function () {
    $url = new Url('https://[2001:db8::1]:8443/path');

    expect($url->getHostName())->toEqual('[2001:db8::1]')
        ->and($url->getPort())->toEqual(8443);
});

it('preserves long domain labels even when idn conversion fails', function (int $length) {
    $hostName = str_repeat('a', $length).'.example.com';

    expect((new Url($hostName))->getHostName())->toEqual($hostName);
})->with([63, 64]);

it('normalizes the host name of a long url', function () {
    $url = new Url('https://WWW.Spatie.be/blog/2026/12/02/a-fairly-long-article-slug-here');

    expect($url->getHostName())->toEqual('www.spatie.be');
});
