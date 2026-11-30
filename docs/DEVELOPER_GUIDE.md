# Developer guide

For a developer new to this site. It explains what the repository holds, how to run it, and how
a change reaches the live site. For details it points to other documents.

## What this repository is

The site's code, not the site itself:

- `themes/`: the child theme, built on WordPress's Twenty Twenty-Five.
- `site.json`: the site's settings, which the tools read.
- `site-packages/`: the plugin list, with exact versions in its `composer.lock`.
- `tests/`: the site's own tests and checks.
- `config/`: the contact form.
- `records/`: the site's records.
- `docs/`: the routines for looking after the site, and these guides.

The content (pages, photos, posts) is not here. It lives in each WordPress site's database and is
edited in WordPress.

The tools that check, test and deploy the site come from DTS's `dts-site-tools`. Composer
installs them into `vendor/dts/site-tools/`, and their commands into `bin/`. Neither folder is
committed.

## The dev site

The dev site is a WordPress site that runs only on the developer's computer, in Docker. Every
change is tried there first.

- **It is built from the repository.** `bin/dev-site` builds it from nothing: the theme, the
  plugins, the contact form, the test pages and two logins.
- **It holds only test content.** Each build starts empty, so anything made by hand in its admin
  is gone after the next build. That is fine for trying something out. Something the dev site
  should always have, such as a new test page, is added to the files the build reads instead: the
  page's text in `tests/dev-content/` and its line in `site.json`'s `testPages`. Then every build
  creates it, on this computer and on GitHub.
- **The tests run against it.** GitHub builds the same dev site for every pull request and runs
  the same tests.
- **Its mail stays on the computer.** Every mail it sends lands in its own mail inbox.

It is the first of three places. Staging, if the site has one, is a second site at the host,
behind a password, where each deploy is tried before live. Live is the public site. The
project's `CLAUDE.md` ("Terms") defines all three.

## First time on a computer

1. Install Docker, `jq`, `git` and `gh`. Deploying also needs `rsync`, `ssh`, `curl` and `flock`.
2. Clone the repository.
3. Install the tools with the command in the
   [tools' `README.md`](https://github.com/direct-technical-solutions/dts-site-tools#using-them-in-a-site).
   The version this site pins is in `vendor/dts/site-tools/README.md` once installed.
4. Run `bin/dev-site`. It builds a local WordPress with the theme, the plugins and test pages.
   The first time, it also creates `.env`, which holds the dev site's passwords. `.env` is never
   committed.
5. Open the dev site:
   - Site: http://localhost:10102 (admin at `/wp-admin`).
   - Mail inbox, which catches all the dev site's mail: http://localhost:10103.
   - Logins: `devadmin`, an administrator, and `deveditor`, an editor like a customer. Their
     passwords are `DEV_ADMIN_PASSWORD` and `DEV_EDITOR_PASSWORD` in `.env`.

All sites use the same ports, so only one dev site runs at a time. If another site's dev site is
running, `bin/dev-site` stops and shows the command that stops it.

## The commands

| Command | What it does |
|---|---|
| `bin/dev-site` | Builds a fresh dev site, with an empty database every time. |
| `bin/check` | Checks the code and settings for mistakes, without running the site. |
| `bin/test` | Runs every test against the running dev site. |
| `bin/deploy staging` or `live` | Copies the code from `main` to staging or to live. |
| `bin/site-check <address>` | Confirms that every page of a site loads with its theme. |
| `bin/accessibility-scan <address>` | Finds accessibility problems on every page of a site. |
| `bin/screenshots previews`, `baseline` or `compare` | Takes pictures of the pages before and after a change. |
| `bin/versions-check` | Opens a GitHub issue when an update needs a person. |
| `bin/tools-pin` | Updates the site's GitHub workflows to the installed tools. |

The tools' `docs/TOOLS.md` describes each command in full. The tools' `tools/site-settings.md`
explains each `site.json` field.

Two dev site commands are also useful:

- `docker compose stop` and `docker compose start` stop and start the dev site. Its data is kept.
- `docker compose run --rm cli wp <command>` runs a WP-CLI command on the dev site.

## Making a change

1. **Start a branch** from `main`.
2. **Change the code.** A change to the theme shows on the next page load. A change to
   `site.json`, `config/` or `tests/dev-content/` needs `bin/dev-site` again.
3. **Check it** with `bin/check`, and run `bin/test` for the part that changed.
4. **Open a pull request.** GitHub runs every check and test on it. `main` accepts the change
   only when both of its checks pass (`check / check` and `check / dev-site`).
5. **Merge it by squash.** The pull request's title and description become one commit on `main`.
   Merging does not change the website.
6. **Deploy it.** Run `bin/deploy staging`, look at the changed pages on staging, then run
   `bin/deploy live`. `docs/ROUTINES.md` ("Making changes" and "Deploying") has the details,
   including what to do when a deploy stops.

Content goes the other way. It is edited straight on live and never copied from staging.
`docs/ROUTINES.md`, "Making changes", explains why.

## The site's own files and the shared files

The theme has two kinds of files:

- **The site layer belongs to this site.** It is the site's look (`theme.json`), header, footer,
  logo, facts and pictures. The tools' `tools/site-layer-files.txt` lists these files. Change
  them here.
- **The shared theme files are the same in every DTS site.** They are everything else in the
  theme. Their master copy is in `dts-site-starter`. A change to them is made there first, through
  a pull request. It is then copied into each site that wants it, and checked, tested and
  deployed there. A fix found here goes back to the starter the same way.

The tools and DTS's plugins (such as Site Hardening and Editing Help) each have their own
repository. A change to one is made there and released as a new version. A site gets it by
raising its pin. Never edit `vendor/` or `site-packages/` by hand: Composer overwrites them.

## Updates

- **WordPress.org plugins** update themselves. Dependabot proposes them every week, and they merge
  once every check passes. They reach staging and live with the next deploy. If one does not
  merge, `docs/ROUTINES.md` ("When GitHub proposes a new plugin version") says what to do.
- **DTS's plugins** wait for a person. Dependabot proposes the new version, and a person reviews it.
- **The tools** wait for a person too. Dependabot proposes the new version. On its branch:
  1. Read the tools' `CHANGELOG.md` for the new version, above all for new `site.json` fields.
  2. Install the tools again, with the install command.
  3. Run `bin/tools-pin`, and commit the three workflow files it changes. `bin/check` fails until
     this is done.
  4. Run `bin/dev-site` again. Until then the dev site's mail stops working, because it still
     uses the old tools' files.
- **A pin can be raised by hand** when Dependabot has not proposed it:
  - **The tools:** change the version in `composer.json`. Then run the
    [install command](https://github.com/direct-technical-solutions/dts-site-tools#using-them-in-a-site)
    with two differences: `composer.lock` without `:ro`, and `composer update <package>` in place
    of `composer install`. Then continue with steps 3 and 4 above.
  - **A plugin:** change the version in `site-packages/composer.json`. Then update its lock file
    in that folder, in the same Composer image the install command names:

    ```sh
    docker run --rm -w /app -v "$PWD/site-packages/composer.json:/app/composer.json:ro" -v "$PWD/site-packages/composer.lock:/app/composer.lock" -e COMPOSER_AUTH composer:2.11.1 composer update <package> --no-install
    ```

    `COMPOSER_AUTH` is passed on only when set, as `bin/dev-site` does: DTS's plugins download
    from GitHub's API, which allows 60 requests an hour without a token. Then run `bin/dev-site`,
    which installs the new version, and `bin/check` and `bin/test`.
- **The parent theme**, Twenty Twenty-Five, is pinned in the tools. A new version comes with a new
  tools release. The weekly versions check opens an issue when one is out.
- **WordPress itself**, and the plugins the dev site does not run, are updated on staging and
  live in the monthly check (`docs/ROUTINES.md`).

## Where the reasons are written

- **The code's comments** say why the code is the way it is.
- **Each pull request's description** says what changed and why.
- **The changelogs** (the tools', the starter's and each DTS plugin's `CHANGELOG.md`) list what
  changed in each version.
- **`records/exceptions.md`** lists where the site differs from DTS's rules on purpose, and why.
- **The DTS Operations Handbook** holds DTS's policies: how sites are classified, deployed, backed
  up and handed over. Comments sometimes cite it by chapter or by decision number, such as H89.
  It is DTS's internal document.

## Working with Claude

The project's `CLAUDE.md` holds the rules Claude follows in this repository: how changes are
tested, reviewed, committed and pushed. A developer working without Claude follows the same
order: branch, check, test, pull request, squash merge, deploy.
