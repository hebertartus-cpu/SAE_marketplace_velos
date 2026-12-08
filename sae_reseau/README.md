# 🌐 SAÉ Réseau — DNS, VLAN, DHCP et HTTP

Mise en place d'un petit réseau virtuel composé de plusieurs machines virtuelles (VM) : un routeur, deux serveurs DNS, un serveur DHCP et une machine hébergeant un site web (Apache, PHP, SQLite).

> Partie réseau de la SAÉ semestre 3 (BUT, université de Nantes).
> Auteurs : Alex BLANCHET, Baptiste FENART, Artus HEBERT, Paul GLOANNEC.

## 📑 Sommaire

- [Présentation](#présentation)
- [Architecture du réseau](#architecture-du-réseau)
- [Utilisation](#utilisation)
- [Configuration détaillée](#configuration-détaillée)
  - [VLAN](#vlan)
  - [DNS](#dns)
  - [DHCP](#dhcp)
  - [HTTP](#http)
- [Problème connu](#problème-connu)

---

## 📖 Présentation

L'objectif est de construire, avec des VM, une infrastructure réseau complète où les machines communiquent dans un VLAN dédié et où un site web est accessible par son nom de domaine.

| Service | Rôle | Machine |
|---------|------|---------|
| **VLAN** | Isoler le trafic dans le VLAN 12 (`10.0.12.0/24`) | toutes |
| **DNS** (Bind9) | Résoudre les noms de la zone `pol` et déléguer une sous-zone | `routeur`, `dns-2` |
| **DHCP** (isc-dhcp-server) | Distribuer les adresses IP automatiquement | `dhcp` |
| **HTTP** (Apache) | Héberger une application web en architecture MVC (PHP et SQLite) | `interne` |
| **NAT** (iptables) | Rediriger le port 8080 du routeur vers le site | `routeur` |

## 🗺️ Architecture du réseau

Toutes les machines sont sur le VLAN 12 (interface `eth1.12`, réseau `10.0.12.0/24`).

```mermaid
graph TD;
    routeur[Routeur <br>10.0.12.1/24] --- dns-2[DNS-2 <br>10.0.12.3/24]
    serveur[Serveur <br>10.0.12.2/24] --- routeur
    interne[Interne <br>10.0.12.12/24] --- routeur
    dhcp[DHCP <br>10.0.12.4/24] --- routeur
```

| Machine | Adresse IP | Rôle |
|---------|------------|------|
| `routeur` | `10.0.12.1/24` | Routeur, serveur DNS (Bind9), NAT |
| `serveur` | `10.0.12.2/24` | Serveur du réseau |
| `dns-2` | `10.0.12.3/24` | Serveur DNS de la zone déléguée |
| `dhcp` | `10.0.12.4/24` | Serveur DHCP |
| `interne` | `10.0.12.12/24` | Serveur web (Apache, PHP, SQLite) |

Les fichiers de configuration de chaque machine sont rangés dans un dossier à son nom (`routeur/`, `dns-2/`, `dhcp/`, `interne/`).

## 🚀 Utilisation

### Prérequis

- Un poste Linux (SilverBlue) disposant des outils `vm-run` et `sftp`.
- Les scripts `start.sh` et `stop.sh` de ce dossier.

### Démarrage

1. **Lancer le script de démarrage :**
   ```bash
   ./start.sh
   ```

2. **Lancer la VM `interne` :**
   ```bash
   vm-run interne
   ```

3. **Copier les fichiers du dossier `interne` sur la VM** <a name="procedure"></a>

   - Sur `interne`, récupérer l'adresse IP de la VM avec `ip a` (ici `172.21.180.139`) :

     ![addr_ip](img/addr_ip.png)

   - Sur la SilverBlue, envoyer les fichiers par SFTP :
     ```bash
     sftp root@172.21.180.139
     ```
     puis :
     ```
     Connected to 172.21.180.139.
     sftp> put interne/* .
     ```

   - Sur `interne`, lancer le script de configuration :
     ```bash
     ./interne.sh
     ```

4. **Récupérer l'adresse MAC de `interne` et configurer le DHCP**

   - Sur `interne`, faire `ip a` et noter l'adresse MAC de l'interface `eth1.12` (ici `7a:87:50:b9:11:e5`) :

     ![addr_mac](img/addr_mac.png)

   - Dans [`dhcp/dhcpd.conf`](dhcp/dhcpd.conf), renseigner cette adresse après `hardware ethernet`.

5. **Lancer la VM `dhcp` avec son script**, en suivant la même [procédure](#procedure) que pour `interne`.

6. **Sur `interne`, installer le serveur web et récupérer une adresse :**
   ```bash
   apt-get update
   apt-get install apache2 php php-sqlite3 sqlite3 -y
   dhclient eth1.12
   ```

7. **Lancer toutes les autres VM avec leur script**, en suivant la même [procédure](#procedure).

### Arrêt

```bash
./stop.sh
```

---

## ⚙️ Configuration détaillée

Les sections suivantes détaillent les commandes exécutées sur chaque machine.

### VLAN

Chaque machine crée une interface `eth1.12` dans le VLAN 12, puis lui attribue une adresse :

```bash
ip link set up dev eth1
ip link add link eth1 name eth1.12 type vlan id 12
ip link set up dev eth1.12
ip a add <adresse>/24 dev eth1.12
```

| Machine | Adresse à attribuer |
|---------|---------------------|
| `routeur` | `10.0.12.1` |
| `serveur` | `10.0.12.2` |
| `dns-2` | `10.0.12.3` |
| `dhcp` | `10.0.12.4` |
| `interne` | `10.0.12.12` |

Sur `interne`, la dernière commande (`ip a add`) n'est pas exécutée dans la procédure du VLAN : l'adresse est ensuite obtenue par DHCP (voir [Utilisation](#utilisation)).

### DNS

```mermaid
graph TD;
    routeur ---|10.0.12.0| dns-2
```

Le `routeur` est le serveur DNS de la zone `pol`, et `dns-2` gère une zone déléguée. Les deux utilisent **Bind9**.

#### Sur `routeur`

1. Mettre en place le réseau (voir [VLAN](#vlan)), puis mettre à jour le serveur de noms dans `/etc/resolv.conf` :
   ```bash
   dhclient -v eth1.12
   ```
2. Installer Bind9 :
   ```bash
   apt-get update
   apt install bind9
   ```
3. Installer les fichiers de configuration :
   ```bash
   cat named.conf.local > /etc/bind/named.conf.local
   wget https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints --output-document=/usr/share/dns/root.hints
   cat named.conf.options > /etc/bind/named.conf.options
   cat db.pol > /etc/bind/db.pol
   ```
   Fichiers utilisés : [`named.conf.local`](routeur/named.conf.local), [`root.hints`](https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints), [`named.conf.options`](routeur/named.conf.options), [`db.pol`](routeur/db.pol).
4. Redémarrer le service et surveiller les erreurs :
   ```bash
   systemctl restart bind9
   journalctl -u named -f
   ```

#### Sur `dns-2` (délégation)

Mêmes étapes que sur le `routeur` (réseau avec l'adresse `10.0.12.3`, `dhclient`, installation de Bind9), avec la zone déléguée :

```bash
cat named.conf.local > /etc/bind/named.conf.local
wget https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints --output-document=/usr/share/dns/root.hints
cat named.conf.options > /etc/bind/named.conf.options
cat db.delegation.pol > /etc/bind/db.delegation.pol
```

Fichiers utilisés : [`named.conf.local`](dns-2/named.conf.local), [`root.hints`](https://gitlab.univ-nantes.fr/iut.info2.r3_06/r3_06.tp3/-/raw/main/root.hints), [`named.conf.options`](dns-2/named.conf.options), [`db.delegation.pol`](dns-2/db.delegation.pol).

```bash
systemctl restart bind9
journalctl -u named -f
```

### DHCP

#### Sur `dhcp`

1. Installer le serveur :
   ```bash
   apt-get update
   apt install isc-dhcp-server
   ```
2. Installer les fichiers de configuration :
   ```bash
   cat isc-dhcp-server > /etc/default/isc-dhcp-server
   cat dhcpd.conf > /etc/dhcp/dhcpd.conf
   ```
   Fichiers utilisés : [`isc-dhcp-server`](dhcp/isc-dhcp-server), [`dhcpd.conf`](dhcp/dhcpd.conf).
3. Redémarrer le service et vérifier son état :
   ```bash
   systemctl restart isc-dhcp-server
   systemctl status isc-dhcp-server.service
   ```

#### Sur les clients (`routeur`, `interne`, `serveur`, `dns-2`)

Chaque machine demande son adresse au serveur DHCP :

```bash
dhclient -v eth1.12
```

### HTTP

Le site est hébergé sur la machine `interne` et accessible par `http://www.pol.com`.

1. **Activer et démarrer Apache :**
   ```bash
   systemctl enable apache2
   systemctl start apache2
   systemctl status apache2
   ```

2. **Configurer le VirtualHost** (sur `interne`) :
   ```bash
   nano /etc/apache2/sites-available/resolv.conf
   ```
   puis y ajouter :
   ```apache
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
   Configuration de l'interface VLAN sur `interne` :
   ```bash
   ip link add link eth1 name eth1.12 type vlan id 12
   ip link set up dev eth1.12
   ip a add 10.0.12.12/24 dev eth1.12
   ```

3. **Configurer le NAT sur le `routeur`** : redirection du port 8080 vers le port 80 de `interne`, puis activation du routage IP :
   ```bash
   iptables -t nat -A PREROUTING -p tcp --dport 8080 -j DNAT --to-destination 10.0.12.12:80
   iptables -A FORWARD -p tcp -d 10.0.12.12 --dport 80 -j ACCEPT
   echo 1 > /proc/sys/net/ipv4/ip_forward
   ```

4. **Déployer l'application MVC :**

   | Élément | Rôle |
   |---------|------|
   | Model | Accès aux données via SQLite |
   | View | Affichage HTML |
   | Controller | Logique applicative |
   | `index.php` | Point d'entrée de l'application |

   Créer la structure de dossiers :
   ```bash
   mkdir -p /var/www/html/public /var/www/html/src/{Model,View,Controller} /var/www/html/data
   ```
   Créer un fichier de test (`nano /var/www/html/public/index.php`) :
   ```php
   <?php
   echo "<h1>Architecture MVC activée</h1>";
   try {
       $db = new PDO('sqlite:../data/database.db');
       echo "Connexion SQLite : OK";
   } catch(Exception $e) { echo "Erreur : " . $e->getMessage(); }
   ?>
   ```
   Ajuster les droits pour Apache :
   ```bash
   chown -R www-data:www-data /var/www/html
   chmod -R 755 /var/www/html
   ```

5. **Vérifier le fonctionnement :**
   - Depuis `interne` :
     ```bash
     curl http://localhost
     ```
   - Depuis `externe` :
     ```bash
     curl http://routeur.pol.com:8080
     ```
     ou dans un navigateur : `http://routeur.pol.com:8080`.

## ⚠️ Problème connu

Lors des tests depuis `externe` avec un navigateur, une erreur de proxy apparaît. Nous n'avons pas réussi à la résoudre.
