ip a add 192.168.12.1/24 dev eth0
ip link set up dev eth0
ip route add 192.168.0.0/16 dev eth0
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.1/24 dev eth1.12
apt-get update
apt install bind9
apt install iptables
cat named.conf.local > /etc/bind/named.conf.local
wget https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints --output-document=/usr/share/dns/root.hints
cat named.conf.options > /etc/bind/named.conf.options
cat db.pol > /etc/bind/db.pol
dhclient -v eth1.12
systemctl restart bind9
journalctl -u named -f