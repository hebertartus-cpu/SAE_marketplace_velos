vm-add -d routeur
vm-add -d dns-2
vm-add -d serveur
vm-add -d interne
vm-add -d externe
vm-add -d dhcp
echo "#########################################################"
echo "# routeur -> 192.168.12.1/24 eth0; 10.0.12.1/24 eth1.12 #"
echo "# dns-2 -> 10.0.12.3/24 eth1.12                         #"
echo "# serveur -> 10.0.12.2/24 eth1.12                       #"
echo "# interne -> 10.0.12.12/24 eth1.12                      #"
echo "# externe -> 192.168.12.12/24 eth0                      #"
echo "# dchp -> 10.0.12.4/24 eth1.12                          #"
echo "#########################################################"
vm-ls

echo "-> lancer d'abord la VM interne avec son script"
echo "-> recuperer son adresse mac pour eth1.12"
echo "-> coller cette adresse dans dhcpd.conf -> hardware ethernet:"
echo "-> lancer toutes les autres VMs avec leur script"
echo "-> executer dhcpd -v eth1.12 sur interne"