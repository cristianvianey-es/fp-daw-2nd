mkdir -p hola/WEB-INF hola/META-INF
echo '<html><body>Hola <%= new java.util.Date() %></body></html>' > hola/index.jsp
# -> copiar web.xml en hola/WEB-INF/ y context.xml en hola/META-INF/
jar cf hola.war -C hola .          # sin JDK:  cd hola && zip -r ../hola.war .
jar tf hola.war                    # lista el contenido
docker cp hola.war tomcat-ud2:/usr/local/tomcat/webapps/
docker restart tomcat-ud2
curl -I http://localhost:8080/hola/                 # 401
curl -u ejemplo:ejemplo http://localhost:8080/hola/ # 200
