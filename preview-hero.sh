#!/bin/bash

OPTION=$1

if [ -z "$OPTION" ]; then
  echo "Usage: ./preview-hero.sh 1|2|3"
  exit 1
fi

cp resources/views/sections/home/hero-option-$OPTION.blade.php resources/views/sections/home/hero.blade.php
php artisan optimize:clear

echo "Now previewing hero option $OPTION"
