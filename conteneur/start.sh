podman build -t test:1 .
podman run -d -p 8080:80 --name apache test:1
