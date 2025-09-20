# Base image: Use the official MySQL image.  There is no MySQL 9.x, so
# the closest modern version is 8.0.  The Doctrine DBAL configuration
# in .env.example specifies a serverVersion of "9.3.0", which refers to
# the Doctrine driver version and not the actual MySQL release.  MySQL
# 8.0 is fully compatible with Doctrine and is currently maintained.
FROM mysql:8.0

###############################################################################
# MySQL configuration
#
# These environment variables define the root password for MySQL and
# automatically create the application database on container start.  The
# values reflect the DATABASE_URL found in the InterventionsApi project:
#
# DATABASE_URL="mysql://root:root@127.0.0.1:3306/interventions-api?serverVersion=9.3.0&charset=utf8mb4"
#
# - MYSQL_ROOT_PASSWORD sets the password for the MySQL root user.  This
#   mirrors the "root" password in the DATABASE_URL string.
# - MYSQL_DATABASE will be created if it doesn’t already exist.  It matches
#   the database name "interventions-api" in the URL.
#
# Additional environment variables such as MYSQL_USER and MYSQL_PASSWORD
# could be specified to create a non‑root user, but since the URL uses
# the root user, only these two variables are needed.
ENV MYSQL_ROOT_PASSWORD=root
ENV MYSQL_DATABASE=interventions-api

###############################################################################
# Character set configuration
#
# Doctrine’s DATABASE_URL specifies `charset=utf8mb4`.  To ensure the
# container uses the correct character set and collation by default, we
# provide a custom MySQL configuration file.  Copying this file into
# /etc/mysql/conf.d will cause MySQL to read it on startup.
COPY my.cnf /etc/mysql/conf.d/my.cnf

###############################################################################
# Expose port 3306 so the database is reachable from the host or other
# containers.  The default MySQL image already listens on this port.
EXPOSE 3306

###############################################################################
# Use the default entrypoint provided by the MySQL image.  No need to
# override CMD or ENTRYPOINT; the base image starts mysqld and runs
# initialization scripts from /docker-entrypoint-initdb.d.  Additional SQL
# scripts can be placed there by downstream projects to seed the database.