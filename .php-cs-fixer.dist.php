<?php

$header = <<<EOF

   ___       ___    ___     ______
  / _ \_  __/ _ \  / _ )___/_  __/
 / ___/ |/ / ___/ / _  / _ \/ /   
/_/   |___/_/    /____/\___/_/    
                                  

EOF;

$config = new Amp\CodeStyle\Config($header);
$config->getFinder()->in('src');

$cacheDir = getenv('TRAVIS') ? getenv('HOME') . '/.php-cs-fixer' : __DIR__;

$config->setCacheFile($cacheDir . '/.php_cs.cache');

return $config;