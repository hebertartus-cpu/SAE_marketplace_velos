ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12