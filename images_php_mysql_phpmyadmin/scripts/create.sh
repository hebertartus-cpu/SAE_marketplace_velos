podman compose down \
&& podman login docker.io \
&& podman compose up --detach \
&& ./scripts/push.sh \
&& until podman exec -i php php -r "\$m=new mysqli('mysql8','root','root','tp',3306); if(\$m->connect_error){exit(1);} else {exit(0);}" 2>/dev/null
do
  sleep 45
done

sleep 1
# Lancer migrations et seeders
podman exec -it php bash -c '
cd codeigniter \
&& php spark migrate:refresh \
&& php spark db:seed UserSeeder \
&& php spark db:seed ProductSeeder'
