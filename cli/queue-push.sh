#!/bin/bash

while true
do
    php worker.php push

    echo "Worker crashed. Restarting in 2 seconds..."

    sleep 2
done