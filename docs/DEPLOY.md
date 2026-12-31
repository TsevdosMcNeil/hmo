# Deployment

We deploy with `deploy.py`, from your computer. It builds the theme locally and uploads only what the server needs. Nothing is compiled on the server, and it doesn't need Git, Node or Composer.

**Don't run `git pull` on a server that uses this script.** If its folder is still a Git clone, Git will show changes. That's expected.

## First time

1. Check that SSH works: `ssh <host>`. An alias in `~/.ssh/config` is the easiest option.
2. Create your settings file and fill in `server`, `host` and `path`:

   ```bash
   cp deploy.ini.example deploy.ini
   ```

3. Commit everything. The script stops if there are uncommitted changes.

`deploy.ini` is ignored by Git because it can hold passwords.

### `server`: Docker or native

| | `docker` | `native` |
|---|---|---|
| The server | Runs this same Docker project | Has WordPress installed directly, with PHP-FPM |
| `path` | Folder with `docker-compose.yml` | Folder with `wp-config.php` |
| What is uploaded | Theme, `docker-compose*.yml`, `docker/`, and `wp-config.php` and `uploads.ini` if they're in Git | Only the theme |

In the November 2026 check, the live server was `native`: PHP 8.3-FPM, without Docker.

## Deploy

```bash
# 1. Preview. Builds everything and shows the changes. The site isn't touched
python3 deploy.py --env staging --dry-run

# 2. Deploy. Shows the changes and asks before copying them
python3 deploy.py --env staging
```

For live, use `--env production`. It only works from the `main` branch.

Always deploy to staging first and test it. Then deploy the same commit to live.

### Read the preview

- `>f` lines are files that will be created or updated.
- `*deleting` lines are files that will be deleted, always inside the theme.
- The first deploy of 2.0.0 changes almost everything in the theme, including `vendor/`. That's normal.

If you see a deletion you don't recognise, answer no and check it first.

## What it does

1. **Checks on your computer:** tools, theme, and that everything is committed.
2. **Checks on the server:** SSH, sudo, folder, active theme, PHP version and WP-CLI.
3. **Builds** the CSS and JS, and installs the PHP packages without the development ones, in your local Docker containers.
4. **Checks** that the PHP packages work on the server's PHP version.
5. **Uploads** a copy to `~/deploy-cache/` on the server. The site isn't touched yet.
6. **Shows the changes** and asks for confirmation.
7. **Backs up** the current code in `~/deploy-backups/`, including its `vendor/`. It keeps the last 5 for each environment.
8. **Shows the maintenance page** and copies the files. This normally takes a few seconds. If something fails, WordPress closes the page by itself after 10 minutes.
9. **Finishes:** deletes `public/hot`, sets permissions, deletes Acorn's cache, reloads PHP-FPM (native) or updates the containers (Docker), and removes the maintenance page.
10. **Flushes** the permalinks and the object cache.
11. **Checks the site:** the pages in `health_paths` and their compiled CSS and JS.

It never touches WordPress, uploads, `.env` or, on a native server, `wp-config.php`. Plugins are only uploaded if they're in Git. Today none are, including our mu-plugin `disable-plugin-updates.php`.

## After deploying

- **Clear the page cache**, or add its command to `after_deploy` in `deploy.ini`. Old pages point to CSS and JS files that no longer exist, and their security code makes search and the filters fail.
- Test the menu, search, guides, projects and calculators.

## Go back

```bash
python3 deploy.py --env staging --list-backups
python3 deploy.py --env staging --rollback              # the most recent one
python3 deploy.py --env staging --rollback <file>
```

This restores the theme exactly as it was, with its own `vendor/`. It doesn't change the database or the uploads. Clear the page cache afterwards.

## Content

| Option | What it does |
|---|---|
| `--push-uploads` | Copies your local uploads to the server. Never deletes anything |
| `--push-db` | **Staging only.** Replaces the staging database with your local one, users included. Backs it up first and asks you to type the environment's name |

`--push-db` is disabled for live on purpose: live has newer content than local.

## Other options

| Option | What it does |
|---|---|
| `--skip-build` | Uses the existing `public/build/` |
| `--allow-dirty` | Deploys with uncommitted changes. Avoid it |
| `--allow-branch` | Deploys to live from another branch |
| `--no-delete` | Keeps old files on the server |
| `--restart` | Restarts the WordPress container (Docker) |

`python3 deploy.py --help` shows them all.

## Problems

| Message | What to do |
|---|---|
| `Uncommitted changes` | Commit them. The script only deploys what's in Git |
| `vendor/ needs PHP …` | The packages are too new for the server. Check `config.platform.php` in the theme's `composer.json` and run `composer update` |
| `The active theme on the server is …` | The theme folder must be called `codigo` on the server too |
| `The theme's PHP loads these files…` | Add the file to `THEME_KEEP` in `deploy.py` |
| `The fresh build is different from the one in git` | Commit `public/build/` after building |
| Site shows an error after the deploy | Go back with `--rollback`, then look at the server's PHP log |
