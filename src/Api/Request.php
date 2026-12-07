<?php
/*--------------------------------------------------------+
| SYSTOPIA CiviProxy                                      |
|  a simple proxy solution for external access to CiviCRM |
| Copyright (C) 2015-2021 SYSTOPIA                        |
| Author: Jaap Jansma (jaap.jansma@civicoop.org           |
| http://www.systopia.de/                                 |
+---------------------------------------------------------*/

namespace Systopia\CiviProxy\Api;

class Request {

  public array $query;

  public array $request = [];

  public array $files = [];

  public array $server = [];

  public array $headers = [];

  public array $cookies = [];

  public static function create(): Request {
    $request = new Request($_GET, $_POST, $_FILES, $_SERVER, $_COOKIE, getallheaders());
    return $request;
  }

  public function __construct(array $query, array $request = [], array $files = [], array $server = [], array $cookies = [], array $headers = []) {
    $this->query = $query;
    $this->request = $request;
    $this->files = $files;
    $this->server = $server;
    $this->cookies = $cookies;
    $this->headers = $headers;
  }

  public function get(string $key): mixed {
    if (array_key_exists($key, $this->query)) {
      return $this->query[$key];
    }
    if (array_key_exists($key, $this->request)) {
      return $this->request[$key];
    }
    return NULL;
  }

  public function getHeader(string $header): mixed {
    if (array_key_exists($header, $this->headers)) {
      return $this->headers[$header];
    }
    return NULL;
  }

  public function hasParameter(string $key): bool {
    if (array_key_exists($key, $this->query)) {
      return TRUE;
    }
    if (array_key_exists($key, $this->request)) {
      return TRUE;
    }
    return FALSE;
  }

}
