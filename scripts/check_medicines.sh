#!/bin/bash

echo "=================================="
echo " SMART MEDICINE STOCK CHECKER"
echo "=================================="

sudo mysql -N -e "
SELECT CONCAT(medicine_name, '|', quantity)
FROM medicine_db.medicines;
" | while IFS='|' read -r name quantity
do
    if [ "$quantity" -le 10 ]; then
        echo "LOW STOCK ALERT: $name has only $quantity units."
    else
        echo "NORMAL STOCK: $name has $quantity units."
    fi
done
