ip a add 192.168.12.12/24 dev eth0
ip link set up dev eth0
ip r a default via 192.168.12.1 dev eth0
echo "nameserver 192.168.12.1" > /etc/resolv.conf
