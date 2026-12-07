sudo apt install apache2 apache2-utils openssl
sudo mkdir -p /var/www/granada/admin
echo "Granada" | sudo tee /var/www/granada/index.html
echo "Admin" | sudo tee /var/www/granada/admin/index.html
sudo chown -R www-data:www-data /var/www/granada && sudo chmod -R 755 /var/www/granada
# Certificado autofirmado (Common Name = granada.cadena.com)
sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout /etc/ssl/private/granada.key -out /etc/ssl/certs/granada.crt
# Usuario para /admin (-c solo la primera vez: crea el fichero)
sudo htpasswd -c /etc/apache2/lista_de_usuarios admin_granada
sudo a2enmod ssl auth_basic authn_file authz_user
# -> copiar granada.conf en /etc/apache2/sites-available/granada.conf
grep "Listen 443" /etc/apache2/ports.conf
sudo a2ensite granada.conf && sudo apachectl configtest && sudo systemctl reload apache2
curl -kI http://granada.cadena.com                          # 301
curl -k https://granada.cadena.com/admin/                    # 401
curl -k -u admin_granada https://granada.cadena.com/admin/   # 200 (desde 192.168.200.x)
tail -f /var/log/apache2/granada_error.log
