sudo a2enmod proxy proxy_http
# -> añadir proxy.conf dentro de <VirtualHost *:80> en /etc/apache2/sites-available/000-default.conf
# -> en el server.xml de Tomcat (instalación nativa):
#    <Connector address="127.0.0.1" port="8080" protocol="HTTP/1.1" connectionTimeout="20000" redirectPort="8443"/>
sudo apachectl configtest && sudo systemctl restart apache2 && sudo systemctl restart tomcat10
curl http://localhost/pedidos/        # responde Tomcat a través de Apache
curl http://localhost/index.html      # responde Apache

# ---- Variante con los dos en Docker ----
docker network create red
docker run -d --name tomcat-ud2 --network red tomcat:10.1
docker run -d --name apache_server --network red -p 80:80 httpd:2.4
# en httpd.conf descomentar: LoadModule proxy_module ... y LoadModule proxy_http_module ...
# y usar: ProxyPass "/pedidos" "http://tomcat-ud2:8080/pedidos"
