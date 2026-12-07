docker run -d --name tomcat-ud2 -p 8080:8080 tomcat:10.1
curl -I http://localhost:8080                       # 404: webapps vacía
docker cp sample.war tomcat-ud2:/usr/local/tomcat/webapps/
docker logs tomcat-ud2 | tail                       # "Deployment of web application archive ... sample.war"
curl http://localhost:8080/sample/hello
docker exec tomcat-ud2 cp -r /usr/local/tomcat/webapps.dist/manager /usr/local/tomcat/webapps/
docker cp tomcat-users.xml tomcat-ud2:/usr/local/tomcat/conf/tomcat-users.xml
docker cp context.xml tomcat-ud2:/usr/local/tomcat/webapps/manager/META-INF/context.xml
docker restart tomcat-ud2
# Navegador: http://localhost:8080/manager/html  (admin/admin) -> Parar, Arrancar, Recargar, Replegar, subir WAR
curl -u sadmin:sadmin "http://localhost:8080/manager/text/list"
curl -u sadmin:sadmin -T sample.war "http://localhost:8080/manager/text/deploy?path=/sample2&update=true"
docker exec tomcat-ud2 sh -c 'tail -n 5 /usr/local/tomcat/logs/localhost_access_log.*.txt'
