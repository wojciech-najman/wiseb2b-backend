#!/bin/bash

php bin/console doctrine:migrations:migrate --no-interaction

php bin/console app:sync-products
