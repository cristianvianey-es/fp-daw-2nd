docker compose up -d
docker exec sftp-ud3 chown 1001:100 /home/ana/web
sftp -P 2222 ana@localhost      # "yes" a la huella y luego la clave 1234
# sftp> pwd          ->  /   (enjaulada en /home/ana)
# sftp> cd ..        ->  sigue en /: no puede subir de nivel
# sftp> cd web
# sftp> lcd C:\sitio
# sftp> put index.html
# sftp> ls
# sftp> bye
curl http://localhost:8080       # se ve la página sin reiniciar nada

# ---- Variante ProFTPD (Debian) con usuarios virtuales ----
ftpasswd --passwd --name user-empresa1 --file /etc/passwd.usuarios.virtuales \
  --uid $(id -u ftp) --home /var/ftp/empresa1 --shell /bin/false
mkdir -p /var/ftp/empresa1 && chown ftp /var/ftp/empresa1
/etc/init.d/proftpd restart
ufw allow 21/tcp && ufw allow 49152:49200/tcp
ftp 192.168.200.250       # user-empresa1 -> put index.html; cd .. no sale de su carpeta
