<?php

declare(strict_types=1);

use Framework\Http;

function dd(mixed $value)
{
  echo "<pre>";
  print_r($value);
  echo "</pre>";

  die();
}
