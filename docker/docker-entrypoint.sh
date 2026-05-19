#!/bin/sh

chown -R www-data:www-data storage

exec "$@"
