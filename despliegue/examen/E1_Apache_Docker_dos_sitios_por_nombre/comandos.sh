docker run -d --name apache_server -p 80:80 httpd:2.4
docker exec -it apache_server bash
# --- dentro del contenedor (cwd = /usr/local/apache2) ---
mkdir -p htdocs/empresa1 htdocs/empresa2
echo "<h1>Empresa 1</h1>" > htdocs/empresa1/index.html
echo "<h1>Empresa 2</h1>" > htdocs/empresa2/index.html
cat > conf/extra/httpd-vhosts.conf <<'EOF'
<VirtualHost *:80>
    ServerName www.empresa1.com
    ServerAlias empresa1.com
    DocumentRoot "/usr/local/apache2/htdocs/empresa1"
    <Directory "/usr/local/apache2/htdocs/empresa1">
        Options -Indexes
        Require all granted
    </Directory>
    ErrorLog logs/empresa1_error.log
    CustomLog logs/empresa1_access.log common
</VirtualHost>
<VirtualHost *:80>
    ServerName www.empresa2.com
    DocumentRoot "/usr/local/apache2/htdocs/empresa2"
</VirtualHost>
EOF
echo "Include conf/extra/httpd-vhosts.conf" >> conf/httpd.conf
apachectl configtest && apachectl restart
exit
# --- en el anfitrión ---
# hosts:  127.0.0.1 www.empresa1.com empresa1.com www.empresa2.com
curl -H "Host: empresa1.com" http://localhost
curl -H "Host: www.empresa2.com" http://localhost
