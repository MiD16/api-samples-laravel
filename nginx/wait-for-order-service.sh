#!/bin/sh
# wait-for-order-service.sh

set -e

host="order-service"
port=9000

echo "Waiting for $host:$port to be ready..."
while ! nc -z $host $port; do
  sleep 0.5
done

echo "$host:$port is ready, starting nginx..."
exec nginx -g "daemon off;"