<?php

declare(strict_types=1);

use App\DTO\DatabaseConfig;

return new DatabaseConfig(
    host: '<hostName>',
    name: '<databaseName>',
    user: '<databaseUser>',
    password: '<databasePassword>',
);
