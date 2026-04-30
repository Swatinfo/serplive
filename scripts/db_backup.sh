#!/bin/bash
export TZ="Europe/London"

   LOGDIR="/home/admin/web/serp.shrijilogistics.com/public_html/backup_db"
   LOGFILE="$LOGDIR/backup_$(date +%Y-%m-%d).log"
   
   echo "$(date '+%Y-%m-%d %H:%M:%S') - Starting backup" >> "$LOGFILE"
   /usr/bin/curl -k --silent --compressed -w "\nHTTP Status: %{http_code}\n" https://serp.shrijilogistics.com/Maintenance_cron/create_db_backup >> "$LOGFILE" 2>&1
