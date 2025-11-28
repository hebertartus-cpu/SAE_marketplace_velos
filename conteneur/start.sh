chown -R $USER:www-data ./data
chmod -R 755 ./data

podman build -t test:1 .
podman run -d -p 8080:80 -v ./data:/var/www/html --name apache test:1
