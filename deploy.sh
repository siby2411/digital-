#!/bin/bash
chmod -R 755 /root/digital
echo "Déploiement terminé. Accédez à http://localhost:8000"
php -S 0.0.0.0:8000
