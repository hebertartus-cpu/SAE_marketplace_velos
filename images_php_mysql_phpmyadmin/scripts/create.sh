podman login docker.io && podman compose up --detach \
&& ./scripts/push.sh \
&& podman exec -it php bash -c '
cd codeigniter \
&& php spark migrate \
&& php spark db:seed UserSeeder \
&& php spark db:seed ProductSeeder'