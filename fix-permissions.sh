#!/bin/sh
# set -eu

# HOST_USER="$(id -un)"
# HOST_GROUP="$(id -gn)"
# WWW_DATA_UID="$(docker compose exec -T -u www-data wordpress id -u 2>/dev/null || printf '33')"

# sudo -A usermod -aG www-data "$HOST_USER"
# sudo -A chown -R "$WWW_DATA_UID:$HOST_GROUP" ./wordpress/
# sudo -A chown -R "$HOST_USER":www-data ./wordpress/wp-content/themes/nimsb/acf-json
# sudo -A find ./wordpress/ -type d -exec chmod 2775 {} +
# sudo -A find ./wordpress/ -type f -exec chmod 664 {} +

sudo chown -R www-data:lcscou ./wordpress/
sudo find ./wordpress/ -type d -exec chmod 775 {} \;
sudo find ./wordpress/ -type f -exec chmod 664 {} \;