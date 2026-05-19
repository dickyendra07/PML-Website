#!/bin/bash

OPTION="$1"

if [ -z "$OPTION" ]; then
  echo "Usage: ./scripts/use-hero-option.sh 1|2|3"
  exit 1
fi

SOURCE="resources/views/sections/home/hero-option-${OPTION}.blade.php"
TARGET="resources/views/sections/home/hero.blade.php"

if [ ! -f "$SOURCE" ]; then
  echo "Hero option not found: $SOURCE"
  exit 1
fi

cp "$SOURCE" "$TARGET"

php artisan optimize:clear

echo "Hero option ${OPTION} is now active."
echo "Open: http://pml-website.test"
