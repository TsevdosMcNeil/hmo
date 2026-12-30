# Regular automatic uploads of website backups to the storage server

We are going to build a small shell script that uploads matching completed backup files, verifies the upload command succeeded, and then removes the local .zip plus matching .log.


```bash
sudo vi /usr/local/bin/upload-boldgrid-backups.sh
```

Paste the script:

```bash
#!/bin/bash

BASE_DIR="/data/webs/hmo-architects.com/wp-content"
REMOTE_DIR="s3://hmo-storage/development_files/hmo/boldgrid-backup"
S3CMD_CONFIG="/var/www/.s3cfg"

BACKUP_DIR=$(find "$BASE_DIR" -maxdepth 1 -type d -name "boldgrid_backup_*" | sort | tail -n 1)

[ -d "$BACKUP_DIR" ] || exit 1

cd "$BACKUP_DIR" || exit 1

for zip_file in boldgrid-backup-hmo-architects.com-*.zip; do
    [ -f "$zip_file" ] || continue

    base="${zip_file%.zip}"
    log_file="${base}.log"

    [ -f "$log_file" ] || continue

    echo "Uploading:"
    echo " - $log_file"
    echo " - $zip_file"

    if s3cmd --config="$S3CMD_CONFIG" put "$log_file" "$REMOTE_DIR/" &&
       s3cmd --config="$S3CMD_CONFIG" put "$zip_file" "$REMOTE_DIR/"; then

        echo "Upload successful. Deleting local files..."
        rm -f "$log_file" "$zip_file"
    else
        echo "Upload failed. Local files kept."
    fi
done

# Keep only the 5 newest ZIP backups in S3
BACKUPS=$(s3cmd --config="$S3CMD_CONFIG" ls "${REMOTE_DIR}/" | grep "\.zip$" | sort | awk '{print $4}')

COUNT=$(echo "$BACKUPS" | sed '/^$/d' | wc -l)

if [ "$COUNT" -gt 5 ]; then
    REMOVE_COUNT=$((COUNT - 5))

    echo "$BACKUPS" | head -n "$REMOVE_COUNT" | while read -r old_backup; do
        [ -n "$old_backup" ] || continue

        echo "Deleting old backup: $old_backup"
        s3cmd --config="$S3CMD_CONFIG" del "$old_backup"

        old_log="${old_backup%.zip}.log"
        echo "Deleting old log: $old_log"
        s3cmd --config="$S3CMD_CONFIG" del "$old_log"
    done
fi
```

Make it executable:

```bash
sudo chmod +x /usr/local/bin/upload-boldgrid-backups.sh
```

Test it manually first:

```bash
sudo -u www-data /usr/local/bin/upload-boldgrid-backups.sh
```

### Set up a cron job

Then add the cron job:

```bash
sudo -u www-data crontab -e
```

Example: run every week

```cron
0 7 * * 6 /usr/local/bin/upload-boldgrid-backups.sh >> /var/log/upload-boldgrid-backups.log 2>&1
```

This means:

```bash
Minute: 0
Hour: 7
Day: *
Month: *
Weekday: 6 (Saturday)
```

So it runs every Saturday at 07:00.

Important: make sure `s3cmd` is configured for the same user that runs the cron. If you run it as `root`, configure `s3cmd` for `root`; if you run it as `www-data`, configure it for `www-data`.

A slightly safer cron would be:

```cron
0 7 * * 6 sudo -u www-data /usr/local/bin/upload-boldgrid-backups.sh >> /var/log/upload-boldgrid-backups.log 2>&1
```

This keeps the backup folder clean after successful upload.

You can verify it was added with:

```bash
sudo crontab -l
```

or:

```bash
sudo crontab -u www-data -l
```

depending on which user owns the cron (in this case is `www-data`).


### Summary

You have now:

* Weekly BoldGrid backup generation
* Automatic upload to S3 storage
* Automatic local cleanup after successful upload
* Automatic retention limit of 5 backups in storage
* Logging to:

```text
/var/log/upload-boldgrid-backups.log
```

You can manually test the full cron workflow anytime with:

```bash
sudo -u www-data /usr/local/bin/upload-boldgrid-backups.sh
```

And check logs with:

```bash
tail -f /var/log/upload-boldgrid-backups.log
```

And check storage backups with:

```bash
s3cmd ls "s3://hmo-storage/development_files/hmo/boldgrid-backup/"
```

Your setup is now pretty robust for an automated offsite WordPress backup system.



### Error:  `www-data` is not configured to run `s3cmd`

When  the script reads this line:

```bash
s3cmd put "$log_file" "$REMOTE_DIR/" 
```

`s3cmd` will look  for this file:

```bash
/var/www/.s3cfg
```

because `www-data` is the user who run that script, and usually has `/var/www` as its home directory.

The easiest way to make this work is to copy your working `.s3cfg` to that location.

First, find your current config:

```bash
ls -la ~/.s3cfg
-rw------- 1 root root 2390 May 19 18:22 /root/.s3cfg
```

Then copy it:

```bash
sudo cp ~/.s3cfg /var/www/.s3cfg
sudo chown www-data:www-data /var/www/.s3cfg
sudo chmod 600 /var/www/.s3cfg
```

Verify it has been copied and has the correct permissions:

```bash
ls -al  /var/www/.s3cfg
-rw------- 1 www-data www-data 2390 May 19 23:02 /var/www/.s3cfg
```

Now test as `www-data`:

```bash
sudo -u www-data s3cmd ls s3://hmo-storage/
      DIR  s3://hmo-storage/development_files/
      DIR  s3://hmo-storage/wp-content/
```

If that works, your script should work too.

```bash
sudo -u www-data /usr/local/bin/upload-boldgrid-backups.sh
```

**Note**: You can also explicitly tell the script which config to use:

```bash
s3cmd --config=/var/www/.s3cfg put "$log_file" "$REMOTE_DIR/" &&
s3cmd --config=/var/www/.s3cfg put "$zip_file" "$REMOTE_DIR/"
```

