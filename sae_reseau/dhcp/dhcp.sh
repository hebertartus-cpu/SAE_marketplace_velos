ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.4/24 dev eth1.12
apt-get update
apt install isc-dhcp-server
cat isc-dhcp-server > /etc/default/isc-dhcp-server
cat dhcpd.conf > /etc/dhcp/dhcpd.conf
systemctl restart isc-dhcp-server
echo "fin du lancement de isc-dhcp-server"
echo "status de isc-dhcp-server"
systemctl status isc-dhcp-server.service