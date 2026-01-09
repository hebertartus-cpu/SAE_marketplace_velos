ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.12/24 dev eth1.12
ip r a default via 10.0.12.1 dev eth1.12