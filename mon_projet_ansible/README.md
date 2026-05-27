# Projet Ansible - Déploiement Docker PHP/MySQL

## Présentation

Ce projet automatise le déploiement d'une application web Dockerisée à l'aide d'Ansible. Le playbook configure une machine distante pour :

- installer les paquets utiles et Docker
- activer un pare-feu minimal avec UFW
- créer un utilisateur et un groupe
- déployer une application PHP/Apache dans un conteneur Docker
- lancer une base de données MySQL dans un conteneur séparé

## Structure du projet

- `hosts` : inventaire Ansible des hôtes cibles.
- `setup.yml` : playbook principal.
- `roles/` : rôles Ansible.
  - `packages/` : installation des paquets et de Docker.
  - `security/` : configuration du pare-feu UFW.
  - `users/` : gestion du groupe et de l'utilisateur.
  - `web/` : installation d'Apache et génération d'une page web.
  - `docker_app/` : copie de l'application Docker et démarrage de `docker compose`.
- `roles/docker_app/files/docker-compose.yml` : définition des services Docker.
- `roles/docker_app/files/application/` : application PHP et Dockerfile.

## Application Docker

L'application déployée est une petite boutique PHP statique exécutée sur PHP 8.2 + Apache, avec une base de données MySQL.

- Service `web` : image PHP/Apache construite depuis `roles/docker_app/files/application/`.
- Service `db` : MySQL 8.0.
- Volume Docker `db_data` pour persistance MySQL.
- Port externe exposé : `8080`.

## Rôles Ansible

- `packages` : met à jour le cache apt, installe `git`, `vim`, `curl`, `net-tools`, `htop`, `docker.io` et `docker-compose-v2`, et démarre Docker.
- `security` : autorise OpenSSH et HTTP, active UFW et applique une politique par défaut deny.
- `users` : crée le groupe `dev_team` et l'utilisateur `admin_zohra` avec accès sudo.
- `web` : installe Apache et déploie un fichier HTML généré par template.
- `docker_app` : crée `/opt/my_app`, copie l'application et le fichier `docker-compose.yml`, puis démarre l'application avec `docker compose up -d --build`.

## Déploiement

### Prérequis

- Ansible installé sur la machine de contrôle.
- Accès SSH valide vers la machine distante du fichier `hosts`.
- Docker et Docker Compose v2 disponibles sur la machine distante.

### Commande

```bash
ansible-playbook -i hosts setup.yml
```

Le playbook s'exécute sur le groupe `webservers` et lance les rôles suivants : `packages`, `security`, `users`, `web`, `docker_app`.

## Accès

Après déploiement, l'application est accessible sur :

```bash
http://<adresse_serveur>:8080
```

## Fichiers clés

- `setup.yml`
- `hosts`
- `roles/docker_app/files/docker-compose.yml`
- `roles/docker_app/files/application/dockerfile`
- `roles/docker_app/files/application/index.php`
- `roles/web/tasks/main.yml`

## Notes

- L'application Docker est copiée dans `/opt/my_app` sur la machine distante.
- Le service est démarré avec `docker compose up -d --build`.
- Le rôle `web` installe Apache localement et déploie une page statique dans `/var/www/html`.
- Le port exposé par Docker est `8080`.

## Déploiement ciblé

Pour exécuter uniquement le rôle de l'application Docker :

```bash
ansible-playbook -i hosts setup.yml --tags docker_app
```
