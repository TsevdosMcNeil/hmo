# HMO Architects — PHP Security Verification

**Website:** https://hmo-architects.com/  
**Hosting:** DigitalOcean dedicated Droplet  
**Verification date:** 5 November 2026  
**Scope:** PHP vulnerabilities CVE-2026-109618 and CVE-2026-109619  
**Reference:** `PHP-CVE-2026-109618-109619-Runbook.md` (21 October 2026)

## Executive summary

The HMO Architects server runs Ubuntu 24.04 LTS with PHP 8.3-FPM installed directly on the host (not Docker). The installed PHP packages are Ubuntu build **`8.3.6-0ubuntu0.24.04.13`**, from the official Ubuntu Noble security/updates repositories. The package manager reported no newer PHP packages. The running PHP-FPM master process started on **4 November 2026 at 06:53:48 UTC**, after the October security disclosure, and its executable symlink resolves to `/usr/sbin/php-fpm8.3` without a `(deleted)` suffix.

**Assessment:** The collected evidence is consistent with an up-to-date Ubuntu PHP installation and an active FPM process using the current on-disk executable. Ubuntu may backport fixes while keeping upstream version `8.3.6`; therefore the upstream version alone is not evidence of vulnerability. **Definitive proof that this build fixes both CVEs requires matching package revision `.13` against an official Ubuntu security notice or the package changelog.** A previous discussion referenced an Ubuntu advisory (USN-8948-1) and stated that it covered this revision, but the advisory text was not independently captured in this verification record. The conclusion should be treated as **strongly indicated, subject to documentary confirmation**, rather than an independently audited guarantee.

No changes were made to the server during this inspection; all commands were read-only.

## 1. Operating system and CLI PHP

Commands:

```bash
cat /etc/os-release
php -v
```

Observed:

```text
PRETTY_NAME="Ubuntu 24.04 LTS"
VERSION_ID="24.04"
VERSION_CODENAME=noble

PHP 8.3.6 (cli) (built: Oct 19 2026 15:16:58) (NTS)
Zend Engine v4.3.6
Zend OPcache v8.3.6
```

**Interpretation:** Ubuntu 24.04 LTS is a supported operating system. Ubuntu's PHP package can include backported security patches even though `php -v` continues to show 8.3.6. CLI PHP does not by itself establish which runtime serves web requests.

## 2. Identify the active PHP runtime

Commands:

```bash
ps aux | grep -E '[p]hp-fpm|[a]pache2|[h]ttpd'
docker ps --format 'table {{.Names}}\t{{.Image}}\t{{.Status}}'
```

Observed:

```text
root      1467554 ... php-fpm: master process (/etc/php/8.3/fpm/php-fpm.conf)
www-data  1488092 ... php-fpm: pool www
www-data  1488166 ... php-fpm: pool www
www-data  1488171 ... php-fpm: pool www

Command 'docker' not found
```

**Interpretation:** PHP 8.3-FPM is running on the host with a `www` pool. Docker is not installed. This supports checking Ubuntu's installed FPM package rather than a container image. The specific website-to-FPM routing was not independently checked in the web-server configuration.

## 3. Installed PHP packages and repository provenance

Command:

```bash
dpkg-query -W 'php8.3*' 'libapache2-mod-php8.3' 2>/dev/null
```

All installed core PHP 8.3 packages returned **`8.3.6-0ubuntu0.24.04.13`**, including:

```text
php8.3-cli       8.3.6-0ubuntu0.24.04.13
php8.3-common    8.3.6-0ubuntu0.24.04.13
php8.3-fpm       8.3.6-0ubuntu0.24.04.13
php8.3-opcache   8.3.6-0ubuntu0.24.04.13
php8.3-mysql     8.3.6-0ubuntu0.24.04.13
php8.3-curl      8.3.6-0ubuntu0.24.04.13
php8.3-gd        8.3.6-0ubuntu0.24.04.13
php8.3-intl      8.3.6-0ubuntu0.24.04.13
php8.3-mbstring  8.3.6-0ubuntu0.24.04.13
php8.3-xml       8.3.6-0ubuntu0.24.04.13
php8.3-zip       8.3.6-0ubuntu0.24.04.13
```

Some entries in the command output were virtual package names without a separate version; `php8.3-imagick` and `php8.3-mcrypt` have their own extension package versions.

Command:

```bash
apt-cache policy php8.3-fpm php8.3-cli php8.3-common
```

For all three packages:

```text
Installed: 8.3.6-0ubuntu0.24.04.13
Candidate: 8.3.6-0ubuntu0.24.04.13
```

Repositories shown included:

```text
http://mirrors.digitalocean.com/ubuntu noble-updates
http://security.ubuntu.com/ubuntu noble-security
```

**Interpretation:** The installed PHP build matches the candidate in the configured Ubuntu repositories and is not an arbitrary third-party PHP build. Availability from `noble-security` supports its Ubuntu security-maintained provenance, but does not alone identify which CVEs the build fixes.

## 4. Check for pending PHP upgrades

Command:

```bash
apt list --upgradable 2>/dev/null | grep -E '^php|^libapache2-mod-php'
```

Observed: **no output**.

**Interpretation:** No PHP package upgrades were listed using the server's existing APT metadata. This is evidence that installed packages match the repository state visible to the server, **not standalone proof of CVE remediation**. `apt update` was not run during this read-only check, so repository metadata freshness was not separately established.

## 5. Confirm the running PHP-FPM executable

Commands:

```bash
systemctl show php8.3-fpm \
  -p MainPID \
  -p ExecMainStartTimestamp

sudo ls -l /proc/$(systemctl show -p MainPID --value php8.3-fpm)/exe
```

Observed:

```text
MainPID=1467554
ExecMainStartTimestamp=Wed 2026-11-04 06:53:48 UTC

/proc/1467554/exe -> /usr/sbin/php-fpm8.3
```

**Interpretation:** PHP-FPM was started on 4 November 2026, after the October vulnerability disclosure. The executable is not marked `(deleted)`, which argues against an old, replaced executable still being held in memory. The date by itself does not establish the exact patch content of the binary.

## 6. Why PHP 8.3.6 can still be patched

The upstream PHP project fixed these CVEs in the following versions according to the runbook:

| Branch | First patched upstream version |
| --- | --- |
| PHP 8.2 | 8.2.35 |
| PHP 8.3 | 8.3.36 |
| PHP 8.4 | 8.4.27 |
| PHP 8.5 | 8.5.12 |

Ubuntu LTS security maintenance commonly **backports fixes** into its distribution packages while retaining the base upstream version. Therefore, the relevant comparison is the **full Ubuntu package revision** and its documented security fixes, not simply `PHP 8.3.6` versus upstream `8.3.36`.

For a conclusive evidence trail, retain the Ubuntu security notice or package changelog explicitly associating `8.3.6-0ubuntu0.24.04.13` with **both** CVE-2026-109618 and CVE-2026-109619.

Suggested read-only verification commands:

```bash
apt changelog php8.3-fpm | grep -i -C 5 -E 'CVE-2026-109618|CVE-2026-109619'
# Or inspect locally available package changelog:
zcat /usr/share/doc/php8.3-common/changelog.Debian.gz | grep -i -C 5 -E 'CVE-2026-109618|CVE-2026-109619'
```

A missing match does not necessarily mean the package is vulnerable; the official Ubuntu security notice is the stronger reference. The advisory identifier **USN-8948-1** was mentioned in the earlier conversation but was **not independently verified or archived** for this record.

## 7. Optional checks not performed

The runbook also recommends checking the temporary mitigation in the actual web runtime:

```bash
php-fpm8.3 -i | grep 'session.upload_progress.enabled'
sudo grep -Rni 'session.upload_progress' /etc/php/8.3/fpm 2>/dev/null
```

Disabling `session.upload_progress.enabled` is only a **partial temporary mitigation** and is not a substitute for patched packages. This setting was **not checked** during the current inspection. Neither was a private web-SAPI diagnostic endpoint used to prove the website's active PHP version. No WordPress admin, forms, uploads, or log smoke tests were recorded.

## 8. Final status and follow-up

- **Confirmed:** Ubuntu 24.04 LTS; host-based PHP 8.3-FPM; Ubuntu package revision `8.3.6-0ubuntu0.24.04.13`; installed and candidate versions match; no PHP upgrades listed; active FPM process started 4 November and is not marked as a deleted executable.
- **Strong indication:** The server is using the Ubuntu-maintained PHP security package and is not running a stale PHP-FPM binary.
- **Remaining documentary check:** Confirm via an official Ubuntu advisory or package changelog that revision `.13` contains fixes for **both** specified CVEs. Without that reference, avoid describing the assessment as absolute proof.
- **Operational follow-up:** Optionally confirm web-server routing to this FPM pool and perform a WordPress smoke test; no production configuration changes were made during this inspection.

**Recorded outcome:** *Likely protected / package-level CVE confirmation pending documentary evidence.* If the official Ubuntu notice confirms both fixes in `.13`, update this outcome to *Protected against CVE-2026-109618 and CVE-2026-109619 (Ubuntu security backports verified).* This scope does not constitute a full WordPress or server security audit.
