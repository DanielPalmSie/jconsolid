#!/usr/bin/env bash
set -e
chmod 775 -v bootstrap/cache/
chmod 775 -v storage/
chmod 775 -v storage/app/
chmod 775 -v storage/app/public/
chmod 775 -v storage/framework/
chmod 775 -v storage/framework/cache/
chmod 775 -v storage/framework/cache/data/
chmod 775 -v storage/framework/sessions/
chmod 775 -v storage/framework/testing/
chmod 775 -v storage/framework/views/
chmod 775 -v storage/logs/
chown www-data -R bootstrap/cache/ storage/
