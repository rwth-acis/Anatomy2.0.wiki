# Deployment

To deploy Anatomy2.0 on a server, do the following steps:

1. Install an HTTP server (e.g. Apache Server) or use an existing installation
2. Enable PHP for your HTTP server
2. Install MySQL RDBMS or use an existing installation
3. Clone master or develop branch from https://github.com/rwth-acis/Anatomy2.0
4. Create a 'models' folder in the root directory of your git directory
5. Create a database in MySQL and create database tables as described in database.md
6. Create a learning layers service for Anatomy2.0 as described at https://github.com/learning-layers/openid-connect-button
7. Configure Anatomy2.0 as described in configuration.md

If you want to deploy Anatomy2.0 locally for development purposes, do these steps:

1. Install XAMPP or use an existing installation
2. Clone master or develop branch from https://github.com/rwth-acis/Anatomy2.0
3. Run XAMPP Control Panel
4.  Start Apache and MySQL
5. Create a 'models' folder in the root directory of your git directory
6. Create a database in MySQL and create database tables as described in database.md (use phpmyadmin)
7. Create a learning layers service for Anatomy2.0 as described at https://github.com/learning-layers/openid-connect-button
8. On Windows OS: Configure virtual hosts as in windows-virtual-hosts.md
9. Configure Anatomy2.0 as described in configuration.md



# Purpose of admins

The Anatomy 2.0 system decides between two kinds of users. Users are lecturers or students. The two roles differ only in certain rights, that are granted only to lecturers.

Lecturers can do the following things, that cannot be done by students:
1. Create courses and update / delete their own courses.
2. Upload models into the gallery
3. Enter the "lecturers mode" in course rooms. It is supposed to be used when holding lectures or presentations. It disables other users in the course room from navigating the model.

By default every user has a student account. Users can upgrade their account to a lecturer account by themselves. Admins will get notified via mail when a user upgrades his/her account.


# Configuration

Anatomy2.0 expects to find two files called `config.php` and `database.php` in `src/config/` folder.

Note: You can copy and rename `config_placeholder.php` and `database_placeholder.php` to get the config files. Then you just have to change some values.

### config.php

- As `$baseUrl` provide the URL to where the Anatomy2.0 system is deployed.
E.g.
```
$baseUrl = "http://eiche.informatik.rwth-aachen.de/3dnrt/Anatomy2.0-test";
```
- Configure admins. To found out about the purpose of admins, please read admins.md. Fill an array with email address, firstname and lastname of an admin. Add the variable to the $admins array.
E.g.
```
  $admin1 = array("max.mustermann@dbis.rwth-aachen.de", "Max", "Mustermann");
  $admins = array($admin1);
```
- Set `$oidcClientId` to the client ID you received when creating your learning layers service. E.g.
```
$oidcClientId = "bced4d7b-9e63-4984-af35-c568e68b208e"
```

### database.php

- Provide host, database name, database user and user password in "src/config/database.php".
  E.g.
```
$host = "buche.informatik.rwth-aachen.de";
```

### Widgets

Anatomy2.0 widgets contain hard coded addresses to the Anatomy2.0 service. You have to update those addresses.

1. Navigate to the `src/widgets` folder
2. For each widget (`*.xml` file): Replace `http://eiche.informatik.rwth-aachen.de/3dnrt/Anatomy2.0/` by your base URL. (The base URL is the URL you also provided in `config.php` as `$baseUrl`)
E.g. replace
```
  src="http://eiche.informatik.rwth-aachen.de/3dnrt/Anatomy2.0/src/views/model_viewer.php?widget=true"
  ```
by
```
  src="http://eiche.informatik.rwth-aachen.de/3dnrt/Anatomy2.0-test/src/views/model_viewer.php?widget=true"
  ```



# Database setup

Note: As a tool to create a MySQL database and configure its tables, you may use phpmyadmin. It comes with XAMPP installation. http://www.danielmois.com/article/Manage_remote_databases_from_localhost_with_phpMyAdmin has a tutorial on how to use phpMyAdmin from XAMPP to do database management.

To set up a database for Anatomy2.0, execute the following two steps:

1. Create a new database (choose whatever name you think makes sense)
2. Execute [database.sql](./Deployment/database.sql) on your database. This will create the tables required by Anatomy2.0


# Virtual hosts on Windows OS

See also http://www.php.de/tutorials/42725-virtual-hosts-vhosts-einrichten-unter-windows.html

Note: `$XAMPP_ROOT` is the directory you installed XAMPP into. You have to replace `$XAMPP_ROOT` by the actual directory name.

1. Open `$XAMPP_ROOT/apache/conf/httpd.conf`
2. Make sure `Include conf/extra/httpd-vhosts.conf` is not commented out
3. Open `$XAMPP_ROOT/apache/conf/extra/httpd-vhosts.conf`
4. Insert the following code (Note, that you can replace `ServerName anatomy` by another name). Instead of `C:/Homepage` put the absolute path to your local Anatomy2.0 git repository.
```
<Directory C:/Homepage>
 Require all granted
</Directory>

<VirtualHost *:80>
 DocumentRoot $XAMPP_ROOT/htdocs
 ServerName localhost
</VirtualHost>

<VirtualHost *:80>
 DocumentRoot c:/Homepage
 ServerName anatomy
</VirtualHost>
```

5. Uncomment `NameVirtualHost *:80`
6. Open `C:\WINDOWS\system32\drivers\etc\hosts` in a text editor
7. Add `127.0.0.1   3dmodels.local` after `127.0.0.1   localhost` (make sure lines are not commented out)
 (You may not be allowed to save the file to this directory. You may then just save anywhere else and copy the file back with administrator rights)
 (You have to restart Apache for changes in config files to take effect)
