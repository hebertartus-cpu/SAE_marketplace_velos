# Rapport SAE réseau 

- *Alex BLANCHET*
- *Baptiste FENART*
- *Artus HEBERT*
- *paul GLOANNEC*

### Sommaire :

- [DNS](#dns)
- [VLAN](#vlan)
- [DHCP](#dhcp)
- [HTTP](#http)
- [Utilisation](#utilisation)

## DNS <a name="dns"></a>

```mermaid
graph TD;
	routeur ---|10.0.12.0| dns-2
```

### Sur `routeur` : 

Mise en place du réseau : 

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.1/24 dev eth1.12
```

Voir [VLAN](#vlan)

Mise à jours de serveur de nom dans `/etc/resolv.conf` : 

```bash
dhclient -v eth1.12
```

Mise à jours et installation de Bind9 : 

```bash
apt-get update
apt install bind9
```

Mise en place des différents fichiers de ocnfiguration : 

```bash
cat named.conf.local > /etc/bind/named.conf.local
wget https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints --output-document=/usr/share/dns/root.hints
cat named.conf.options > /etc/bind/named.conf.options
cat db.pol > /etc/bind/db.pol
```

Avec les fichiers suivants : 

- [*named.conf.local*](routeur/named.conf.local)
- [*root.hints*](https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints)
- [*named.conf.options*](routeur/named.conf.options)
- [*db.pol*](routeur/db.pol)

Redémarrage et affichage des potentielles erreurs :

```bash
systemctl restart bind9
journalctl -u named -f
```

### Sur `dns-2` (délégation) :

Mise en place du réseau : 

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.3/24 dev eth1.12
```

Voir [VLAN](#vlan)

Mise à jours de serveur de nom dans `/etc/resolv.conf` : 

```bash
dhclient -v eth1.12
```

Mise  à jours et installation de Bind9 : 

```bash
apt-get update
apt install bind9
```

Mise en place des différents fichiers de configuration :

```bash
cat named.conf.local > /etc/bind/named.conf.local
wget https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints --output-document=/usr/share/dns/root.hints
cat named.conf.options > /etc/bind/named.conf.options
cat db.delegation.pol > /etc/bind/db.delegation.pol
```

Avec les fichiers suivants : 

- [*named.conf.local*](dns-2/named.conf.local)
- [*root.hints*](https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints)
- [*named.conf.options*](dns-2/named.conf.options)
- [*db.delegation.pol*](dns-2/db.delegation.pol)

Redémarrage et affichage des potentielles erreurs :

```bash
systemctl restart bind9
journalctl -u named -f
```

## VLAN <a name="vlan"></a> 

Sur `10.0.12.0/24 eth1.12` :


```mermaid
graph TD;
    routeur[Routeur <br>10.0.12.1/24] --- dns-2[DNS-2 <br>10.0.12.3/24]
	serveur[Serveur <br>10.0.12.2/24] --- routeur
	interne[Interne <br>10.0.12.12/24] --- routeur
	dhcp[DHCP <br>10.0.12.4/24] --- routeur

```

### Sur `routeur` : 

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.1/24 dev eth1.12
```

### Sur `DNS-2` :

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.3/24 dev eth1.12
```

### Sur `serveur` :

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.2/24 dev eth1.12
```

### Sur `interne` :

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
```

voir [Utilisation](#utiliation)

### Sur `dhcp` :

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add 10.0.12.4/24 dev eth1.12
```

## DHCP <a name="dhcp"></a>

```mermaid
graph TD;
    routeur[Routeur <br>10.0.12.1/24] --- dns-2[DNS-2 <br>10.0.12.3/24]
	serveur[Serveur <br>10.0.12.2/24] --- routeur
	interne[Interne <br>10.0.12.12/24] --- routeur
	dhcp[DHCP <br>10.0.12.4/24] --- routeur

```

### Sur `dhcp` :

Mise à jours et installation de `isc-dhcp-server` :

```bash
apt-get update
apt install isc-dhcp-server
```

Configuration des différents fichiers :

``` bash
cat isc-dhcp-server > /etc/default/isc-dhcp-server
cat dhcpd.conf > /etc/dhcp/dhcpd.conf
```

Avec les fichiers suivants :

- [*isc-dhcp-server*](dhcp/isc-dhcp-server)
- [*dhcpd.conf*](dhcp/dhcpd.conf)

Redémarrage et affichage des éventuelles erreurs :

```bash
systemctl restart isc-dhcp-server
systemctl status isc-dhcp-server.service
```

### Sur `routeur` :

```bash
dhclient -v eth1.12
```

### Sur `interne`

```bash
dhclient -v eth1.12
```
voir [Utilisation](#utiliation)

### Sur `serveur`

```bash
dhclient -v eth1.12
```

### Sur `dns-2`

```bash
dhclient -v eth1.12
```

## HTTP <a name="http"></a>


1. **Activation et démarrage du service Apache :**

	```bash
	systemctl enable apache2
	systemctl start apache2
	systemctl status apache2
	```

2. **Configuaration du VirtualHost (INTERNE)**

	```bash
	nano /etc/apache2/sites-available/resolv.conf
	```

	puis y ajouter : 

	```bash
	<VirtualHost *:80>
		ServerName www.pol.com
		DocumentRoot /var/www/html/public

		<Directory /var/www/html>
		    Options Indexes FollowSymLinks
		    AllowOverride All
		    Require all granted
		</Directory>

		ErrorLog ${APACHE_LOG_DIR}/error.log
		CustomLog ${APACHE_LOG_DIR}/access.log combined
	</VirtualHost>
	```

	Configuration interface VLAN sur la machine INTERNE:

	```bash
	ip link add link eth1 name eth1.12 type vlan id 12
	ip link set up dev eth1.12
	ip a add 10.0.12.12/24 dev eth1.12
	```

3. **Configuration DNS associée:**

	Le serveur web est accessible via les noms DNS définis précédemment permet l’accès au site via :

	```bash
	http://www.pol.com
	```

	Mise en place du NAT sur le routeur:

	Redirection du port 8080 vers le port 80 de la machine INTERNE :

	```bash
	iptables -t nat -A PREROUTING -p tcp --dport 8080 -j DNAT --to-destination 10.0.12.12:80
	iptables -A FORWARD -p tcp -d 10.0.12.12 --dport 80 -j ACCEPT
	```

	Activation du routage IP :

	```bash
	echo 1 > /proc/sys/net/ipv4/ip_forward
	```

4. **Déploiement de l’application MVC:**

	Model : accès aux données via SQLite

	View : affichage HTML

	Controller : logique applicative

	index.php : point d’entrée de l’application

	Créer la structure de dossiers:

	```bash 
	mkdir -p /var/www/html/public /var/www/html/src/{Model,View,Controller} /var/www/html/data
	```

	Créer un fichier de test MVC:

	```bash
	nano /var/www/html/public/index.php
	```

	puis y ajouter: 

	```php
	<?php
	echo "<h1>Architecture MVC activée</h1>";
	try {
		$db = new PDO('sqlite:../data/database.db');
		echo "Connexion SQLite : OK";
	} catch(Exception $e) { echo "Erreur : " . $e->getMessage(); }
	?>
	```

	Les droits sont ajustés pour Apache :

	```bash
	chown -R www-data:www-data /var/www/html
	chmod -R 755 /var/www/html
	```


5. **Vérifications**

	Depuis INTERNE :

	```bash
	curl http://localhost
	```

	Depuis EXTERNE :

	```bash
	curl http://routeur.pol.com:8080
	```

	Ou via un navigateur web :

	```bash
	http://routeur.pol.com:8080
	```
	(Il y a une erreur de proxy lors des tests depuis EXTERNE et un navigateur que l'on arrive pas à résoudre) 

## Utilisation <a name="utilisation"></a>

1. **Lancer le fichier `start.sh`**

   ```bash
   ./start.sh
   ```

2. **Lancer la VM `interne`**
   
   ```bash
   vm-run interne
   ```

3. **Recuperer les fichiers du dossier `interne` sur la VM** <a name="procedure"></a>

    - Sur `interne` faire `ip a` et récuperer l'adresse ip de la VM

        ![addr_ip](img/addr_ip.png)

        ici `172.21.180.139`

    - Sur la SilverBlue :

        ```bash
        sftp root@addr_ip
        ```

        ici : 

        ```bash
        sftp root@172.21.180.139
        ```

        puis : 

        ```
        Connected to 172.21.180.139.
        sftp> put interne/* .
        ```
    
    - Sur `interne` :

        ```bash
        ./interne.sh
        ```

4. **Recuperer l'adresse MAC de `interne` sur `eth1.12` et modifier la configuration de dhcp**

    - faire `ip a` sur `interne` et récuperer l'adresse MAC pour l'interface `eth1.12`

        ![addr_mac](img/addr_mac.png)

        ici `7a:87:50:b9:11:e5`
    
    - modifier le fichier [dhcp/dhcpd.conf](dhcp/dhcpd.conf) à `hardware ethernet` mettre l'adresse mac de `interne`

5. **Lancer la VM `dhcp` avec son script**

    utiliser la même [procédure](#procedure) que pour `interne`

6. **Sur la machine INTERNE:**

```bash
apt-get update
apt-get install apache2 php php-sqlite3 sqlite3 -y
dhclient eth1.12
```
7. **Lancer toutes les autres VMs avec leur script**

    utiliser la même [procédure](#procedure) que pour `interne`

8. **Pour éteindre, executer le fichier `stop.sh`**
	
	```bash
	./stop.sh
	```