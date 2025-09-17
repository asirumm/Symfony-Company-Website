<?php

namespace App\Logging;

use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;
use Symfony\Component\HttpFoundation\RequestStack;

// https://symfony.com/doc/current/logging/processors.html
// menambah data pada saat log keluar
class UserActionProcessor implements ProcessorInterface
{
    private ?RequestStack $requestStack;

    public function __construct(?RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }
    public function __invoke(LogRecord $record)
    {
        if ($this->requestStack->getMainRequest() != null){

            $ip   = $this->requestStack->getMainRequest()->getClientIp();
            $uri  = $this->requestStack->getMainRequest()->getUri();
            $host = $this->requestStack->getMainRequest()->headers->get("User-Agent");
            $id   = uniqid("req_");

            $concat = "ip:{$ip} id:{$id} host:{$host} uri: {$uri}";

            $record->extra['detail']= $concat;
        }
        return $record;
    }
}
