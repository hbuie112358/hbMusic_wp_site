# Rebuild plan

*In this file "the user" is the person Claude works with, and "Claude" is the assistant.*

Rebuilding the site on a Twenty Twenty-Five child theme, then moving it to a new host. Worked
in rolling-wave mode (`~/.claude/ROLLING_WAVE_MODE.md`): near steps in detail, later ones rough,
new findings added as steps.

## Current position

- **Paused for the template (the user, 2026-11-20):** the active plan is now the template plan,
  the brochure-site template, done before this plan's remaining items; since 2026-12-02 it is in
  `dts-operations` (`~/dev/dts-operations/docs/planning/template-plan.md`), with
  `template-notes.md`. **9u is kept waiting, not forgotten:** done at the first break in the template work that
  suits the user. Item 5 (`bin/deploy`) is the template plan's step 1.4, done once for both.
- **Where the work stands:** steps 0 to 8 done, with the D29 polish and 5f done and deployed to
  staging on 2026-11-12 (#42 to #55); their entries hold the details. Step 9 (going live) is under
  way: 9a done (2026-11-12), paused at 9b while the DTS Operations Handbook was drafted. The
  handbook's version 1 is done (2026-11-14, H1-H99; since then H100-H102), on GitHub as a
  private repository. This site is now treated as a standard takeover handed to a customer who
  edits (D32): Content by customer, Brochure, hosted by the customer; the project's `CLAUDE.md`
  still says Fully managed until item 4.
- **Done since 2026-11-15:** items 1 (Privacy Policy), 1b (footer link), 1c (search work on all
  six pages, `records/search.md`); the Editing Help plugin merged (#57, #58; not deployed to
  staging, which only receives the theme and two plugins, until 9b's `bin/deploy`); the Book page
  moved to `/hire-acoustic-guitarist/` (#59); the form's "sent" message (#60).
- **THE NEW SITE IS LIVE (2026-11-17, D33).** Done that day: 3-2's HSTS on staging, Contact Form
  7 6.2.5 on staging (already there), and step 9 from 9c to 9l with 9m's parts A (Yoast as on
  staging) and B (sitemap submitted, indexing requested for Home and Book); details in each
  item. Found on the way and fixed: the menu's Book link and the form's From address carried
  staging's domain; four old addresses not redirected (#65); live's tagline still named the Mid
  Ohio Valley; live got its own Turnstile widget. Pull requests #62 to #65 merged.
- **Next, to finish going live (step 9):**
  1. `[x]` 9m part C (2026-11-17): HetrixTools shows the live monitor up for 5 days 23 hours,
     through the switch without a break.
  2. `[x]` (2026-11-17: 12 screenshots in `records/launch/yoast_screenshots/`, the Book page's contact address covered; `records/search.md`'s "Launch baseline"; Music's search title and description retyped on live; two readability items found and explained; the user's acknowledgment) 9m part D: the launch baseline, a screenshot of Yoast's panel for every page (SEO and
     readability open, no admin bar), into `records/`, with each page's entry in
     `records/search.md` dated, and the user's acknowledgment.
  3. `[x]` 9m part E (2026-11-17: the keyboard pass on every page by the user, nothing hard to see or stuck; PageSpeed: Songs and Book good, Home and Music slow from YouTube, 9v; Site Health on live with no critical issue, three recommendations all known (inactive themes until 9n; object and page cache, declined in 0f and 8l); the secrets check passed, no key shape anywhere in the repository's history; Wordfence's IP banner dismissed, REMOTE_ADDR rechecked) Site Health with no critical issue (14.5), a keyboard-only pass of every page
     (7.2), PageSpeed (Mobile) for Music and Book (8.1; Home and Songs measured, 9v), the
     secrets check (1.5).
  4. 9n, from about 2026-12-01 (two weeks after the switch): cleanup as listed there.
- **Then, after go-live, in this order:** `[x]` 9t (the hamburger menu, done 2026-11-17), `[x]` 9v
  (click-to-load videos, live 2026-11-17, every page good on PageSpeed; its black space above the
  videos fixed the same evening, #74, uploaded and measured on live), **next: 9u** (the form's
  message before the spam check), `[x]` item 5
  (`bin/deploy`, done 2026-11-22 as the template plan's step 1.4: staging and live deployed with
  it, D33's exception ended), item 3's parts 3-3 to 3-9, item 4, item 5b, 9o (restore test), 9q, 9r, 9s, then 6b, 6c
  and 7.
- **Found 2026-11-21 (template plan 1.4a), not yet looked into:** 9w, live's PHP error log
  (Hostinger's `~/.logs/`, one file per site) holds 13 lines, the last four (18 to 20 November)
  "WordPress database error Commands out of sync" on Wordfence's `wp_wfhits` (`wfLog->logHit`);
  staging's holds one, 10 November, a cron reschedule error for Action Scheduler's
  `action_scheduler_run_queue` (`invalid_schedule`, "every_minute"). Read before 9n, so the
  cleanup does not hide a cause.
- **Next, in order (the user, 2026-11-14):**
  1. `[x]` The Privacy Policy review, done 2026-11-15: staging's page rewritten from the
     handbook's model (`customer/privacy-policy.md`, the `videos-scroll` block until the
     click-to-load player, H88) and pasted by the user; live gets it with staging's export (D30).
     Failed emails' copies kept 60 days (FluentSMTP's Delete Logs, set on staging by the user;
     a monthly-check step, `docs/ROUTINES.md` step 8). Facts found: Hostinger keeps 7 daily and 7
     weekly backups, none older than 60 days (its assistant, for this plan), and shows access logs
     for 7 days in hPanel, while documenting no retention for them (its privacy policy says only
     "as long as needed"; its assistant would not answer without a paid plan), so the policy says
     Howard sees them for 7 days and links Hostinger's policy for the rest (2026-11-15); Wordfence 9.1.1 keeps Live Traffic 30 days (staging's setting), its
     blocked-address log one month, and the newest 2,000 login attempts with no time limit (its
     code); Wordfence's own network is left to a link to its policy. Decided: the voice
     "Howard", DTS left out, a reply within 30 days ("usually within a few days"), the host named
     once. Found: staging had two privacy pages; the footer opened WordPress's old draft, since
     its link is a fixed `/privacy-policy/` (item 1b); the user trashed the draft and gave the
     published page that slug, and it is the page set in Settings → Privacy. Left for item 3: the
     handbook's model improved from this page (exact times; failed emails; Wordfence's three
     records, its login attempts uncorrected in the model; the requests listing what is held),
     and whether Wordfence's Live Traffic row count (2,000, which the policy states) is recorded
     in `docs/ENVIRONMENTS.md` and checked on live.
  1b. The footer's Privacy Policy link from WordPress's setting (`get_privacy_policy_url()`)
     instead of the fixed `/privacy-policy/` in `parts/footer.html`, through a small PHP pattern,
     with a browser test that the link leads to the page set in Settings → Privacy (shown failing
     on a planted fault first). On a trial branch with the checks and the review gate, before
     go-live (the user, 2026-11-15). `[x]` Built 2026-11-16, as a render filter instead of a
     pattern (the user agreed): the footer's link carries the class `site-privacy-link`, and
     `hbmusic_link_privacy_policy()` sets its address from `get_privacy_policy_url()`, so a footer
     edited in the Site Editor still follows the setting; with no published privacy page chosen,
     the link is left out. `bin/dev-site` now chooses its Privacy Policy page in Settings, which
     it never did (the old test checked the fixed address and so enforced the flaw).
     `theme.spec.ts` checks the link on every test page; `tests/scenario/dev-privacy-link.sh`
     chooses another page, then none, and restores the setting. Both shown failing on planted
     faults (the filter off; the link kept with no page chosen).
  1c. `[x]` Done 2026-11-16 on staging, all six pages with both overall lights green; each page's
     phrase, title, description, text changes and every check not green with its reason are in
     `records/search.md` (Home and Book searched for; Songs and Music judged not search targets
     by the user; About carries Southern Pines; the Book page moved to
     `/hire-acoustic-guitarist/`). Noted for the Editing Help guide's next change (both copies,
     version 3): the title at the top of the editor is the page's name, which some templates
     do not show on the page; the menu is edited in the Site Editor through the ⋮ beside the
     menu's name, then Edit (by Administrators only, not by Editors).
     The search work (the user, 2026-11-15), before 9c's export, since it changes staging's
     content: every check of the SEO plugin (Yoast 28.8, SEO and readability) green on every
     page, or its reason recorded; the full list of checks taken from Yoast's code first, not
     from memory. Found after the Privacy Policy showed red SEO on every page: no page has a
     focus keyphrase or a search description, though the handbook's H62 has DTS write them at
     launch; the pages' wording (2b, 5f) was settled without a search step. Each page gets a
     brief in `records/search.md` before its wording changes: the search phrase (agreed for all
     six, there), search title, description, address, an outline (the phrase in the first
     paragraph and a heading, about 300 words of content), links to other pages, pictures with
     descriptions. Claude drafts each change, the user approves it and pastes it on staging. New
     addresses on staging before go-live: the menu and links checked, a redirect in the theme's
     list where live had a page there, the dev site's test pages and tests updated, on a trial
     branch. Each check that stays orange or red is recorded with its reason in the page's entry.
     Limits read in Yoast 28.8's code (2026-11-15): the description green from 121 to 156
     characters (120 or fewer "too short", over 156 "too long", none red); the search title
     measured in pixels, green from 400 to 600 (not in characters; H62's "50-60 characters" is an
     approximation); content green from 300 words (headings and lists count, shortcodes and the
     page's title do not); no phrase-in-address check on the front page. Google's URL guidance
     asks for readable words in addresses and does not say they affect ranking.
  1d. The standard takeover (D32, the user, 2026-11-16): the remaining step 9 mapped onto the
     handbook's chapter 8 routine (the parts that apply to a site staying at its host) and chapter
     9's handover to a customer who edits; the user's own Editor login, the customer's role, kept
     apart from DTS's admin account. Read 2026-11-17: chapter 8 is about a new server, so only
     its safeguards carry over (written into 9c, 9j and 9n); chapter 9 is the Handover
     arrangement (the customer runs the site), which Content by customer is not: DTS keeps
     running it, and the customer's login and guide come from chapters 6 and 10. The user chose
     to rehearse chapter 9 anyway (2026-11-17), to see what a handover produces; which of its
     steps are done, done in part or skipped is in step 9's entry ("The handover, rehearsed").
     - 1d-1 `[x]` The mapping written into step 9 (2026-11-17), with chapter 12's launch-day
       checks step 9 lacked (into 9m).
     - 1d-2 `[x]` The handover note drafted (2026-11-17) in `data/records/handover-note.md`, not
       versioned: in one place it maps the site's outside accounts, what each controls, live's
       versions and the routines, which this public repository should not hold together (the
       user, 2026-11-17; a customer's repository would be private). Each section filled where
       the facts exist, else marked with the item that makes them. It found two missing records:
       the settings record (chapter 2) and the status sheet (chapter 12, item 3).
     - 1d-3 `[x]` (2026-11-17, on live at 9f, its login tested) The user's own Editor login, as chapter 6's table gives the customer: its own
       person, a name hard to guess, a strong password set by DTS, two-factor offered. On live
       only, at 9f (the user, 2026-11-17); staging gets none.
  1d-4. `[x]` Drafted 2026-11-17 and accepted by the user; its open items (staging's admin
     email, WordPress Importer and two old themes deleted on staging, the Turnstile account,
     Brevo's list of blocked addresses) are listed at its end, to confirm in the admin. A
     settings record (chapter 2, H99): every setting made by hand in the admin, with its
     date and reason, gathered from the plan's steps, `project-state.yaml` and
     `docs/ENVIRONMENTS.md`; found missing by 1d-2. In `data/records/settings.md`, beside the
     handover note, not in `records/` (the user, 2026-11-17): much of it is security
     configuration (Wordfence's limits, two-factor, the firewall, mail retention) that this
     public repository should not hold together; a customer's private repository would keep
     it in `records/`. Its cost, accepted: no git history, covered by the backup of `data/`.
     Before or with item 3.
  1e. The site's frame belongs to the code (the user, 2026-11-16): found when the call-to-action
     panel's "Book Howard" button kept the old /book/ address on staging after the deploy,
     because staging held its own copy of that template part, saved in the Site Editor at some
     point, which overrides the theme's file and silently stops receiving theme updates (the user
     reset it; the button then worked). The frame (header, footer, the call-to-action panel, the
     page templates, the site-wide colors and fonts) comes from the code; content (pages, their
     text and pictures, the songs) is edited on the site. Checked on the dev site: the Editor
     role, the customer's, lacks `edit_theme_options`, which template parts, menus and global
     styles all require, so customers cannot create such copies. For administrators:
     - ~~a lock in the Site Hardening plugin refusing to save template parts, templates and
       global styles~~ **Not built (the user, 2026-11-17):** only Administrators (DTS) can reach
       the frame, so a lock or a warning would guard against no customer. Designed twice first:
       WordPress 7.1.4's template endpoints check `edit_theme_options` directly
       (`class-wp-rest-templates-controller.php`, 182-195), so a capability-based lock cannot
       work for them; the workable lock (a separate "Frame Lock" plugin wrapping the REST
       permission checks of the template, global-styles and font controllers, `edit_css`
       denied, Site Health detection, a tripwire test) and a lighter warn-and-log version are in
       `docs/planning/template-notes.md`, for an arrangement where customers can reach the
       frame. What stays: the manual check for saved copies below;
     - staging's Header and Footer (and any other template part or template) checked for saved
       copies (a "Reset"/"Clear customizations" option in the Site Editor); each copy's
       differences folded into the code if wanted, then reset, before the export at 9c, since the
       export carries saved template parts to live. `[x]` Checked by the user 2026-11-16: after
       the call-to-action panel's reset, Header, Footer and the three page templates (Pages,
       Page with call to action, Page No Title with call to action) show only Edit and
       Duplicate, so staging uses the theme's files; to repeat just before 9c;
     - `[x]` a check for saved copies in the monthly site check (`docs/ROUTINES.md`, step 9,
       2026-11-17), and later in 9b's deploy checks;
     - a handbook proposal: the frame lives in the code on every DTS site; DTS does not save it
       in the Site Editor, and the monthly check looks for saved copies (no lock).
     Known effects, accepted: customers cannot change the menu or the call-to-action panel's
     wording; both are requests to DTS. `[x]` 2026-11-17, apart from the handbook proposal
     (with item 3).
  2. ~~American English spelling across the project~~ **Skipped (the user, 2026-11-17).** The
     existing British forms stay (134 found that day in 33 versioned files, mostly comments and
     docs; in code only a test variable and two palette display names, `theme.json`'s "Soft grey"
     and "Light warm grey", whose slugs are neutral). New writing is American by the global
     `WORKING_STYLE.md` ("American English spelling", added 2026-11-17); names fixed by outside
     tools stay (PHPStan's `analyse`).
  3. Compare this site with the handbook; each difference becomes a plan item or a recorded
     exception: the deploy path; Simple History and its check of the SEO plugin's fields (H94);
     the theme's presets only (H87); D27's backups against H17; `docs/SITE_CHECKLIST.md` becoming
     this site's status sheet against chapter 12 (D16 replaced by H16), with `records/` (H99); the
     Site Hardening plugin taking unfiltered HTML from Editors and sending HSTS; Wordfence's
     password and username settings; the plugin-set comparison in the monthly check; the
     click-to-load player after go-live (H88). Taken one at a time, 9 parts (the user,
     2026-11-17: each with the user's steps; the deploy path is item 5):
     - 3-1 `[x]` Wordfence's password rules (4.11, H80), 2026-11-17, by the user on staging and
       live: leaked passwords refused for everyone who can publish (was admins only); strong
       passwords already so.
     - 3-2 `[x]` (2026-11-17: deployed to staging with #64; the user's `curl -I` there showed
       `strict-transport-security: max-age=31536000`) Site Hardening 0.2.0: unfiltered HTML for Administrators only (4.10, H79, through
       `map_meta_cap`), and HSTS for a year on HTTPS requests only (3.1, H83; the user chose
       "automatic", not a constant on live). Tested in `dev-site-hardening.sh`, four planted
       faults caught. Left: the user's `curl -I` on staging after the deploy.
     - Then: the theme's presets only (H87); Simple History (H94); backups against H17; the
       plugin-set comparison (H85); the status sheet; the handbook proposals; the click-to-load
       player (H88).
  4. The project's `CLAUDE.md`: "follows version 1", and the type of D32 (Content by customer,
     Brochure, hosted by the customer); the staging exception removed once staging is gone (9r),
     the skipped takeover record recorded as an exception.
  5. `[x]` (2026-11-22: done once for both plans as the template plan's step 1.4; `bin/deploy`
     deployed 91a01ff to staging and live, 9b, 9p, D14 and D33 updated) Rewrite 9b from the handbook's chapter 2 (`bin/deploy` from the user's computer, no deploy
     jobs or keys on GitHub, H8 and H9).
  5b. After go-live (D33; first set "before go-live", the user, 2026-11-15): evaluate an accessibility checker for
     the people who edit pages, which marks problems in color the way Yoast does for search
     (skipped headings, link wording, picture descriptions). Candidates read on WordPress.org
     on 2026-11-15, nothing else verified: Editoria11y (Claude's leaning: made for editors,
     marks problems in the editor, sends nothing to third parties, 1,000+ sites) and Equalize
     Digital's Accessibility Checker (10,000+ sites; its free version also makes "automated
     fixes" and has paid tiers). Through the plugin rules (H12, `AI_SECURITY.md` section 4),
     pinned and tested on the dev site, shown catching planted problems. If one is chosen, the
     Editing Help guide shrinks to what neither plugin knows (templates, sections, the video
     rules, contact).
  6. 9c to 9q: live updated in place (D31), its content from staging's export (D30), its settings
     by hand.
  6b. After go-live (the user, 2026-11-16): promoting the site, step 13 of Google's SEO Starter
     Guide ("Promote your website": word of mouth, social media, community, offline materials
     such as business cards), which the guide also names as the main way new sites are found,
     through links from other sites. For this site, to look at then, each judged by what it
     brings in Search Console rather than assumed: venues the user has played linking to the
     site, the Facebook page pointing to it (and Yoast's "Other profiles", optional), the
     address on cards and flyers. Which of these helps most is not verified.
  6c. After go-live (the user, 2026-11-17): a review of what this public repository's files
     reveal about the site's operation taken together (outside services, alert routes, the
     deploy key's limits, versions), with what to move to `data/` or trim, proposed item by
     item. A one-off: DTS's customer repositories are private (handbook chapter 7); this one is
     public by D17.
  7. Step 10, the move to a new host, before 2028-07-16.
- **Dates and holds:** ~~**2026-12-17:** the accepted npm advisory GHSA-fc5q-39xc-vjpf (picomatch, in the CSS linter's packages; no fixed release on 2026-11-17) reaches its review date in `tools/css-lint/audit-exceptions.json`, and `bin/check` fails from then on: update the linter if picomatch has a fix (Dependabot proposes it), and remove the entry; otherwise the user decides again (the user, 2026-11-17: option b, after it blocked #66).~~ **Settled 2026-11-20:** GitHub withdrew the advisory on 2026-11-18, so npm stopped reporting it and `bin/check` refused the stale exception (#75); the entry was removed, leaving the file empty. Contact Form 7 6.2.5 not onto staging or live before 2026-11-17, and live
  first gets the version staging runs. Live's text names the old service area until go-live
  (D22). The page generator's Music links are old; only the dev previews use it (D30).
- **Open decisions waiting on the user:** the new host (step 10). Smaller, optional items that
  stop nothing are in `resume-state.yaml`, `pending_decisions`.
- **Future, not needed for go-live (D19):** the clip request and setlist plugins (5b to 5d), a
  song search after go-live, the template project (D21) when a second site has a date.
  Before the next site (the user, 2026-11-16): a full evaluation of SEO plugins for the
  handbook's standard (chapter 3 names Yoast), judged against Google's guide and chapter 12's
  9.6: what each writes into pages, its checks and how they match Google, search phrases per
  page in the free version, outside services it contacts, upkeep and upsells. Candidates include
  Rank Math (five phrases per page free; several optional outside services) and The SEO
  Framework (no phrase analysis free), as read on WordPress.org 2026-11-16; not a decision to
  switch. This site keeps Yoast (D25; the theme's page data uses Yoast's hook).
- **No longer stale (item 5 done, 2026-11-22):** step 9's description of deploying through
  GitHub (9b, 9p's "approved deploy job", "the deploy pipeline (3g) points at the live site") and
  D14 are marked as replaced where they stand, their text kept as history; they were replaced by the handbook's chapter 2 (H8, H9: `bin/deploy` from the user's
  computer, no deploy jobs or keys on GitHub). The Current position's earlier text is kept word
  for word in "Earlier positions (archived)" at the end of this plan, not read on resume.

## Decisions

| # | Decision | Why |
|---|---|---|
| D1 | The new theme is a child theme of Twenty Twenty-Five, in `themes/hbmusic-child/`. | `music-lite` is unmaintained; Twenty Twenty-Five is a maintained default theme, and a child theme keeps the site's changes apart from its updates. |
| D2 | `backups/` and `wordpress/` are never changed; experiments run on copies. | They are the only full copy of the old site. |
| D3 | Git versions an allow-list only (see `.gitignore`). | The export holds credentials, database dumps and host account identifiers. |
| D4 | The export's local leftovers (open item 1) are not carried to the new host. | They are local development files, not part of the site. |
| D5 | Commits use the GitHub noreply address, set for this repository only. | Keeps the personal email address out of the history. |
| D6 | The site's domain may appear in notes and plans (`CLAUDE.md`, the plan, `resume-state.yaml`, named `project-state.yaml` until 2026-11-24). | The domain is public; leaving it out protects nothing. Secrets, dumps, host account numbers and server paths stay out of the repository. |
| D7 | Theme code never hardcodes the domain; it asks WordPress (`home_url()`, `get_theme_file_uri()` and similar). | The same theme then runs unchanged locally, on staging and live; a hardcoded domain breaks on every move. Server settings that name the domain live on the server, not in the repository. |
| D8 | Song clips go out only on request, approved with one click by the user (not sent automatically, not published). Fully automatic sending is a possible later change, needing an email confirmation step, limits per address and per day, and spam protection. | The user sees every request (which songs a prospective client wants), bots and forged addresses cannot make the site send mail to strangers, and clips are not handed to unknown people, which keeps the licensing question small. |
| D9 | Each song stores its release year and one of two genres, Rock/Pop or Country. Decades (1970s, 1980s, ...) are worked out from the year where shown. | The user plays rock/pop and country; two genres keep tagging easy. The era dial (5d) weights songs by distance from a chosen year, which needs the year, not only the decade. The old site already grouped its videos by decade. |
| D10 | Each song also stores an energy rating from 1 (mellow) to 5 (high energy); every setlist dial (genre, era, energy) has a "no preference, the user's call" option. | The client can set the feel of the set; energy is how the song lands in the user's own acoustic version, so the user rates it (Claude's pre-filled values are labelled as guesses). Skippable dials keep the page simple and show what the client cared about. |
| D11 | The technical groundwork comes before the content and design session (2b): the local environment, the theme skeleton, songs as data, and the logic of the requests and dials, which a visitor does not see. What a visitor sees waits for 2b. | The user prefers to have the technical parts in place first; 2b then reacts to sample pages built on the real songs and working features, and nothing visible is built twice. **The order is replaced by D19's (2026-11-07):** with the clip and setlist features moved to future plugins, no logic of 5b or 5d comes before 2b. |
| D12 | The local copy runs in Docker Compose, set up in the repository (`compose.yaml`, `bin/local-import`), with this project's ports in the 101xx block, bound to `127.0.0.1`. | It reproduces the live database version, includes a mail catcher, can be read by a reviewer and run the same way in CI; wp-env (the WordPress project's tool) has no mail catcher, a desktop app cannot be reviewed or reproduced. The 101xx block keeps clear of the 80xx and 90xx ports other projects use. |
| D13 | FluentSMTP sends the site's mail, locally to Mailpit and live to the mail service of step 8; it supports plain SMTP and the main services' APIs. | Chosen by the user over WP Mail SMTP: fully free with no paid tier or upsells, and an email log included. Accepted cost: its connection settings live in the database, so the import saves them through the plugin's own code, and `bin/local-mail-check` catches a format change after an update. WP Mail SMTP would have allowed all settings in `wp-config.php` but keeps the log for its paid version. (The check named here became `tests/scenario/mail-delivery.sh`, run by `bin/test`, in step 3e.) |
| D14 | **Replaced 2026-11-22 by the handbook's chapter 2 (H8, H9) and the template plan's T11:** deploys run from the user's computer with `bin/deploy`, GitHub only checks; GitHub's staging deploy, its key and environment removed (template plan 1.4e). Original text: The deploy pipeline is built now, against a staging subdomain at the former host, and re-pointed to the new host at step 9; deploys go through GitHub (checks first, then SSH), not a host's own deploy feature. | Proves the pipeline on a real host early, so the move is routine; a staging target keeps the unfinished theme away from the live site; GitHub-based deploys work with any host offering SSH, so switching hosts means changing three secrets (address, key, folder). |
| D15 | The new site goes live at Hostinger, where the plan is already paid until 2028-07-16; the move to another host becomes step 10, before then. Supersedes the original assumption that the site leaves Hostinger before going live (D14's "re-pointed at step 9" now happens at step 10). | Avoids paying two hosts at once. Hostinger meets the conditions checked on 2026-11-02: PHP 8.2-8.5 selectable, SSH included in the plan, outgoing mail ports open; the pipeline (3g) keeps the later move routine. |
| D16 | `docs/BEST_PRACTICES.md` holds the WordPress-specific practices, as candidates for a shared `~/.claude/WORDPRESS_STANDARDS.md` (alongside the Java and Go files). A rule that seems to apply to every project is only proposed for the global files: Claude asks the user specifically each time and changes nothing there without the user's yes for that change. The first one, "secrets stay out of repositories and output", went into `WORKING_STYLE.md` on 2026-11-02 after the user approved it. (2026-11-03: the file was renamed `docs/SITE_CHECKLIST.md`, since "best practices" could mean coding style or design; it covers security, accessibility, performance and operations. Each item is marked general or WordPress, so if it ever moves, the WordPress items go to the WordPress file and each general item is proposed for a global file on its own. Whether `WORDPRESS_STANDARDS.md` is the right name, next to the coding-style files `JAVA_STANDARDS.md` and `GO_STANDARDS.md`, is decided then.) | The user builds WordPress sites as a service provider, so these practices will repeat in other projects; one shared file avoids copies drifting apart. |
| D17 | The GitHub repository is public from its first push, created only after step 0f (the live site's plugins and PHP updated) and a read of the plan and findings for any weakness of the live site that is still open; branch protection then requires the checks before a merge. | Public gives free branch protection, unlimited Actions minutes and a portfolio from the start; the history search before the push found no personal data or secrets. Publishing an open weakness of the live site would hand attackers a shortcut, and a pushed history cannot be taken back, so the push waits for 0f. Excluding the planning documents instead would mean rewriting the whole history and losing the plan's versions. |
| D18 | The project stays template-ready, and the template for further WordPress sites becomes a project of its own later, extracted from this one into a fresh repository (no history) and offered as a GitHub template repository. Meanwhile, each step that touches something another site would set differently adds a line to `docs/planning/template-notes.md`, and site-specific values stay in settings rather than code. Whether to start the template project is looked at again at the end of step 4. A template for WooCommerce sites comes from a real WooCommerce project, not from this one. | A template designed in advance guesses what is generic; one extracted from a working project starts out proven. Separating generic from site-specific is cheapest while each piece is written. After step 4 the generic part (tooling and theme skeleton) is complete; what follows is this site's own. This repository's history holds the plan and site details, so the template does not inherit it. WooCommerce adds payments, customer accounts and orders, with their own rules. **The timing is replaced by D21 (2026-11-07).** |
| D19 | Features become separate plugins (the user, 2026-11-07). The song list plugin (5a) is built now, with a general name and nothing specific to this site, so it can be changed on its own, added to a site or not, and shared. Clip requests with emailed clips (5b, 5c) and setlist preferences (5d) are future plugins, not needed for go-live; each needs the song list plugin and adds its own fields to songs (the clip; year, genre and energy). Video is always linked from YouTube, never stored on the site. Go-live has a plain booking form (5e). The order: 5a → 5a-2 → 2b → the visible parts of 5, with 5e → 6 → 8 → 9 → 10. | Year, energy, approval, expiring links and a real cron job existed only for those features. A site that wants only a song list never sees their fields, the plugin stays small enough to share, and the unmaintained old theme leaves the live site sooner. D8, D9 and D10 stay as the design of those future plugins. |
| D20 | The old-site copy is removed after the songs are converted (5a-2): `compose.yaml`, `bin/local-import`, the `local` test group, and what was built only for it (FluentSMTP's local setup, its script, tests and stubs). `backups/`, `db/` and `wordpress/` stay untouched. Replaces D12's old-site copy, not its Docker Compose and port choices, which the dev site keeps. FluentSMTP stays the live site's mail plugin (D13). | The copy assumed the rebuild needed the old site running locally and mail tested there. Since step 4 the new theme has its own dev site, the real old site is still online to look at, and the copy's tests check a frozen dump that no theme work can break. |
| D21 | The template project starts when a second site has a date, not now (the user, 2026-11-07). `template-notes.md` keeps collecting what it must set differently. | Built after go-live, it starts with the plugin setup, live deploy and mail already proven, without 2-3 hours of carrying them over and a second repository to keep updated. Plugins in their own folders keep separation easy later. |
| D23 | The site's look is "On Stage" (the user, 2026-11-07, chosen from three looks built on the real photo, logo and draft wording): a black page in which the photo blends, warm white text, and green from the logo for buttons and the booking band, using the parent's Manrope font. It lives in the child theme's `theme.json` and `parts/`. Wording is refined later in the admin. The current 885-pixel photo is used, without upscaling. | The user preferred it to the warm cream and black-and-white looks. Styles stay in `theme.json` (checklist 6.1), so no separate CSS file and no Stylelint yet; a CSS file would bring that up again. |
| D24 | Site mail goes through a mail service, Brevo, connected by FluentSMTP (D13), for this site and as the pattern for every site (the user, 2026-11-07). Brevo's retention rule is set to 3 months and its email previews stay off. FluentSMTP keeps copies of failed mail only; requests that arrive are kept in the user's Gmail. | Gmail through Google's API was tried first: publishing the Google app needs a public home page and privacy policy, which a site that is not yet live does not have, and a Google project per site. A mail service needs only DNS records, the same before and after launch. Brevo over SMTP2GO: its delivery records are kept as long as the retention rule says, where SMTP2GO's free plan shows 5 days. |
| D25 | The plugin set for go-live (the user, 2026-11-09): Wordfence stays; Yoast SEO stays, and also runs on staging and on the dev site (pinned and checked against WordPress.org's checksums, like Contact Form 7), with tests of what it is set to do; UpdraftPlus stays as the off-site backup, its destination, schedule and encryption set at step 8; Hostinger's auto-updates plugin and mu-plugin stay while the site is at Hostinger (D15); FluentSMTP (D13, D24), Contact Form 7 (5e) and Song List (5a) as chosen. | Wordfence alone gives two-factor login and the firewall. Keeping Yoast keeps its settings if step 9 updates the live site in place; on staging and the dev site it is checked before live, like every other plugin. Hostinger backs up the live site daily (the user, 2026-11-09), but at Hostinger, and checklist 12.1 wants a copy off the server. **UpdraftPlus is replaced by D27 (2026-11-09):** backups by hand, and UpdraftPlus removed. |
| D26 | The security headers and the small hardening settings come from a generic plugin, `plugins/site-hardening/` (option B, the user, 2026-11-09), not from the server's `.htaccess` (option A): the headers on visitor pages (checklist 3.2), Yoast's version comment off (3.6), XML-RPC refused (4.4), Application Passwords off (4.7), and `Update URI: false`. The policy's outside sources are a setting each site adds (here, in the child theme), each with its reason; a malformed one is left out and reported. The dev site sends its headers only through the plugin; `config/security-headers.conf` is removed. PHPUnit still waits (the user: not yet); the refusal is tested through the dev site. | It deploys with the code, follows a host move unchanged, and the dev site tests the same path live uses; `.htaccess` lines would be pasted by hand on each site, outside the deploy, and LiteSpeed's support for the file's conditions was never confirmed. Security belongs in a plugin, not the theme (checklist 5.4). Static files (images, CSS) get no policy, which matters little since they run no code; the REST API sends its own `nosniff`. |
| D27 | Backups (the user, 2026-11-09), replacing D25's UpdraftPlus: Hostinger's daily backups for everyday trouble (a bad edit or update), and an off-site copy kept by hand: after content changes, and at least monthly, the user exports the live site's content (Tools → Export → All content) into `data/exports/`, saves new pictures' originals into `data/photos/`, and keeps `data/` itself backed up off the computer. Every setting is recorded in the plan as it is made, so a rebuild can redo it. UpdraftPlus is removed from live, with its old backups. Revisited when several sites make the habit unmanageable: then UpdraftPlus Premium (about $70-95 a year for 2-10 sites, per its pricing pages) or Duplicator across all of them. | The free UpdraftPlus does not encrypt (its settings page offers encryption only with Premium, and nothing in it answers its encryption hook), so its off-site copy would carry the site's password hashes, two-factor secrets and keys unencrypted. The content export holds no keys or passwords. The site's code is on GitHub and its pages, songs and photos in `data/`, so a total loss of Hostinger costs a few hours of rebuilding, not the site; Premium was not worth it for one site. Checklist 12.1 (automatic) and 12.2 (encrypted) are deliberately not met as written. |
| D22 | The site is built around one visitor, someone deciding whether to hire the user for an event (the user, 2026-11-07). Five pages: Home, Music (replaces Video and the empty Audio page), Songs (the address stays `/songlist/`), About, Book (replaces Contact). `/video/`, `/audio/` and `/contact/` redirect to the new pages; the sidebar and the empty "Audio and Video" page go. The service area is now Fayetteville, North Carolina, and surrounding areas, including Southern Pines, not the Mid Ohio Valley. | Every page then helps a visitor hear the user and make contact. The live site's text, tagline and search details still name the old area, and the inventory (step 2) describes that old text. |
| D29 | The site's CSS is held to the same coding standards as any code (the user, 2026-11-11), and is structured for the template (D18, D21), which serves any relatively static site without commerce. **Two layers:** the site layer is `theme.json` (palette, font, design tokens in `settings.custom`, element and block styles); the generic layer is `themes/hbmusic-child/assets/css/components/`, one commented file per component, named by structure, not subject (`site-hero`, `site-section`, `site-features`, `site-cta`, `site-media`, `site-measure`, `site-form`), using only the tokens and loaded only where its block appears (`wp_enqueue_block_style()`). The song table's styles belong to the Song List plugin, which stays a plugin for musicians. **Linting:** Stylelint 17 with `stylelint-config-standard` and the WordPress CSS standards' formatting rules in `tools/css-lint/stylelint.config.mjs` (option B, the user), run by `bin/check` with an npm audit, kept current by Dependabot and `bin/tools-update`. Replaces D23's "no separate CSS file, so no Stylelint yet". | The first draft was one minified string in `theme.json`: no comments, repeated magic numbers, `!important` against WordPress's layout, everything loaded on every page, and no linter, although every other kind of code here has one; CSS fails silently, so typos and invalid values go unseen without one. `@wordpress/stylelint-config` was not chosen: every release since mid-2026 depends on WordPress's editor packages (React included), 184 packages against 119. `@stylistic/stylelint-plugin` (tab indentation and other formatting) has a single maintainer, accepted because it is pinned, waits 7 days, runs no install scripts and runs only in a container that sees the code read-only; looked at again with each of its updates. Notes towards a global CSS rule collect in `docs/planning/css-standards-notes.md`; proposing it is a to-do after this work. |
| D28 | The admin and login pages get no Content-Security-Policy of the site's own (the user, 2026-11-11); they keep what WordPress 7.1 sends there (`X-Frame-Options: SAMEORIGIN`, `frame-ancestors 'self'`, a referrer policy). | The admin's script rules would need `'unsafe-inline'` and probably `'unsafe-eval'` (the block editor, Yoast's analysis), which take away most of their protection; the cheap rules (`object-src`, `base-uri`, `form-action`) help only after a script is already running. Wordfence's and FluentSMTP's admin screens exist only on staging and live, so a policy could not be tested on the dev site, and one that breaks after a plugin update can lock the user out of the screen needed to fix it. The one path from a visitor into the admin, failed booking emails shown by FluentSMTP, relies on the plugin escaping them; what protects it is prompt updates (8j), few admins and two-factor login. Looked at again if the site adds accounts or plugins that show visitors' input in the admin. |
| D30 | Live gets its content from staging (the user, 2026-11-12, option A): staging's pages, songs, menu and booking form are exported there (Tools → Export) and imported into live (Tools → Import), exactly as the user finished them on staging; live's settings (Yoast, the site icon, the booking form's keys and From/To, mail, Wordfence, avatars) are set by hand from step 9's checklist, and the hero photo is uploaded to live once by hand, since live cannot fetch files from password-protected staging. The page generator's import file (`data/content/`) is no longer the source for live; the generator stays a dev tool (previews). Whether live's WordPress is updated in place or installed fresh stays step 9's own question. | Staging is where the content was finished (wording, videos, alt text, templates chosen), so nothing is retyped and the generator's copy cannot bring back what was corrected there. Copying staging's whole database (option B) was declined: it would also carry staging's address (to rewrite everywhere), test entries, staging's mail and spam-protection settings and admin account, and overwrite live's own Wordfence and two-factor setup; more to go wrong, harder to see. Many of live's settings differ from staging's anyway (address, keys, sender). |
| D31 | Live's WordPress is updated in place, not installed fresh (the user, 2026-11-12, option A): the new theme, plugins and staging's content (D30) go onto the running installation; the old pages are moved to the trash just before the import so their addresses are free, and the old theme, old pages, revisions and the old admin account are removed afterwards. Step 9 runs in four stages: preparation with live untouched, setup on live behind the old look, a short switch, then checks and cleanup. | Keeps live's Wordfence setup (two-factor login, the firewall in Extended Protection, the login limits, the alerts), Hostinger's update plugin and the site's addresses, and the site stays up throughout. A fresh install would redo all of that by hand, take the site down meanwhile, and save only one round of cleanup. |
| D34 | Faster code changes (the user, 2026-11-17: "I need to be able to make changes faster"): (a) the zip for live is built as soon as the merge is done, not after staging's deploy; (b) a merge to `main` deploys to staging without running `check` and `dev-site` again (`.github/workflows/check.yml`); (c) before a commit Claude runs `bin/check` and the browser tests of the part changed, leaving the full `bin/test` to GitHub's required `dev-site` job (the project's `CLAUDE.md`). | A small code change took about 15 minutes from ready to live, the full tests running three times (locally, for the pull request, again on `main`); about 8-9 minutes now. Safe because `main` is protected: a pull request must pass both checks and be up to date with `main` (strict) before it merges, so the merged code is the code tested. The weekly run and the "Run workflow" button still run the full checks on `main`; a failure in another part of the site shows on GitHub a few minutes later instead of locally. |
| D33 | Go live as soon as possible (the user, 2026-11-17): before go-live only item 3-2's staging check, Contact Form 7 6.2.5 on staging, and step 9 from 9c; everything else after (the Current position's order). The code reaches live the first time by a hand upload of zips built from `main` (9b, option b), and `bin/deploy` (item 5) is built after go-live. A temporary exception to the handbook's chapter 2 (H8, H9), ending with item 5. **Ended 2026-11-22:** `bin/deploy` deployed `main`'s 91a01ff to staging and then live (template plan 1.4e); every later change reaches live that way. | Saves 6-10 hours before go-live; the first install is one step in any case, and live changes rarely in the first weeks. None of the deferred items changes what visitors get or the site's safety on day one; the user is the only editor. Building `bin/deploy` first (option a) was declined. |
| D32 | This site is treated as DTS's standard takeover of a live site, to be handed to a customer who edits it (the user, 2026-11-16). Type: Content by customer, Brochure, hosted by the customer (Hostinger, prepaid to 2028: the one exception kept). The takeover evaluation and takeover record (handbook chapter 8, H32, H37) are skipped, an exception recorded with its reason: the user built the old site and made every change since, so there is no other builder's work to vouch for; the untouched export of 2026-11-02 stays in `backups/` as the site as found. The rebuild so far is the "rebuilt, content kept" outcome. Staging on the host is the build's temporary preview, where the user approves the new site as the customer; it is removed after go-live (9r), and from then on changes and updates go through local staging (H7). The user edits as the customer, with an Editor login; DTS's admin account stays separate. Replaces "Fully managed" and the staging exception in the project's `CLAUDE.md` (item 4). | The first real site should test the standard path, not a special case; the user will edit it the way customers do. The takeover record would only document what the user already knows; recreating it from the export would cost an hour or two for nothing new. |

## Steps

0. **Secure the old live site** (urgent while it is online; open item 1). Status: `[x]`
   - 0a. Admin account: new password, two-factor login, real email, only account. `[x]` 2026-11-02
   - 0b. Header-only check of the leftover paths: five returned 200 (zip with 73,947,771 bytes,
     `local.sql`, `local-site.json`, `conf/`, `logs/`); `local-xdebuginfo.php` returned 500.
     `[x]` 2026-11-02
   - 0c. The user deleted the six items in the host's File Manager; the check again returned 404
     for all, with the home and login pages still 200. `[x]` 2026-11-02
   - 0d. The live secret keys and salts match the exposed zip's `wp-config.php` (five of eight
     compared, all the same; the database login differs). The user replaced all eight with new
     ones from the WordPress.org generator; home and login pages still 200. The next login asked
     for no 2FA code: Wordfence's remember-device setting (on, 30 days) uses its own key, not the
     WordPress salts, so the remembered device stayed valid. `[x]` 2026-11-02
   - 0e. ~~The host's access logs, for downloads of the leftovers.~~ Dropped by the user
     (2026-11-02): everything the leftovers exposed was already treated as known to others and
     replaced, so the logs could not change any action; they also cover only a short recent
     period of an exposure that lasted since at least 2025-01.
   - 0f. Plugin updates on the live site (found 2026-11-02): WordPress 7.1.4 is current, but
     Wordfence 8.0.5 (latest 9.0.2), Yoast SEO 28.1 (28.8), UpdraftPlus 1.26.13 (1.26.14) and
     the inactive Twenty Twenty-Five 1.2 (1.5) are behind; ~~Hostinger's updater updates
     only WordPress itself~~ (corrected 2026-11-10, 8j: hPanel's "Smart auto-updates" manage
     WordPress, themes and plugins, and turn off WordPress's own updates). Then the PHP version: hPanel shows 8.1 (2026-11-02), without
     security fixes since the end of 2025 and no longer selectable once changed; ~~the version
     applies to every website on the plan, so the staging site (3g) shares it~~ (corrected
     2026-11-03 in 3g-1: each website has its own version; the new staging site started on 8.3
     and was set to 8.4. A PHP upgrade can therefore be tried on staging first). Sequence: (1) the
     user takes a fresh Hostinger backup (Files → Backups → Generate new backup; one per 24
     hours) and downloads it into `backups/2026-11-02/`; (2) the user updates the plugins in
     Dashboard → Updates; (3) the user selects
     PHP 8.4 in Websites → Manage site → Advanced → PHP Configuration; (4) Claude checks the
     pages and the login. A restore undoes (2) but not (3): the PHP version is not in the
     backup, so a PHP problem is fixed by choosing 8.3 or 8.2. Already tested: the local copy is the old site on PHP 8.4, all pages
     200, one deprecation notice. Done 2026-11-02: the backup (files, database) checked
     complete and containing the day's security changes, made read-only in
     `backups/2026-11-02/`; Wordfence 9.0.2, Yoast SEO 28.8, UpdraftPlus 1.26.14, Twenty
     Twenty-Five 1.5; PHP 8.4.27; all public pages, the login, the admin and the sitemap 200,
     no PHP error text, 108 songs with artists. `[x]` 2026-11-02
   - 0g. The old staging copy (`/staging/`, found during the public-repository read-through):
     its login page answered publicly, with no Wordfence or two-factor login, Yoast SEO 24.2,
     and the live login name. Its database was downloaded (read-only in `backups/2026-11-02/`),
     then the user deleted it with Hostinger's staging tool; all `/staging/` paths now 404,
     the live site unaffected; the user confirmed its database is gone too. Open item 2
     settled; step 7 no longer needed. A correction on
     the way: WordPress password hashes are salted, so comparing them cannot tell whether two
     passwords are equal; an earlier remark that the exposed `local.sql` did not reveal the live
     password was not justified (irrelevant for the live site since its password changed on
     2026-11-02; any other place using the old password needs a new one). `[x]` 2026-11-02

1. **Project setup.** Layout, the project's `CLAUDE.md`, allow-list `.gitignore`,
   `project-state.yaml`, git. Status: `[x]` 92dd157
2. **Inventory the old site.** What `music-lite` shows (pages, menus, widgets, customizer
   settings, any shortcodes) and what `music-lite-child` changes (open item 4); the result is the
   list of what the new theme must cover. Needs only `db/` and `wordpress/`, no running site.
   Comes before step 3 because what it finds (plugins that must run, forms, embeds) shapes the
   environment. Findings: [findings/step-02-inventory.md](findings/step-02-inventory.md);
   `music-lite-child` is empty, so open item 4 is settled. Status: `[x]`
2b. **Content and design session.** First the content: what each page is for and what a visitor
   booking a musician needs to find fast, including the booking form (5e); the request pages of
   5b and 5d are future work (D19). Then 2-3
   visual directions as clickable sample pages with the real content and photos, for the user to
   react to; the chosen one becomes the child theme's `theme.json`. *Why:* the user does not yet
   know what the site should look like, and choosing from real examples is easier than
   describing a look. Found in the review of 2026-11-07, for this session:
   - **What someone booking needs:** listenable music (the Audio page is empty), event types and
     service area, testimonials, a clear way to book on a phone, a Google Business Profile, and
     whether to have analytics at all.
   - **A quicker way to choose:** Twenty Twenty-Five ships 8 style variations (counted in the
     exported 1.2) that can be tried on the real content before building any sample by hand.
     Twenty Twenty-Six could not be checked then; compare it here.
   - **Design lives in files (rule for this project from here on):** edits saved in the Site Editor
     go into the database and override the theme's files, so a later deploy can seem to do nothing.
     Design changes go through the theme's files; a Site Editor trial is copied into them and reset.
   - **The user's answers (2026-11-07):** all kinds of events are welcome; the area stays as in D22;
     no testimonials for now (the user may check Facebook for some later); the user chooses the
     videos later; a newer photo is coming (corrected 2026-11-11: there is none; the site keeps its
     one photo, 5f); the email address stays, and no phone number is shown.
     The Book page's form (5e) emails the user when a visitor sends it, beside the address and
     Facebook link.
   - **Done 2026-11-07:** the pages (D22) and the look (D23). Not versioned: web-sized images in
     `data/photos/web/`, the three looks' screenshots in `data/design-samples/`. The pages
     themselves continue in 5f.
   Status: `[x]` f47fd0d
3. **Local environment.** Choose how to run the site locally from `db/` and a copy of
   `wordpress/` (the database import needs the site URL replaced), and the test tools for each
   level of `TESTING_APPROACH.md`, covering what the step 2 inventory found. Includes a local
   mail catcher, so the request form's emails can be tested without sending real mail. Record
   them in the project's `CLAUDE.md`. Chosen by the user: Docker Compose (D12). Status: `[x]` (3c folded into 4, 3h dropped, 3i optional and open)
   - 3a. **The stack and the import.** `compose.yaml` (WordPress 7.1.4 on PHP 8.4, MariaDB
     11.8.9 as live, Mailpit, WP-CLI), ports 10100 and 10101 on `127.0.0.1` only, `.env` from
     `.env.example` with random secrets, `bin/local-import`. The old site's files go from the
     read-only `wordpress/` straight into a volume, so nothing is written into the project
     folder. Verified: all pages 200, no live-domain references, only Yoast active, no
     password in the output (a first run printed the local admin password through WP-CLI's
     `--prompt`; fixed and the password replaced). The import empties what the local copy does
     not need: Wordfence's logs and caches (visitors' IP addresses), the live login's
     two-factor secret and sessions. It checks every setting first and stops with a clear
     message when `.env` is missing but the database volume exists. One PHP deprecation notice from
     `wp-includes/formatting.php` (`ltrim()` given null), probably the old theme on PHP 8.4;
     caller not traced, not fixed (the theme is replaced). Status: `[x]` 7555e34
   - 3b. **Mail into Mailpit (D13).** The import installs FluentSMTP at a pinned version
     (`FLUENT_SMTP_VERSION`), checks it against WordPress.org's checksums, and saves a Mailpit
     connection through the plugin's own save code (`local/wp-cli/configure-fluentsmtp-mailpit.php`,
     which refuses to run outside a local environment). `bin/local-mail-check` (moved to `tests/scenario/mail-delivery.sh` in 3e) sends a message
     with a unique marker and waits for it in Mailpit. Failures met and fixed on the way:
     `declare( strict_types=1 )` is rejected under `wp eval-file`; WP-CLI had no writable cache
     folder; the import's error message now names the failing step. The check also failed, as
     it should, while FluentSMTP had no connection. The port setting is checked to be 1-65535. Status: `[x]` f389f76
   - 3c. **File-permission check:** folded into step 4 by the user (2026-11-02): the import
     keeps container-written files in volumes, so the theme folder mounted in step 4 is the
     only thing left to test, and it exists only then.
   - 3d. **Code-quality tools in a container.** `composer.json` and `composer.lock` (tools only,
     never deployed), `phpcs.xml.dist` (WordPress Coding Standards, prefix and text domain
     `hbmusic`), `phpstan.neon.dist` (level max, PHP 8.4, WordPress 7.1 stubs), `bin/check`
     (all checks in one run). The editor's SonarQube rules `php:S100` and `php:S105`, which
     contradict WordPress style, are off in the user's VS Code user settings (the extension
     ignores a project's `.vscode/settings.json` for rules; a first attempt there had no
     effect and was removed). Versions: PHPCS stays on 3.x because WPCS 3.4.1 requires it; PHPCompatibility is
     left out (its released 9.x knows PHP only up to 7.4; PHPStan's PHP 8.4 setting covers
     much of it); the WP-CLI stubs are hand-written in `tools/phpstan/stubs/`, because
     php-stubs/wp-cli-stubs 2.12.0 accepts WordPress stubs only up to 6.x (replace when it
     supports 7.x), and FluentSMTP publishes none. Verified: all checks pass; planted faults
     (unprefixed function, unescaped and unsanitised input, a type error, two shell mistakes)
     made PHPCS, PHPStan and ShellCheck fail as they should; files Composer wrote belong to the
     user and none is world-writable. Review fix (MEDIUM): each tool container sees only the
     files its step needs, never `.env`, `db/`, `backups/` or `wordpress/`, with
     `composer.lock` read-only; `bin/tools-update` is the deliberate way to update the lock.
     Proven by listing what each container sees. Accepted LOW items: hand-written stubs can
     drift (each names its source); `composer:2.11.1` is days old; PHPCompatibility waits
     for its version 10. Status: `[x]` 14e8788
   - 3e. **Test levels.** `bin/test` runs the scenario checks (`tests/scenario/`, bash with a
     shared `lib.sh`; bats was not used because its container would need the Docker socket):
     mail delivery (moved from `bin/local-mail-check`) and the configuration script's safety
     stops (not local, missing setting, invalid port, nothing saved), the MEDIUM finding
     deferred from 3b. Then the browser tests (`tests/e2e/`, Playwright 1.64.1 in its official
     container on the host network, seeing only `tests/e2e/`): menu entries and pages, no
     reference to the live site on any public page, all 108 songs with artists. `bin/check`
     gained a TypeScript check (7.0.2, strict) and an npm audit; `bin/tools-update` updates
     the npm lock too; tools are called with `npx --no-install`. Changed by the user's
     decision: PHPUnit moves to 5a with its first real tests; axe accessibility checks to step
     4. Verified by planted faults: each browser test, the guard scenario and the TypeScript
     check failed on a fault and passed after restoring. On the way: two planting commands of
     Claude's were wrong (a menu named instead of its ID; WP-CLI lists menu items only with
     the theme loaded); the live-domain test first checked only menu pages, so a page removed
     from the menu escaped it; it now checks a fixed list of all public pages. Review fixes:
     `npm ci --ignore-scripts`; the image versions in one file (`tools/versions.sh`), with a
     check that the Playwright image and package match; `instanceof` instead of casts; Compose
     output kept out of failure messages. Accepted: the Playwright container's host
     networking (needed to reach the site). Status: `[x]` 69ace60
   - 3f. **Checks in GitHub (D17).** `.github/workflows/check.yml` runs `bin/check` on every
     push to `main` and every pull request: read-only repository access, the checkout action
     pinned by commit (v7.0.1), the token not kept, a 20-minute limit, older runs cancelled.
     `bin/check` gained actionlint (1.7.12) for the workflow files; shown to fail on a planted
     typo. `bin/test` stays local until step 4 (it needs the local copy built from the backup;
     the new theme's browser tests will run on a fresh WordPress with scripted content). The
     history search before the first push (31 commits) found no personal data or secrets.
     The user's plan is GitHub Free, where branch protection exists for public repositories
     only. Review fix: a weekly scheduled run, so the audits catch new advisories without a
     code change. Follow-up after the first push: Dependabot update pull requests for the
     GitHub action, Composer and npm (the images in `tools/versions.sh` and `compose.yaml`
     stay manual). Public repository created and pushed on 2026-11-02 after step 0f and the
     read-through (D17): https://github.com/hbuie112358/hbMusic_wp_site; the first run passed
     all 11 checks in about a minute; branch protection on `main`: the `check` workflow
     required and up to date, also for administrators, no force-push or deletion, linear
     history. Status: `[x]` aa2f1f2
     - **Follow-up: Dependabot** (`.github/dependabot.yml`). Weekly, it proposes updates of the
       checkout action, the Composer tools (one grouped pull request) and the browser tests' npm
       packages (one grouped pull request), each as a pull request that runs `check` and waits for
       the user; it never merges. New releases are proposed only after 7 days (hijacked releases
       are usually pulled within days). Dependabot alerts and security updates are switched on
       in the repository settings (2026-11-02): an advisory against a pinned version raises an
       alert and a fix pull request at once, without the wait. Left out on purpose:
       PHP_CodeSniffer 4 (WPCS needs 3), minor and major updates of the WordPress stubs (they follow
       the site's WordPress version), Playwright (must match its image), and the container images
       in `tools/versions.sh` and `compose.yaml` (by hand; Dependabot cannot read the script, and
       its Docker Compose support was not taken up). Before Claude recommends a merge, it reads the
       release notes and the lock-file changes (`~/.claude/AI_SECURITY.md`, section 4).
   - 3g. **Deploy pipeline to a staging site at Hostinger (D14, D15).** The public GitHub
     repository (D17) (the whole history searched for personal data before the first push; the
     user creates it from commands Claude gives); the checks of 3f run first; then GitHub
     packages the theme and site plugin and copies them over SSH, with a key used only for
     deploying, to a staging subdomain's folder only, checked before copying so a wrong
     setting cannot touch the live site. (The old `staging/` install was removed in 0g; the
     target is a new staging site.) SSH is included in the user's plan (the user enabled it on 2026-11-02 to
     check, then turned it off until this step); Hostinger's SSH port is 65002; the pipeline
     logs in with a key, not a password. PHP comes from step 0f. The new staging site (after the
     old copy's lessons, 0g): a fresh WordPress, not a copy, with its own admin (strong
     password, two-factor login); the whole site behind a server-level password, so its login
     page is not reachable from outside (Hostinger's directory protection, to verify here);
     plugins kept as current as live; not indexed; test data from scripts, no live data.
     Split by the user's choice (2026-11-03), in the order 3g-1 → 3g-2 → the start of step 4 →
     3g-3, since the pipeline needs the theme skeleton to deploy. Found on the way: on
     Hostinger's shared hosting one SSH user owns the whole account, the live site included, so
     an unrestricted deploy key would reach the live site; and no third-party actions are needed
     (the runner has `ssh` and `rsync`). Status: `[x]` (3g-1, 3g-2, 3g-3)
     - 3g-1. **The staging site.** The user, in hPanel: a staging subdomain with a fresh
       WordPress, its own admin (strong password, two-factor login), the whole site behind a
       server-level password, not indexed; PHP 8.4 as on the live site. Claude first
       checks Hostinger's documentation for each part, then checks the result from outside.
       Checked 2026-11-03: the domain's DNS is Hostinger's (`dns-parking.com`), so the subdomain
       needs no outside DNS record; it is created with Websites → Add website as an independent
       site (Domains → Subdomains would make a folder inside the live site); WordPress with the
       site's auto-installer; the password with Password Protect Directories, folder field empty
       for the whole site. Name chosen by the user: `staging.howardbuiemusic.com` (public through
       certificate logs, so the name protects nothing; the password does). Sequence: (1) the
       site with WordPress, an admin name that is not easy to guess and not the live one, a
       strong password, the real email; (2) at once the site-wide password, then Claude checks
       401 on every path, the login page included; (3) inside, "Discourage search engines",
       two-factor login as on live, and a look at what Hostinger's installer added; (4) Claude
       checks from outside: 401 without the password, PHP, no indexing, the live site unaffected.
       Done 2026-11-03: the site was created with Websites → Add website → Build on WordPress →
       Build from scratch (no migration, no AI); the wizard's default admin name `admin` was
       changed. The site-wide password covers every path tried (home, login, admin, REST API and
       its user list, `xmlrpc.php`, `readme.html`, `wp-content/`, `wp-cron.php`: all 401, one
       realm), plain HTTP forwards to HTTPS, and the site has no second, temporary address (the
       Websites list shows only the subdomain). The browser may ask for the site-wide password
       twice, as Hostinger documents. Hostinger's installer had added Hostinger AI, Hub, Reach,
       Tools, Preview Domain (three copies), Smart Auto Updates (two copies) and LiteSpeed Cache;
       all deleted by the user (cause of the copies not known; to look at over SSH in 3g-2).
       Wordfence installed with auto-updates on; its firewall optimization skipped on staging
       (it edits `.htaccess`, which holds the site-wide password; see step 8). Two-factor login
       (Wordfence → Login Security, tab Two-Factor Authentication; the roles are on the Settings
       tab) active for the admin and required for the Administrator role; tested by logging in
       again. "Discourage search engines" on. Themes: Twenty Twenty-Five active (Twenty
       Twenty-Three and Twenty Twenty-Four to be deleted). PHP: the site started on 8.3.36, set
       to 8.4.27 like live (step 0f corrected: the version is per website). HTTPS: a Let's
       Encrypt certificate for the subdomain, valid until 2027-02-01. The live site answered as
       before throughout. Status: `[x]`
       - **The site-wide password stopped working (2026-11-10):** every login was refused
         (401), new users included. Cause, found by Claude and confirmed by Hostinger's
         specialist: hPanel's Password Protect Directories now writes SHA-512 (`$6$`) entries
         into `.htpasswd`, which this server cannot verify; the older APR1 (`$apr1$`) entries
         work (a test user: 401 with hPanel's entry, 200 with an APR1 entry of the same
         password). Hostinger passed it to its team. Found on the way: `.htaccess` held
         duplicate and stale `PWPROTECTID` blocks (Hostinger's agent left one), a malformed
         `.htpasswd` line, and File Manager's editor showing an old copy of a file (reopen it
         before editing). **Until Hostinger fixes it, no user is added or changed through
         Password Protect Directories:** the user makes the line on the user's own computer
         with `openssl passwd -apr1` or `htpasswd -n <name>` (both ask for the password
         unseen; never `htpasswd -nb`, which puts it on the command line) and pastes it into
         `.htpasswd` in File Manager. The user's own login and `github-check` were remade
         that way, the test user removed; Claude checked from outside: 401 without a
         password, 401 for the removed test user, 403 for `/.htpasswd` and `/.htaccess`, and
         the user's login works through to WordPress and two-factor.
     - 3g-2. **A restricted deploy key.** The user creates the key on the user's own machine, so
       the private key never passes through Claude or the chat. Its public key is added to the
       server's `authorized_keys` limited to `rsync` into the staging site's theme and plugin
       folders (`rrsync`, if the server allows it; otherwise another safeguard before the key
       goes into GitHub). The server's identity is pinned, and a GitHub environment "staging"
       holds the secrets. Claude checks that the key cannot open a shell or reach the live
       site's folders. Done 2026-11-03, the user running every server and key command, Claude
       writing them and reading the masked output:
       - **The server:** rsync 3.1.3 and Python 3, but no `rrsync` and no Perl (rsync 3.1.3's
         `rrsync` is a Perl script). hPanel offers "Add SSH key" but no switch for SSH password
         logins and no IP allowlist, so the SSH password (shared with FTP) stays the only
         barrier to a shell on the account: it was made long and unique. The duplicate plugin
         copies of 3g-1 were gone; `.dbdumps` is empty. Staging's `mu-plugins/` held Hostinger's
         auto-updater (as on live, kept) and `hostinger-preview-domain.php` (a temporary-address
         feature, always loaded, not on live): deleted by the user, the lock and the live site
         checked afterwards.
       - **The restriction, without `rrsync`:** rsync's daemon mode over SSH. The key's line in
         `~/.ssh/authorized_keys` is `restrict,command="rsync --server --daemon
         --config=~/.deploy/rsyncd-staging.conf ."`; the settings file (outside the web folders)
         names one destination, `staging-child-theme` = staging's
         `wp-content/themes/hbmusic-child` (exactly that folder, so a deploy that tidies its
         destination cannot touch the parent theme), with `list = no`, `munge symlinks`,
         `incoming chmod` (web permissions), one connection at a time and a log. The plugin's
         destination is added at 5a. The empty `hbmusic-child` folder was created for it.
       - **Proven** with the key from the user's computer (`BatchMode`, so no password fallback):
         a shell and another command got only `@RSYNCD: 31.0`; listing destinations showed none;
         an ordinary path to the live site was refused; an unknown destination was refused;
         `../../../` was stripped (the only probe file on the account is inside
         `hbmusic-child`); a normal copy worked with web permissions. The server's log recorded
         each attempt.
       - **The key** (ed25519, no passphrase, for GitHub's unattended use) was made on the
         user's computer; a first one made by mistake on the server was deleted before use.
         It went straight from its file into GitHub's secrets and was then deleted locally; a
         lost or exposed key is replaced, not recovered.
       - **The server's identity:** fingerprint `SHA256:DYKDxoxr9b4vOhY1xphD05FKYXI03SHgfmflIpBvAQ8`,
         seen at the user's first login, at the staging subdomain's address, and again before
         it was stored; the first GitHub run checks it from GitHub's network (3g-3).
       - **GitHub:** environment `staging`, deployments only from protected branches (`main`),
         with the secrets `DEPLOY_SSH_KEY`, `DEPLOY_KNOWN_HOSTS`, `DEPLOY_SSH_USER`,
         `DEPLOY_SSH_HOST`, none at repository level. The port, 65002, is Hostinger's standard
         one and goes into the workflow file. The account's username and server address are in
         the secrets only, never in the repository.
       Status: `[x]`
     - 3g-3. **The deploy workflow.** After `check` passes on `main`, never for pull requests:
       it refuses unless the target folder holds a marker file naming it as staging, copies only
       the allow-listed folders with `rsync`, and ends with a smoke test (the staging site
       answers, behind its password). Shown to refuse on planted wrong settings. Comes after the
       child theme skeleton of step 4, which it deploys first. Built 2026-11-04, with the
       user's choices: the job `deploy-staging` in `.github/workflows/check.yml` runs after
       `check` and `dev-site` pass, only on `main`, for a push or the "Run workflow" button
       (added), never for a pull request or the weekly run, in the `staging` environment; one
       deploy at a time, never cancelled (runs on `main` are no longer cancelled by newer ones;
       pull requests still are). `bin/deploy-staging` writes the key and the pinned server
       identity to a private temporary folder (strict host checking, no password fallback),
       copies `themes/hbmusic-child/` with `rsync --delete` to the one destination the server
       allows, then checks that staging's folder matches the repository file by file
       (checksums) and that a staging page, opened with a check-only login of the site-wide
       password, shows the child theme active. The marker file was dropped: since 3g-2 the
       server decides the only destination, so no setting in GitHub can reach the live site.
       The check-only login (`github-check`, added by the user in Password Protect
       Directories, remade as an APR1 line on 2026-11-10, see 3g-1; secrets `STAGING_CHECK_USER`, `STAGING_CHECK_PASSWORD`; the address as the
       environment variable `STAGING_URL`, so the workflow names no domain) passes only the
       outer lock, not WordPress's login; it lives as long as the staging site and goes with
       it (step 10), and is replaced if exposed. Proof planned without a test-only switch
       (`TESTING_APPROACH.md`): the key's restrictions were proven in 3g-2; here, the first
       deploy (its page check failing until the user activates the child theme on staging,
       then passing) and a manual run on a throwaway branch, which the environment must
       refuse. Proven on 2026-11-04: the first deploy on `main` (#12) deleted 3g-2's probe file
       and added the three theme files, the file check passed, and the page check failed as
       expected; the strict host check also passed, the server's fingerprint thus confirmed a
       third time from GitHub's network. After the user activated the child theme on staging,
       the re-run passed all checks. On a throwaway branch with the deploy job's "only on main"
       condition removed (a planted fault), a manual run was refused by the `staging`
       environment ("not allowed to deploy to staging due to environment protection rules")
       before the job got a machine, so no secret was handed out; the branch was deleted.
       Status: `[x]` 347ed5c
   - 3h. ~~**No network for the check tools while they run.** `bin/check` installs packages with
     network access, then runs PHPCS, PHPStan, TypeScript, ShellCheck and actionlint in
     containers without it (`--network none`), so a hijacked tool version that slipped past
     the wait and the checks cannot send anything out.~~ Dropped by the user (2026-11-02): on
     GitHub the run is a throwaway machine with no secrets; locally the tools are pinned,
     updates wait 7 days and are reviewed, and the containers already see no secrets, so the
     remaining risk (a hijacked tool reaching the internet or the home network) was judged too
     unlikely for the work. It is a general supply-chain defense, not an AI-specific one: the
     AI risks nearby (injected commands, invented packages, steering through tool output) are
     covered by `~/.claude/AI_SECURITY.md`, sections 1, 4 and 8, which the network setting would
     not affect. Can be taken up again, for example if a check ever handles a secret.
   - 3i. **Evaluate a behaviour-scanning service for update pull requests** (for example Socket):
     it inspects each new package version as it is published (sudden network access, install
     scripts, scrambled code, a new maintainer) and can comment on Dependabot's pull requests
     before a merge. Checked like any dependency first (`~/.claude/AI_SECURITY.md`, section 4):
     who runs it, what repository access it needs, what it costs for a public repository. The
     user decides whether to take it up. Status: `[ ]`
4. **Child theme skeleton.** `themes/hbmusic-child/` with `style.css`, `theme.json`,
   `functions.php`, activated locally on a copy. Includes the
   file-permission check folded in from 3c: files the user creates in the mounted theme folder
   stay owned by the user and are not world-writable (`DEVCONTAINER_SETUP.md` rule 11).
   The browser tests gain an accessibility check (axe) and a check that fails on any
   Content-Security-Policy violation (`docs/SITE_CHECKLIST.md` 3.2, 6.7, 7.1).
   At the end of the step: the user decides whether to start the template project now (D18,
   `template-notes.md`): decided 2026-11-04, later, after 3g-3, so the template includes the deploy pipeline. Status: `[x]` (4a 0e5ca45, 4b dd9a4da, 4c 80461f7, 4d 350c03c)
   Split by the user's choice (2026-11-04). Found first: activating the theme on the old-site
   copy would break that copy's tests (they check the old theme's menu) and lose the reference,
   so the user chose a second, fresh local site for the new theme, the old-site copy kept as
   it is; the CSP check needs a site that actually sends the policy, or it proves nothing; and
   the checks did not cover `themes/`.
   - 4a. **The theme files.** `style.css` (the header only: "Howard Buie Music", parent Twenty
     Twenty-Five, text domain `hbmusic`, PHP 8.4, WordPress 7.1, GPL-2.0-or-later, no author
     line, all by the user's choice; no domain in the description, the project rule on theme
     code) and `theme.json` (the 7.1 schema and version 3; the design comes in 2b).
     `functions.php` is left out until the theme has its first PHP to hold (loading CSS, or a
     feature): an empty file with only the load guard would be a placeholder. `bin/check`'s
     analysis container sees `themes/` read-only, and PHPCS and PHPStan check it; proven by a
     planted file (an unprefixed function, unescaped and unsanitized input, a type error) that
     made both fail, then passed after its removal. The WordPress coding standards check PHP
     only (WPCS 3.4.1 has no JavaScript or CSS sniffs): ESLint and Stylelint (`@wordpress/scripts`)
     come with the theme's first JavaScript or CSS, and a `theme.json` schema check with its
     content in 2b. Review fix (LOW, fixed at the user's request rather than deferred): a new
     `bin/check` step fails when `theme.json`'s schema version differs from the WordPress
     version pinned in `compose.yaml`, so a WordPress update cannot leave the schema behind
     (the version-free "trunk" schema was not used: it describes WordPress in development);
     proven by a 7.2 schema and a missing schema line. 12 checks now. Status: `[x]` 0e5ca45
   - 4b. **The dev site** (named by the user): a second, separate Compose project
     (`compose.dev.yaml`, `hbmusic-dev`), so it runs alone, also in CI: MariaDB 11.8.9,
     WordPress 7.1.4 on PHP 8.4, WP-CLI, on `127.0.0.1:10102`; the child theme mounted read-only
     into WordPress and WP-CLI. `bin/dev-site` rebuilds it from an empty database each run
     (`wp db reset`, no volumes deleted): WordPress installed, the parent theme Twenty
     Twenty-Five 1.5 installed only if its zip matches the SHA-256 pinned in `tools/versions.sh`
     (WordPress.org publishes no theme checksums; the fingerprint was taken from the download
     and three files compared with WordPress.org's theme repository; user's choice, so section 4
     of `AI_SECURITY.md` is met rather than excepted), the image's other themes and plugins
     deleted, the child theme activated, search engines discouraged, the live permalinks, test
     pages (the old site's page names with neutral text; Twenty Twenty-Five's navigation lists
     them), a fresh debug log, a dev admin. No mail yet (user's choice; it comes with 5b). The
     `.env` handling moved from `bin/local-import` to `tools/settings.sh`, shared by both
     scripts; its safety stop now covers both sites' databases. `bin/test` runs two groups,
     `local` and `dev` (both by default); a group whose site does not answer fails. New
     checks: `tests/scenario/dev-theme-mount.sh` (the permission check of 3c: neither
     WordPress's user nor the container's root can write into the theme folder; on the host
     every file there is the user's and none is writable by others) and
     `tests/scenario/settings-guard.sh` (the `.env` safety stop, run against a temporary path);
     `bin/check` validates both compose files. Proven: the mount made writable (root could
     write), a world-writable file, the site stopped, and the guard removed each made their
     check fail, and passed after restoring from copies; the old-site copy was rebuilt with the
     shared code and all its tests passed. Failures on the way, all in the new code: a first
     planted-fault run tested before Apache had started, so two faults failed for the wrong
     reason (redone, waiting for the site); `run_test` returned success after a failure, so a
     group did not stop when its site was down (fixed); WP-CLI could not rewrite `.htaccess`
     (not needed: the image writes it). Review fix (MEDIUM): the two compose files pin the same
     images twice, so a `bin/check` step fails when they differ (proven with the dev site on
     MariaDB 11.8.8); 13 checks now. Accepted LOW items, each with its moment: files uploaded
     on the dev site would survive a rebuild (none today; if uploads appear, `bin/dev-site`
     empties the uploads folder); `bin/dev-site` deletes every plugin on each build (at 5a, the
     mounted site plugin must be left alone, see 5a); the local admin passwords (settings in
     `.env`, readable only by the user) reach WP-CLI as command-line arguments in both site
     scripts, so they show briefly in the computer's list of running programs (accepted by the
     user: local passwords only, on a single-user computer; handing them over by name with
     `-e` would remove it). Status: `[x]` dd9a4da
   - 4c. **Tests for the dev site.** The Playwright tests run in two projects, `local`
     (`specs/local/`, the old-site copy) and `dev` (`specs/dev/`), each with its own address;
     `bin/test`'s groups run their own. For every test page the dev tests check: it loads
     through the child theme (closing 4a's MEDIUM item: the theme had not been loaded yet); the
     security headers are sent (so the next check cannot pass on nothing); the browser reports
     no Content-Security-Policy violation; axe finds no error at WCAG 2.2 AA. A scenario check
     visits every page and fails on any entry in WordPress's debug log (checklist 6.9). The
     headers live in `config/security-headers.conf` (new folder, allow-listed by the user):
     approach B of the checklist review, on visitor pages only (the admin and login at step 8,
     user's choice); the dev site's Apache reads the file read-only, its headers module switched
     on at start (`a2enmod headers`, user's choice over a custom image). New dependency,
     `@axe-core/playwright` 4.14.0 with `axe-core` 4.14.0 (user's choice), checked first per
     `AI_SECURITY.md` section 4: the exact name in the npm registry, published by Deque (axe's
     makers) since 2021, 19 and 29 days old, no install scripts; added to the lock file with npm
     alone (`bin/tools-update` would also have updated the Composer tools); the lock gained only
     these two. Findings on the way: WordPress core's emoji script starts a `blob:` worker the
     policy refuses, and loads emoji images from WordPress.org's servers; switched off in the
     theme's first `functions.php` by the user's choice (option A, rather than allowing `blob:`
     workers). The header's navigation fell back to WordPress's automatic page list, which nests
     a list in a list (an axe error), because the test content had no real menu: `bin/dev-site`
     now creates one, as the live site will have. axe's failure message now names the
     offending element. Proven by planted faults, each restored: an image without alt text
     (axe failed), an image from a foreign site (the CSP check failed), a PHP warning in
     `functions.php` (the log check failed), the policy header removed (the header test failed
     on every page while the violation test passed, showing why both exist). Checklist 3.2,
     6.6, 6.7, 6.9, 7.1 and 7.5 updated. Status: `[x]` 80461f7
   - 4d. **The dev site's tests on GitHub.** A second job, `dev-site`, in
     `.github/workflows/check.yml`, next to `check` and on the same occasions (every pull
     request, every push to `main`, weekly; the user's choice): the same pinned checkout,
     `bin/dev-site` (a fresh `.env` with new random secrets on GitHub's machine; no backup, no
     secrets), then `bin/test dev`. On a failure, Playwright's traces are kept for 7 days
     through `actions/upload-artifact`, GitHub's own action, pinned by commit (v7.0.2,
     `cf430e03`, 28 days old when chosen; the user's choice). The job becomes a required check
     in branch protection after its first green run (the user's choice). Why on GitHub and not
     only locally: GitHub enforces the gate in front of `main`, on a clean machine, and for
     pull requests that never pass through the user's computer (Dependabot's). Proven on GitHub:
     both jobs green on its pull request (#10; dev-site 1 min 50 s, the permission check also
     passing with Docker as root), `dev-site` then made a required check; a draft pull request
     with a planted fault (#11, images without alt text) turned `dev-site` red on axe's
     image-alt rule while `check` stayed green, GitHub marked it blocked, the traces were
     stored (3.6 MB, 7 days), and it was closed unmerged with its branch deleted. Status:
     `[x]` 350c03c
5. **Rebuild the design and content** in the child theme from the step 2 inventory and the
   step 2b choices (rough; split further after 2b). Known parts:
   - 5a. **The song list plugin (D19).** A plugin with a general name and nothing specific to
     this site (not the theme, so the songs survive a theme change), with a Song type: title and
     artist. The 108 songs are converted from the current Songlist page, where titles and artists
     sit in two separate lists matched only by position. The Songlist page is built from the Song entries.
     *Why:* the user adds songs in the admin instead of editing page text, and can change or
     share the plugin on its own. On the dev site
     (4b), the plugin is mounted read-only like the theme, and `bin/dev-site`'s step that
     deletes every plugin must leave it alone (a LOW item from 4b's review). Built 2026-11-07:
     `plugins/song-list/`, a block in PHP alone (`autoRegister`, WordPress 7.0), no page per song,
     its own PHPCS ruleset, and a check that it names nothing of this site. PHPUnit waits for a
     plugin with real logic. Proven by planted faults. The 108 songs are converted and the user
     checked them (`data/song-list/songs.csv`, not versioned; eight spelling fixes). Deployed with
     the server's new `staging-song-list` destination (#14), and the songs imported on staging with
     WordPress's importer from `data/song-list/songs-import.xml` (first tried on the dev site; a
     second import adds no duplicates). Status: `[x]` faec6a9
   - 5a-2. **Remove the old-site copy (D20),** after the songs are converted: `compose.yaml`,
     `bin/local-import`, `local/`, the `local` test group, the FluentSMTP tests and stubs, and
     their settings. `bin/check`'s checks that read `compose.yaml` move to `compose.dev.yaml`, or
     go where they compared the two sites. `backups/`, `db/` and `wordpress/` stay untouched. The
     `.env` safety stop stays, now against the dev site's database and also on GitHub. `bin/test`
     has no groups now. `bin/dev-site` recreates its WordPress container each run: a running one
     kept pointing at a plugin folder git had removed and recreated, and showed it empty (proven:
     0 files, 3 after a rebuild). The copy's Docker containers, volumes and settings in `.env` were
     then deleted at the user's request. Status: `[x]` b779578
   - 5f. **The five pages (D22, D23).** The real pages are content, entered through the admin: their
     wording and import file are in `data/content/` (not versioned; `build_pages.py` writes
     `pages-import.xml`, five pages and the menu), tried on the dev site, including a second import
     that adds nothing. The dates in that file must be in the past, or WordPress schedules the pages
     instead of publishing them (found in that trial). The photo goes in the Media Library, so the
     user can swap it; the logo ships with the theme (`patterns/site-logo.php`). The policy allows
     YouTube frames. The dev site has neutral pages with the same layouts
     (`tests/dev-content/`), and tests check the logo and one main heading per page; each shown to
     fail on a planted fault. Since done: the import on staging, and the form in place of its
     stand-in (5e). **2026-11-11:** WebP not needed (the inventory's item, checklist 8.2): the
     new site uses one photo, `howard-buie-guitar.jpg`, already 55 KB after 2b's resizing, and no
     other is coming; a photo added later is resized before upload (`docs/ROUTINES.md`, "When
     replacing a picture"). **The site icon:** the logo without its web address, which a 32-pixel
     tab turns into a smudge (`data/photos/web/howard-buie-icon-696.png`, 696 × 696, transparent
     corners), chosen by the user from tab-size previews; set on staging under Settings → General
     → Site Icon and seen in the tab by the user; live at step 9. **The wording, finished by the
     user:** the songs span "six decades" on Home, with the ranges Tom Petty to Pearl Jam and
     Chris Stapleton to Glen Campbell (all four on the song list), and "1959 to 2022" on Songs (the
     list's oldest and newest releases; updated if either end changes); a laid-back dinner set to
     rocking out on Home and Book; Ohio instead of West Virginia in the bands' range, and "sung and
     played" on Home; "over 30 years" kept everywhere (the old live site's "40 years" goes at
     go-live). Changed in `data/content/build_pages.py` (live gets staging's content instead, D30);
     pasted on staging paragraph by paragraph, since a whole-page paste would drop Home's photo.
     Left: the user's video choices (Home and Music). Once a real video is on staging's Music page, the browser
     console is checked there for policy violations, since YouTube was not yet exercised on
     staging (8a). Status: `[~]`
   - 5e. **The booking form (D19),** with the visible parts after 2b: name, email, optional event
     date and message, sent to the user. The form tool is chosen at this step; a maintained
     ready-made plugin first. Needs spam protection, a privacy policy page and a way to test
     its mail on the dev site (`docs/SITE_CHECKLIST.md` 6.4, 10.1, 10.3). Chosen with the user
     (2026-11-07), after trying Contact Form 7 and Fluent Forms on the dev site: Contact Form 7 6.2.4.1,
     with Cloudflare Turnstile and no add-ons. It is about a twentieth of the size (2 MB against 38 MB)
     and keeps no visitor details on the site. The form and mail settings are in `config/`; the real
     keys only in each site's admin. The theme limits its files and Cloudflare's script to pages with
     the form, since by default both load everywhere. Mail goes to Mailpit on the dev site, and
     Cloudflare is simulated in the tests; the real script was proven once with Cloudflare's published
     test keys (widget and token, no policy violation). Eight planted faults were caught. Draft
     privacy policy in `data/content/`, linked from the footer, reviewed by the user. On staging
     (2026-11-07), with the user's real Turnstile keys: the widget stays hidden unless needed (the
     visible "Success" read as if the request had been sent), the spam check passed and the form
     reported the message sent, but no mail reached the user, as the server's own mail is unreliable
     (Findings). Left: real delivery, with step 8's mail service. **Done 2026-11-10:** staging
     sends through Brevo (D24), a real request arrived in the inbox without the visitor's name in
     the subject, and a failed send raises a Pushover alert (step 8, Brevo). Status: `[x]`
   - **Future plugins (D19), not needed for go-live:** 5b and 5c are one clip request plugin; 5d
     is the setlist preferences plugin. Their descriptions below are kept as their design.
     Clips would be short compressed MP3s (about 240-320 KB for 20 seconds).
   - **When release years are added (the user, 2026-11-07):** a song known in two artists' versions
     shows both years, each with its artist. Eight songs today hold two artists separated by " / "
     in the artist field, which can be split when this is built. The field and a one-time bulk
     load are small; the user checks the suggested years.
   - 5b. **Song requests (D8).** The Songlist has a checkbox per song and "select all"; a form
     (name, email, optional event date and message) sends the selection. Each request is stored
     in the admin with its songs and notifies the user; the user clicks "Approve and send", and
     the site emails the visitor links to those songs' clips that expire after a set time. Needs
     spam protection, a privacy policy page, and checked input with protection against forged
     submissions (`docs/SITE_CHECKLIST.md` 6.4, 10.1, 10.3). The form tool is chosen at this
     step. Status: `[ ]`
   - 5c. **Private clips per song.** A short audio clip per song, stored where it cannot be
     reached by a plain URL, and served only through 5b's expiring links. Recording and the
     licensing question for cover recordings are the user's. Status: `[ ]`
   - 5d. **Setlist preferences for a gig.** A separate page from 5b, for someone booking the
     user: pick songs from the list they want played, and set the focus of the rest with two
     dials:
     - **Genre dial:** one slider from Country to Rock/Pop, 0-100% (50/50, 30/70, ...).
     - **Era dial:** "All eras" (every year weighted the same), or a centre year (for example
       1979, a birth year): songs are weighted by a bell curve around that year, highest near
       it and fading smoothly with distance, clearly higher within about 15 years on either
       side; songs further out still count, less. The exact curve is tuned with the real songs.
     - **Energy dial:** from mellow to high energy, with the same moving bell curve over the
       songs' energy ratings (D10). Its wording is chosen in 2b.
     - Every dial has a "no preference, the user's call" option (D10). How the dials combine is
       tuned with the real songs, by checking that suggested sets look like real sets.
     Possible: a live preview of the songs most likely in the set as the dials move (decided in
     2b). Sliders work with keyboard and screen readers (`docs/SITE_CHECKLIST.md` 7.2). Stored
     in the admin with the request, so the user sees what the client wants before planning the
     set. Layout worked out in step 2b. Uses the same form safeguards as 5b. *Why:* lets a client dial in
     the music they want, and gives the user the details before the conversation. Status: `[ ]`
   - 5g. **The look's polish (D29).** Status `[x]`, deployed to staging 2026-11-11 and 2026-11-12
     (#42 to #55). Moved here word for word from the Current position on 2026-11-14:
     **In progress (D29, 2026-11-11):** a subtle polish of the look, on the branch
     `style/subtle-polish`, in stages: (1) the CSS linter in `bin/check` (done); (2) the CSS
     restructured into the site layer and generic components (done: 16 screenshots compared pixel
     by pixel, identical apart from the outlined button now as large as the main one, accepted by
     the user; `component-styles.spec.ts` proves where each stylesheet loads, shown failing on four
     planted faults). After its deploy, staging's Home, Music, Songs and About pages need the new
     class names in their content (`site-…` instead of `hb-…`); (3) the type and spacing
     packages as the user approved them (done): text weight 400 and line height 1.6, paragraphs in
     a new light warm grey (`contrast-soft`, 15.6:1 on black), bold h2s and page titles, the
     features' headings with a short accent rule, one section spacing (`clamp(56px, 8vw, 96px)`),
     the features' columns aligned at the top, and the "Over 30 years" text at a 65-character
     measure through WordPress's own content width (an inner group in the page content, so no CSS
     overrides the layout); the call-to-action band keeps pure white text (5.3:1; the grey would
     fall below 4.5:1); (4) buttons, menu and texture, one package at a time,
     each shown to the user in screenshots and checked for accessibility. **Paused after (3),
     2026-11-11** (commits d3710e9, 1a0d2f6, 9c69c78 on the branch, not pushed). **Package 3, the
     buttons (done after the resume, kept by the user after trying them live on the dev site):** a
     soft glow in the button's own colour and a hairline highlight from above (WordPress shadow
     presets in `theme.json`), a 1-pixel lift on hover with a stronger glow (150 ms, none under
     `prefers-reduced-motion`), the outlined button filling green, a 2px `:focus-visible` ring with a
     gap (checklist 7.2), the form's Send button the same; on the call-to-action band no glow, a dark
     lift shadow and a white ring, through custom properties the button component reads. Found: the
     parent theme turned the main button beige on hover (its own hover colour now set in
     `theme.json`), and the user noticed the outlined button was 4px larger than the main one (every
     button now has the same border width). Every state passes WCAG AA (the white ring 5.3:1 on the
     band); `buttons.spec.ts` (6 tests) protects the ring, its contrast against its band, the
     reduced-motion exception, the lift, no stuck hover after a tap on a touch screen (hover effects
     only under `(hover: hover)`), and the equal heights, each shown failing on a planted fault.
     **Package 4, the header and menu (done, the user: "good", after trying it live):** a sticky
     header (the user's addition), option B, slimmer on phones (logo 40px instead of 56px), over 85%
     black with a slight blur and a hairline below it; the browser's scroll padding equals the
     header's height, so a link reached with the keyboard or a jump link never lands under it (WCAG
     2.2, 2.4.11); logged in, it sits below WordPress's toolbar. Menu links at weight 500 with a
     green underline on hover and on the current page, which `hbmusic_mark_current_menu_link()`
     marks with `aria-current="page"` by comparing each menu link's path with the page shown
     (WordPress marks only links to a page by its ID, and this menu holds addresses). The black
     strip under the green band (89px: the parent template's bottom padding, an inline style, plus
     the footer's top margin) removed only on pages whose content ends with the band; the inline
     style needed the one `!important`, with its reason. The stand-in About page gained the band, so
     the tests see this. Menu text 13.4:1 even over white passing beneath. `header.spec.ts` (6
     tests) protects the stickiness, focus not obscured, the current-page mark, no gap, and the
     slimmer phone header, each shown failing on a planted fault. **The hero photo (the user,
     after package 4):** it sat 87px below the headline; the hero's columns went from 48-52 to 40-60
     (chosen from four mock-ups), so at 1280px and up the photo is 15% larger, the head level with
     the headline's top, still standing on the band's edge (its cut-off bottom must sit on an edge).
     A content change (`data/content/build_pages.py`), reaching staging with the class-name update.
     Headings now wrap in lines of even length (`text-wrap: balance`, `headings.css`): below about
     1200px the headline had left "event" alone on its last line; WordPress's own "pretty" on
     headings first outranked the rule, which a test now catches. **Package 5, texture (done, the
     user: "it all looks fine"):** a warm stage light behind the hero photo and a fine grain (a 128px
     tile, 14 KB, seed 29, 2.7% on average) on the hero, features and call-to-action bands, half
     strength on the green band so its white text keeps about 5:1. Claude's earlier "dark-grey edge"
     of the photo was a misreading: its background is pure black (1 of 255), so that 5f item is
     struck. Blending the photo with the band was tried first, but the light also lit the black
     shirt (the user saw it); the photo is now a cut-out with a transparent background,
     `howard-buie-guitar-cutout.webp` (57 KB), made by `data/photos/make_cutout.py` (flood fill of the
     black from the top and side edges, so the shirt's enclosed shadows stay solid; reproducible
     pixel for pixel; for dark pages only, a faint fringe stays around the hair). Staging gets it
     in place of the JPEG with the content update. Also from the user: two buttons in a row are
     equally wide and, stacked, the same length at every width (they wrap by column, not by one
     screen width). Tests: the bands' texture and the grain image, equal button widths at four
     widths, each shown failing on a planted fault. **Package 6, the videos as a carousel (the
     user's request, option A+ after weighing it against a scripted carousel; the user did not
     want JavaScript):** the Music page's videos in a row that scrolls sideways and snaps, CSS only
     (`site-carousel.css`; a labelled `section` group, WordPress's wide width, slides at most 860px
     so the next one shows). Chrome and Edge also show CSS's native previous/next buttons and dots
     (since version 135; MDN: limited availability), Firefox and Safari a green scrollbar (the user
     first missed Firefox's grey one). No wrap-around (that needs a script). The user saw the "next"
     button stay at the last video in VS Code's built-in browser; the last slide now snaps to the
     row's end, and in Chrome it hides. Hidden slides' videos load only when scrolled near
     (WordPress's lazy loading). Stylelint 17 does not yet know the native carousel syntax; its config
     allows exactly those names. axe then found the row unreachable by keyboard
     (scrollable-region-focusable): `hbmusic_make_carousel_focusable()` adds `tabindex="0"` when the
     page is rendered (an attribute in the content would make the editor flag the block invalid),
     with a focus ring, and the arrow keys scroll it. `carousel.spec.ts` (5 tests), each shown
     failing on a planted fault. **Package 7, a calmer green (the user: the solid green band "honked", and
     so did the green arrows and scrollbar):** green now marks only what can be pressed. The call to
     action is a black band with a loose green fog (chosen from three, tight, medium and loose,
     tried on temporary pages; its shape and strength are tokens) and the normal bright green
     button, so contrast draws the eye, not area; its text has 9.3:1 at the fog's centre (5.3:1 on
     the old band), the band's white-text token and lift shadow are gone. The carousel's arrows are
     dark discs that turn green only when pointed at (the user liked that), its scrollbar and dots
     soft grey, the current dot warm white; every control 9.9:1 or more. A test checks the fog. **Pushed
     and deployed (#42, d9abe45, 2026-11-11).** Staging's content update to the new class names: Home
     done by the user (code pasted from `data/content/for-staging/home.html`, the cut-out chosen in the
     hero, its alt text asked for); **Music, Songs and About still to paste** from the same folder.
     **One frame for every page (the user, 2026-11-12; branch `style/one-frame`):** the frame is
     WordPress's own wide width (`settings.layout.wideSize`, 1100px), not a token of ours. Every band
     of a page (sections, panels, the carousel) is a wide block, so WordPress itself sets its width
     and centring; the page content names only the component (`site-section`, `site-hero site-panel`
     and so on), never a size, and no CSS overrides the layout. The header's and footer's content sit
     at the frame; the page side padding is the gutter. Narrow pages (Songs, About, Book) keep their
     narrow text column inside the full frame. **Panels (the user's idea, after the review found two
     panels touching):** the class `site-panel` makes a band a panel, and `site-panel.css` alone owns
     its side margins, corners (`panelRadius` 8px) and the space between panels; `site-hero`,
     `site-features` and `site-cta` keep only their own look. A new panel needs only the class.
     Rejected: an exception for the features panel in the call to action's spacing rule (a patch per
     pair), and a panel file listing the three by name. The opening panel stands a gutter below the
     header (as a full-width band its stage light had reached the screen's edges, past everything
     else, the user saw it). **The call to action lives in the theme (the user: pages should need
     copying only where there is no other reasonable way):** `parts/call-to-action.html`, shown under
     the content by two page templates of the theme's own, "Page with call to action" (Music, Songs,
     About) and "Page No Title with call to action" (Home); a page gets it by choosing the template,
     and its wording is edited once, in the Site Editor (which then keeps a copy in the database
     that theme updates no longer reach). Copied into four pages before. The panel stands a
     section's spacing below the content (a plain section ending the content gives up its bottom
     padding for that) and the template's own space before the footer, 89px on every page, the same
     as after text; this removed the call to action's page-end rules and their `!important`. Found
     while building it: a child theme's `templateParts` and `customTemplates` replace the parent's
     lists rather than adding to them, which turned the header and footer into plain `div`s (the
     sticky header's tests failed) and would have hidden "Page No Title"; the child lists repeat the
     parent's entries. **Headings** are styled by class (`.wp-block-heading` within each component),
     not by level, so an editor chooses the level for the page's outline without changing the look.
     **The carousel** fills the frame with the current video centred and small, equal peeks (about
     100px on a computer, 18px on a phone): slides sized in container units, empty spacers before the
     first and after the last so they centre too, which also makes the last stop exactly the end.
     Measured on the real pages at 1920, 1280, 1000, 800 and 390px; the user looked at Home in
     Chrome (the header's menu looked off to the right while the opening band was full-width;
     aligned once it became a panel). Tests: `frame.spec.ts` (shared edges on three pages at two
     widths, every panel at the frame on a wide screen, two panels in a row a section's spacing
     apart, the call to action a section's spacing below the content on Home and About), the
     carousel's first and last slides centred, and the space before the footer after the call to
     action equal to that after text in both templates, each shown failing on a planted fault; 122
     browser tests. `bin/dev-site` gives each test page its template from its list. **One push at
     the end** (the user's preference for a single staging update): after the deploy, on staging,
     Music, Songs and About get their content from `data/content/for-staging/` and the template
     "Page with call to action"; Home its own code with the changes made by Claude (the user copies
     it into `data/content/for-staging/home-staging.html`, Claude makes the bands wide, adds
     `site-panel`, removes the call to action and hands it back, keeping the photo) and the template
     "Page No Title with call to action". Until then staging's pages show their old bands. After
     this paste, look changes reach the site through the theme folder alone; patterns for the
     sections (a customer inserts them from the block inserter, never the code editor) are the next
     step. **Pushed and deployed (#45, 4eedebd, 2026-11-12);** staging's Home, Music,
     Songs and About updated by the user (content pasted, templates chosen). **Then, on branch
     `style/cta-fog` (the user, looking at staging):** the call-to-action panel's green made more
     prominent: the fog tried at 55% and 65%, then wider toward the sides, then without a fade; the
     user chose the even green, now one colour token (`custom.color.ctaBackground`, 65% of the
     palette's green mixed with black) instead of a gradient; contrast computed for each step (80%
     would have dropped the button's edge below 3:1). The panel's text takes the heading's brighter
     warm white (7.2:1 instead of 6.0:1, the user asked for more contrast). The lead size had been
     smaller than body text (20px against 22px; found by measuring when the user asked for larger
     text): now `clamp(1.25rem, 1rem + 1vw, 1.625rem)`, 20px on a phone to 26px on a computer, its own
     component `site-lead.css` (on paragraphs; it was inside the hero's file), used by Home's
     introduction and the panel's line. Tests: the panel's colour is green (not black or missing),
     the lead larger than body text at two widths, each shown failing on a planted fault. **Then (the
     user: the hero's picture looked vertically off centre):** bottom alignment was built first (the
     buttons' bottom the picture's bottom, the picture's crop faded out over 18%); when the user
     changed Home's introduction to "including Hope Mills and Southern Pines", the taller text left a
     gap above the picture, and the user, shown both on two preview pages, chose centring. The
     theme now overrides nothing: the hero's columns are centred by their own editor setting (a
     customer can change it without code). Centred, the picture no longer stands on the panel's edge,
     so its cropped bottom is softened by a 2px fade (`mask-image`, token `texture.photoFade`; 18%,
     6% and 5px were tried, and no fade, the user chose 2px). The test Home page's hero now has the
     real structure (two columns, the theme's logo as a stand-in picture); a test checks the text and
     picture centred on each other and the softened bottom, shown failing on both faults. Hope Mills
     added to the towns in the page data for search engines (`HBMUSIC_AREAS_SERVED`), which follow
     the page text; staging's Home introduction is changed by the user in the editor. **Then (the
     user):** a "Book Howard" button under "For any kind of event", for symmetry with "See the song
     list" and because booking is that point's next step; outlined, so the solid green stays the
     page's main action (top and end). It is Home's content (a block in the middle of the page, which
     a theme cannot insert), added by the user in the block editor on staging; the page generator and
     `data/content/for-staging/home.html` have it too. The theme's part: a features panel's buttons
     sit at the bottom of their columns, so points side by side line up whatever their texts'
     lengths (flex columns, an auto margin, the block gap kept as padding). The test page's points
     now differ clearly in length; a test checks the line-up, shown failing on its fault. The
     coming "Features" pattern will bring a button under each point. **Pushed and deployed (#46,
     6afcf5e, 2026-11-12;** the deploy's last check timed out once at the host and passed on a
     re-run of that step). **Then (the user, on branch `style/cta-solid`):** the call-to-action panel
     back to its original look, found in the history (before d9abe45): the palette's solid green with
     the grain at half strength, pure white text (`onCta`), and the black button that rests flat and
     lifts with a dark shadow (`button-lift-on-band`), its focus ring white; the text sizes and the
     panel's shape stay as they are. Contrast: text 5.0:1 at the brightest speck, the button's edge
     4.0:1, its text 21:1. A test checks the button stands out from the panel (3:1), shown failing
     without the black (2.3:1). **Pushed and deployed (#47, 221c0bd).** **Then (the user: the Site
     Editor showed the call to action black with a green button):** a stale copy of the stylesheet,
     confirmed when Ctrl+Shift+R showed the right look. Every stylesheet's address was labelled with
     the theme's (or the Song List's) version, 0.2.0 since the CSS was split, so a changed file kept
     its address; pages inline these stylesheets, the editor loads them by address. Now each
     stylesheet is labelled by a fingerprint of its contents (`hbmusic_stylesheet_version()`,
     `songlist_stylesheet_version()`; Song List 0.2.1), so a change reaches browsers and caches by
     itself. A scenario check, `dev-stylesheet-versions.sh`, compares each registered stylesheet's
     label with its file's fingerprint computed from the repository, shown failing on both faults. **Pushed and deployed (#48, 1003102).** **5f's videos (the user,
     2026-11-12):** Home's "Hear him play" gets "Live gig 42 song mashup" (https://youtu.be/JfP1oGtCkbI,
     audio with a still picture); Music's carousel the old site's three, renamed by the user in YouTube
     Studio ("Two country, one rock", "80's rock", "First several songs of a set"). Each is an Embed
     block added by the user in the block editor; the page generator has them too. Checked on the dev
     site with YouTube really loading: the Home video fills its section at 16:9, the carousel's slides
     are 16:9 and centred with the arrow hiding at the end, and no policy refusal or console error at
     either width (the first real test of YouTube under the policy). YouTube's automatic captions came
     on by themselves; the user unpublished the video's automatic caption track in YouTube Studio.
     **Found:** WordPress 7.1 escapes an apostrophe in an embedded video's title twice, so "80's rock"
     was read as "80&apos;s rock" (wp_filter_oembed_iframe_title_attribute()); the theme decodes the
     title first (`hbmusic_decode_embed_title()`, the user chose this over renaming the video), and a
     scenario check, `dev-embed-titles.sh`, runs WordPress's own function on YouTube-like player code
     (shown failing without the fix; ampersands and quotation marks were never affected and are
     checked so the fix does not break them). WordPress keeps each player's code in its oEmbed cache,
     so the Music videos are added on staging after this fix is deployed. **Pushed and deployed (#49,
     98040c2).** **Carousels as a component (the user: several per page, such as Rock, Country and
     Mellow; a heading only when there are several):** a carousel already took any number of slides
     (the three grey boxes were stand-ins). Several on a page: the arrows were placed by a name all
     carousels shared (`anchor-name`), so they followed the last one; `anchor-scope` keeps it to each.
     A carousel directly under a heading is named after it for screen readers (the theme links it to
     the heading with `aria-labelledby` when the page is rendered, `hbmusic_name_carousels_after_
     headings()`), one without keeps its label "Videos"; nothing to set in the editor. A "Video
     carousel" pattern (`patterns/video-carousel.php`, three empty YouTube embeds) adds one from the
     inserter; duplicating an existing one works too. The test Music page has a second carousel under
     a heading; tests check each carousel's arrows act on their own row, the naming, and (a scenario
     check, `dev-patterns.sh`) that the pattern's blocks are the structure the CSS expects; each shown
     failing on its fault. **Found:** no embedded video is lazy-loaded: WordPress leaves the first
     three images or embeds of a page eager (its loading threshold), which on Music is all three
     videos; the carousel's comment had claimed otherwise and was corrected. **Pushed and deployed
     (#50, 358b19b).** **Lazy loading (the user: yes):** lowering WordPress's count would not have
     helped (it skips pictures without a stated size, so a video was the first it counted); the theme
     returns "lazy" for every embedded frame in a page's content instead
     (`wp_iframe_tag_add_loading_attr`), pictures keep WordPress's choice. The test Home page has a
     stand-in video below its picture, like the real one; `media.spec.ts` checks every player on Home
     and Music is lazy, shown failing without the filter. Checklist 8.5 is partly met: a click-to-load
     player would meet it in full. **Next (the user, 2026-11-12):** a small script of the theme's own,
     its first, so a video stops when it leaves view or another starts (YouTube's player cannot be
     told from CSS); the carousel stays CSS-only and works without it. **Pushed and deployed (#51, 2a312b3).**
     **One pattern with an optional name, and the carousel described (the user, 2026-11-12):** the
     "Video carousel" pattern starts with an empty heading (hint text "Carousel name (optional)" in the
     editor only) directly above the carousel; left empty, the theme drops it from the page
     (`hbmusic_drop_empty_heading()`: an empty heading leaves a gap and is announced as an empty
     heading, an accessibility error anywhere), and the carousel keeps "Videos"; given text, it names
     the carousel. Each carousel is described as in the W3C's carousel pattern (WAI-ARIA Authoring
     Practices): `aria-roledescription="carousel"`, each slide `role="group"`, "slide", "n of m"
     (`hbmusic_describe_carousel()`, with WordPress's HTML processor, which knows the slides' depth; a
     bare video frame keeps its own role, and markup it cannot parse is left as it is). The test Music
     page's first video is wrapped as WordPress renders an Embed block, with the pattern's empty
     heading above it. Tests check the descriptions, the empty heading's absence and the pattern's
     two blocks, each shown failing on its fault. **Pushed and deployed (#52, 72328dd);** the user replaces
     staging's Music carousel with the pattern, to try it in the real editor. **The theme's first
     script (the user, 2026-11-12: a good reason for JavaScript):** `assets/js/video-pause.js` keeps one
     YouTube player playing at a time: a player whose visible share drops below half is paused (an
     IntersectionObserver, so arrows, dots, swipe, keyboard and page scrolling all count), and when a
     player reports "playing", the others are paused. YouTube's player takes commands as messages when
     its address has `enablejsapi=1`, which the theme adds to each YouTube player in a page's content
     as it is rendered (existing embeds included), and reports its state once told the page listens;
     messages go only to the player's origin and are taken only from it. The script loads deferred,
     only on pages with a player, labelled by its contents' fingerprint (`hbmusic_asset_version()`,
     renamed from `hbmusic_stylesheet_version()`); the carousel stays CSS-only and everything works
     without it. Checked with real YouTube players on the dev site (play 1, "next": 1 paused; play 2,
     then 3: 2 paused; no console error). `video-pause.spec.ts` answers the player addresses with a
     stand-in player that reports the commands it gets: the script and the switch where there is a
     player, none elsewhere; starting one pauses the other; "next" pauses the one moved out; each
     shown failing on its own fault (the script not loaded fails all three). The test Music page's
     second carousel has a stand-in video. **Then (the user):** a player outside a carousel, Home's
     (music with a still picture), keeps playing while the visitor scrolls; only players in a carousel
     pause when they leave view; starting any player still pauses the others. Going to another page
     stops a video anyway (the browser closes the page). A test scrolls Home's player out of view and
     checks it got no pause, shown failing with every player watched. **A checker for JavaScript (the
     review found none):** `bin/check` type-checks the theme's scripts with the TypeScript compiler the
     browser tests already install (`tools/js-check/tsconfig.json`, strict, the scripts' JSDoc carrying
     the types), no new tool; ESLint was not chosen, WordPress's configuration bringing a large set of
     packages for one small script. Its first run found 13 loose types in the script (elements used as
     frames unchecked, messages without a declared shape), fixed; shown failing on a planted one.
     **Then (the user: why must YouTube tell us anything?):** knowing which player started used a
     handshake that is only partly documented by YouTube; it is replaced by the browser's focus, which
     is standard: clicking or tabbing into a player moves the focus into its frame, so the page sees it
     as its active element and pauses the others with YouTube's documented pause command. The page is
     told only when the focus first leaves it, so while the focus is inside a player it checks every
     250ms whether it moved to another (moving straight from one player to another counts). Any click
     into a player counts as moving to it. Checked with real YouTube players and real clicks (play 1,
     click into 2: 1 paused, 2 playing). The test now clicks into the stand-in players, first into one,
     then straight into the other, shown failing without the focus handling and without the checking. **Pushed and
     deployed (#53, f0f69da).** **Then (the user, on staging: scrolling down Music to the call to
     action stopped the video):** scrolling the page never pauses a player, in a carousel or not; a
     carousel's player pauses only when the carousel moves to another video (or the visitor clicks
     into another, or stops it). Each carousel's observer measures against the carousel itself
     (`root`), not the window. Checked with real YouTube (playing, scrolled off screen to the call to
     action: still playing; "next": paused); a test scrolls the Music page past a carousel's player
     and checks it got no pause, shown failing when measured against the window. **Added
     after the resume (the user, 2026-11-11):** `bin/screenshots`, versioned and generic, replacing
     the unversioned helpers of `data/dev-tools/` (removed): every site gets restyled, so a
     before/after check with the real content belongs in the template, built on conventions every
     site follows (`data/content/pages.json`, `{{photo:<file>}}`), not on knowledge of particular
     sites. Claude's corrections to its own first idea, accepted by the user: preview pages beside
     the stand-ins instead of WordPress's importer (same addresses would collide, and no new
     dependency), Playwright's own comparison instead of Python with an image library, local only
     and never a gate (exact pixels hold within one container), and it shows changes, not whether
     they look right. Found while building it: WP-CLI swallowed the loop's input, so only the first
     page got a preview, and the first runs "passed" on 404 pages; now each page must answer 200,
     outside services are answered locally, and a scenario check with two neutral fixture pages
     covers it (shown failing on three planted faults). A planted colour change was reported on
     exactly the 10 screenshots with the call-to-action band. Also for 5f: the hero photo's description
     for screen readers (it has `alt=""`; checklist 7.4), set in staging's Media Library and in the
     import file (the photo's background needs nothing: it is pure black, package 5). Later, after this work: the
     global CSS rule proposed from `docs/planning/css-standards-notes.md` (the user: not now).

6. **Plugins.** Keep, replace or drop `updraftplus`, `wordfence`, `wordpress-seo`; remove the
   Hostinger's auto-updates plugin and mu-plugin (open item 3), or keep them while the site is at
   Hostinger. FluentSMTP is already chosen
   (D13); its email log holds visitors' addresses, so its retention is set here
   (`docs/SITE_CHECKLIST.md` 10.2). Decided 2026-11-09 (D25): every plugin above stays; Contact
   Form 7 and Song List join them; FluentSMTP keeps failed mail only (D24). Left: Yoast SEO on the
   dev site, pinned in `tools/versions.sh` and checked like Contact Form 7, with tests (author
   archives closed, checklist 4.5; one canonical address per page; no policy or accessibility
   error), each shown to fail on a planted fault; then on staging, set up as the inventory lists
   (a musician, a sharing image, author archives off).
   - **Yoast on the dev site (2026-11-09):** 28.8, checked against WordPress.org's checksums,
     author archives and usage tracking off through Yoast's own settings code (tracking is off by
     default; stored so a later default cannot switch it on). Yoast writes no canonical link on a
     page that asks not to be indexed (its `canonical-presenter.php`), and every copy but live
     does (checklist 9.5), so the planned canonical test became (the user's choice): each page is
     `noindex`, has no canonical link, and Yoast's `og:url` is its own address; the canonical
     itself is checked on live at step 9. `seo.spec.ts` also checks that `/?author=1` and
     `/author/<login>/` forward nowhere that names the login. Four planted faults caught (author
     archives on; search engines allowed; a second canonical; another host's `og:url`). The
     existing policy, accessibility and debug-log checks pass with Yoast's output in the pages.
   - **The intended differences between the dev site, staging and live** are listed in
     `docs/ENVIRONMENTS.md` (the user, 2026-11-09: not everything can or should be the same; each
     difference is deliberate, with its reason and where it is tested).
   - **Found, for step 8:** Yoast writes its version in a comment on every page ("optimized with
     the Yoast SEO plugin v28.8"), which checklist 3.6 is about; the `wpseo_debug_markers` filter
     removes it. Yoast's AI generator is on by default and contacts Yoast's service only when used
     in the editor. Both are for step 8 (the user, 2026-11-09), with two features Yoast's Site
     features page offers and the user left at their defaults: llms.txt and the Schema aggregation
     endpoint (offered in a pop-up after activation, not enabled). Any change there is made on the
     dev site and staging together, so they stay as tested.
   - **Yoast's outgoing requests (read in its 28.8 code, 2026-11-09; not observed as traffic):**
     none from visitor pages. Usage data to `tracking.yoast.com` only if the tracking setting is not
     `false`: stored `false`, its hooks are never registered (`admin/tracking/class-tracking.php`;
     an unset value takes another branch, which is why it is stored). `my.yoast.com` for the
     account check only when a Yoast add-on is installed (`inc/class-addon-manager.php`), and an
     admin proxy page there for its analysis worker; `ai.yoa.st` when the AI features are used; the
     help beacon on Yoast's admin pages loads `beacon-v2.helpscout.net` and, with tracking off,
     asks for consent first. The sitemap request goes to the site itself.
   - **Yoast on staging (2026-11-09, the user in the admin, Claude checking each screen):** 28.8 from
     WordPress.org (by Yoast, version checked before installing); the setup wizard not run; the
     "blocking access to robots" notice dismissed (staging stays out of search results). Settings:
     author archives off (Advanced → Author archives; `/author/<login>/` then forwards to the home
     page, checked by the user); usage tracking stored off (Site basics: switched on, saved,
     switched off, saved); Site features at Yoast's defaults; Site representation an
     Organization, "Howard Buie Music", no alternate name (the user uses none), logo
     `data/photos/web/howard-buie-logo-696.png` (cropped by Claude from the original logo, 696×696,
     transparent corners); Site image `data/photos/web/howard-buie-share-1200x675.png` (the promo
     photo at its own size on black, bottom-aligned; WordPress stored it with "-1" added, most
     likely because the name ends like one of its resized copies, so it is renamed
     `howard-buie-share.png` before the live upload). WordPress's Site Title changed from the
     address Hostinger's installer set to "Howard Buie Music". Checked in the Songs page's source:
     `og:image` is the sharing image, the home page uses its own photo, and the Organization names
     the logo.
   Status: `[x]` f031a95 (the dev site); staging set by hand on 2026-11-09. UpdraftPlus's setup
   follows at step 8 (D25).
7. ~~**Staging install.** Decide whether `wordpress/staging/` is needed (open item 2).~~
   Settled by step 0g: the old copy was removed; the new staging site comes with 3g.
8. **Set up the site at Hostinger for go-live (D15):** how updates and backups run there (the
   ~~Hostinger updater updates only WordPress itself~~ Hostinger's updates, open item 3, 8j), and the authenticated mail
   service with its DNS records (`docs/SITE_CHECKLIST.md` 11.1, 11.2). Outgoing ports there are
   all open except 0 and 25, so FluentSMTP can use the service's SMTP (587/465) or its API. The
   mail service must work before the booking form (5e) goes live. Also to evaluate here:
   Hostinger's object cache (offered for free on 2026-11-02, declined during step 0f), tested
   on the staging site first; blocking public access to plugin and theme `readme.txt` files,
   which show the installed versions (`docs/SITE_CHECKLIST.md` 3.6). From 3g-1 (2026-11-03),
   for the live site: whether Wordfence's firewall is optimized (it edits `.htaccess`; with a
   backup, and the site checked afterwards); two-factor login required for the Administrator
   role, as on staging; and Wordfence's auto-updates, decided with the rest of the updates.
   (Done 2026-11-09 as 8i, below, apart from the auto-updates.)
   - **The mail service, researched 2026-11-07, waiting on the user's answer:** does the user have, or
     can the user create, an address at the domain (hPanel, Emails)? If yes, SMTP2GO, which refuses
     signups from Gmail: free for 1,000 mails a month, native in FluentSMTP, three CNAME records with
     the SPF record untouched, and it survives the move at step 10. If no, or at extra cost, Brevo,
     after confirming its branding and limits, whose pricing page did not load. A Hostinger mailbox
     over SMTP needs no new account but is redone at step 10. Not yet confirmed: SMTP2GO's daily limits
     and branding, and which email the Hostinger plan includes. Public records then: MX at Hostinger,
     SPF naming only `_spf.mail.hostinger.com`, DMARC `p=none`, no DKIM under the common names checked,
     no SPF for the staging subdomain. Gmail requires SPF or DKIM, which fits the staging test mail
     not arriving (5e); that cause is still unproven until a message arrives. FluentSMTP is not yet on
     staging.
   - **The mail service, delivery records (checked 2026-11-07):** SMTP2GO's free plan shows only 5 days
     of activity, and that cannot be extended (its support pages). Brevo's pricing page and FAQ state
     unlimited log retention on all plans, with webhooks on the free plan. This reverses the
     recommendation above to Brevo, pending the user's choice. Its reported branding would reach only
     the user, since these mails go to the user, not to visitors. Whether it accepts a Gmail signup is
     unconfirmed. Long retention at Brevo means visitors' details are kept there: the privacy policy
     names the service.
   - **Limiting what Brevo keeps (checked 2026-11-07, from its help pages as shown in search results; the
     pages themselves refused the fetch):** logs and email previews are kept without limit by default.
     Settings > Transactional emails > Retention rules sets 1 to 24 months; deletion follows within 24
     to 72 hours and cannot be undone. Previews store each email's full content, are said to be off by
     default, and must stay off. An API call deletes a log entry by message or address. Whether the free
     plan has the rule is confirmed in the account. Proposed: previews off, a 3-month rule, the same
     period for FluentSMTP's log.
   - **Open source and Gmail, checked 2026-11-07 at the user's request:** self-hosted open source mail
     (Postal) needs a dedicated server with 4 GB of memory and outbound port 25, which Hostinger blocks,
     and leaves the sender reputation to the user: not a fit for a handful of mails. Hosted Plunk's plans
     conflict between sources and were not pursued. FluentSMTP (already chosen, D13) can instead send
     through the user's own Gmail with Google's API: no new mail company, no DNS records, and a record of
     each mail in Gmail's Sent folder. Chosen by the user (2026-11-07). From Google's documentation: a token in
     Testing lasts 7 days, so the app is published; it also stops working if the Google password changes,
     access is revoked, or it goes unused for six months. Whether FluentSMTP's daily connection check
     counts as use is to be observed; its alert must fire in any of these cases, proven by revoking
     access. Gmail's limit is 500 mails a day. Setup follows FluentSMTP's guide; its redirect goes through
     `fluentsmtp.com/gapi/`, the plugin vendor's page, during the one-time connection.
   - **Brevo setup, where it stands (2026-11-07, paused mid-way):** the account exists (the user's Gmail
     address; the user's password notes hold the login). Domain added manually, no branded subdomain.
     DNS at Hostinger, all checked live by Claude: added TXT `@` = `brevo-code:825b…` and CNAMEs
     `brevo1._domainkey` → `b1.howardbuiemusic-com.dkim.brevo.com`, `brevo2._domainkey` →
     `b2.howardbuiemusic-com.dkim.brevo.com`; the existing DMARC record edited (Brevo would not
     authenticate without it) to `v=DMARC1; p=none; rua=mailto:rua@dmarc.brevo.com`, one record, TTL one
     hour. SPF, MX and the Google record unchanged. Brevo showed all four records green but the domain
     still "not authenticated", most likely its one-hour cache of the old DMARC record. The Google Cloud
     project from the Gmail attempt is shut down. Remaining, in order: (1) Brevo authenticates the
     domain; (2) Brevo two-factor login on; (3) sender `website@howardbuiemusic.com`, named "Howard Buie
     Music website"; stop if Brevo wants it verified by email, as it has no mailbox; (4) an API key per
     site, named for the site, kept in the password notes; (5) FluentSMTP on staging (installed, its
     Gmail connection never completed) connected to Brevo with that key and sender, forcing the From
     address; logging failures only, with automatic deletion; failure alerts by a channel other than
     email; (6) Brevo's retention rule 3 months, previews off, confirmed on the free plan; (7) a Gmail
     filter that labels booking requests and keeps them out of spam; (8) a test request reaches the
     inbox, and a planted failure raises the alert; (9) the privacy policy names Brevo and the periods.
     Open with the user: removing the visitor's name from the subject line (Claude recommends it).
     **2026-11-09:** after more than two days, Brevo still shows "Your records don't match yet" above
     four records marked "success"; Claude checked all four on two public resolvers (1.1.1.1,
     8.8.8.8), all as Brevo wants. Brevo's help pages, as shown in search results, also say
     transactional sending needs a separate activation by its support. The user opened one ticket
     for both. Added before (3): (2a) transactional sending activated by Brevo.
     **Brevo's answer (2026-11-09, its AI support agent):** the account is validated and
     transactional sending is already active, so (2a) is done and that reading of the help pages
     was wrong for this account. For the domain: run Authenticate → "Authenticate the domain
     yourself" → "Authenticate this email domain" again; the user did, with the same "records don't
     match yet". Claude checked the records at the domain's own name servers (ns1/ns2.dns-parking.com)
     and public resolvers: all four as Brevo wants, both DKIM names resolving to Brevo's keys, one
     DMARC record. The user replied with the full DNS zone export (a screenshot would not fit) and
     asked whether SPF must also name Brevo. The zone also holds Hostinger's own DKIM
     (`hostingermail-a/b/c._domainkey`); the "no DKIM" of 2026-11-07 above did not check those names.
     **Later on 2026-11-09, Brevo's support (by email):** the records were correct; the domain needed
     a last verification step on Brevo's side, which support completed. SPF stays as it is: Brevo
     sends from its own bounce domain, and DMARC passes through DKIM. Done the same evening, by the
     user with Claude: (1) domain "Authenticated" (branding skipped: it only rewrites tracking links
     for marketing mail); (2) Brevo two-factor login on; (3) sender `website@howardbuiemusic.com`,
     "Howard Buie Music website", verified without an email to that address (DKIM signed by
     `howardbuiemusic.com`, DMARC configured); the sender Brevo had made from the signup Gmail
     address was deleted, since Gmail addresses fail DMARC when sent through Brevo; (4) an API key
     named for the site: restricted, Transactional email "All", everything else "None", no fixed
     expiry, **but it expires after 90 days unused**, so the monthly test request below is required,
     not optional; no Account permission was needed; (5) FluentSMTP on staging connected to Brevo
     (it encrypts the key with the site's salts, by its own form's statement, not yet read in its
     code); the email log off, stop-delivering off, plain-text copy off; the first test arrived in
     the inbox with **SPF, DKIM (`brevo1`, `howardbuiemusic.com`) and DMARC all pass**; (6) retention
     3 months, all senders, previews never stored; tracking anonymous (the only tracking switch the
     free plan offers: Brevo still adds an open pixel, rewritten links and an unsubscribe header).
     **Risk:** clicking "Unsubscribe" or "Report spam" on these emails puts the user's address on
     Brevo's blocked list for transactional mail, and every booking request after that is dropped
     without any alert. The user never does either; the monthly test checks arrival, not sending;
     where Brevo lists blocked transactional addresses is still to be found on the real screen.
     **Failure alert (5b), proven:** FluentSMTP alerts by Pushover (the user's choice over Slack,
     Discord and Telegram); an application token per site and the user's key in the password
     notes. FluentSMTP's code (GitHub, `SchedulerHandler.php`) sends no alert for its own Email
     Test (`FLUENTMAIL_EMAIL_TESTING`) and at most one per minute. Planted failure: Brevo's
     Authorized IPs blocking on for API keys, with staging's automatically authorised address
     removed; a booking request on staging then failed, the visitor saw Contact Form 7's "There was
     an error trying to send your message. Please try again later.", a high-priority Pushover alert
     arrived within a minute, and FluentSMTP's Email Logs held the failed request, **only failed
     ones, with logging off** (D24 as wanted). Undone: the address authorised again, blocking off,
     an Email Test arrived. The Pushover alert holds the recipient and the subject, so the
     visitor's name goes to Pushover too while it is in the subject. **Found:** the 2026-11-07
     booking test and an admin-email confirmation from staging did arrive, in spam: sent through
     Hostinger's relay, DMARC failed; that is the "no mail delivered" of 5e. Staging's admin email
     change to the business Gmail address is still unconfirmed.
     **Open (the user, at the next session):** the visitor's name out of the subject; a new "sending
     failed" message offering another way to reach the user (the user likes it): phone, email or
     both, and Claude's proposed split, real details typed into Contact Form 7 on staging and live,
     placeholder details in `config/` for the dev site with a test, the difference listed in
     `docs/ENVIRONMENTS.md`; whether to leave Brevo's IP blocking on (Claude recommends it: a stolen
     key is then useless elsewhere; a changed server address shows as an alert); whether failed
     entries in FluentSMTP's log are ever deleted while logging is off (until known, the user deletes
     them by hand; the planted test's entry included). Left: (7) the Gmail filter, never spam and a
     label; (8) one successful booking request from staging's form; (9) the privacy policy naming
     Brevo, Pushover and the periods; a monthly test request in the user's calendar.
     **Decided 2026-11-10 (the user):** (a) the visitor's name leaves the subject, which becomes
     "[_site_title] booking request"; the body keeps it; (b) a new "sending failed" message, "Sorry,
     your request could not be sent. Please email Howard or send him a message on Facebook, using
     the links below." Contact Form 7 strips HTML from its messages (`filter_message()`) and shows
     them as plain text, so the message cannot link anywhere; it points to the Book page's existing
     email and Facebook links just below the form, so it names no contact details and is the same
     everywhere: `config/booking-form-messages.json` for the dev site, typed in by hand on staging
     and live; Claude's split is not needed; (c) Brevo's IP blocking for API keys is **on**, with
     staging's address authorised; an Email Test arrived afterwards. **At go-live (step 9), live's
     server address must be on Brevo's Authorized IPs list**, or live's mail is refused (the alert
     would show it). Built on the dev site: the build merges the message into Contact Form 7's own
     (a missing message shows nothing at all; a misspelt name stops the build), Mailpit's chaos mode
     lets a serial test make it refuse mail, and `booking-form.spec.ts` checks the subject, the body
     and the visitor's message; each check shown to fail on a planted fault. The same subject and
     message typed into staging's form by the user; a real request from staging's Book page then
     arrived in the inbox as "Howard Buie Music booking request", the visitor's details in the body,
     sent as "Howard Buie Music" (Contact Form 7 names the sender from the site title; FluentSMTP
     forces only the address), so (8) is done; (7) done: a Gmail filter on
     `from:website@howardbuiemusic.com`, never spam, label "Booking requests". The monthly test
     request and D27's monthly content export are one routine, `docs/ROUTINES.md` (the user,
     2026-11-10), with a monthly reminder in the user's calendar. (9) done 2026-11-10: the privacy
     policy names Brevo, its three months, failed messages kept until dealt with, and requests kept
     in the user's inbox as long as needed (`data/content/build_pages.py`, pasted into staging by
     the user; live gets it from staging's export at step 9, D30). Pushover is not named: since the
     subject no longer names the visitor, its alerts carry no visitor details. Left: where Brevo
     lists blocked transactional addresses.
   - **Knowing when a booking request goes missing (the user: among the most important points,
     2026-11-07):** today neither the user nor the visitor can tell. The setup must show it: the mail
     service's delivery record, FluentSMTP's log as a copy of each request (with a retention period, as
     it holds visitors' details, 10.2), a failure alert that does not depend on email, a Gmail rule so
     requests skip spam, and a test request on a schedule. Each is proven with a planted failure.
   - **8a. The site hardening plugin (D26), 2026-11-09:** `plugins/site-hardening/`, generic like
     Song List, mounted read-only on the dev site and deployed to staging through a new server
     destination, `staging-site-hardening`, which the user adds before the merge. The child theme
     adds the policy's outside sources (Cloudflare, YouTube). Before the change the dev site sent
     the policy from Apache and answered `xmlrpc.php` with 200; the plugin must send the same
     headers, byte for byte, and refuse XML-RPC. WordPress sends `X-Pingback` only on single posts
     that allow pings (`wp-includes/class-wp.php`), so its test creates such a post. Built
     2026-11-09: the headers match the recorded Apache ones byte for byte on three pages, each sent
     once; new tests `tests/scenario/dev-site-hardening.sh` (XML-RPC 403 for POST and GET, no
     `X-Pingback` on a post that allows pings, no Yoast comment while its tags are there) and
     `hardening.spec.ts` (no Application Passwords on the profile page); `theme.spec.ts` now also
     checks the policy's strict rules and that it has no `'unsafe-eval'` or wildcard. Six planted
     faults caught: XML-RPC answering, `X-Pingback` back, Yoast's comment back, Application
     Passwords back, a weaker policy (all six pages), and three malformed sources (left out of the
     header, one debug-log notice each, failing `dev-no-php-notices`). The dev site no longer
     switches on Apache's headers module. On staging (2026-11-09): the user added the
     `staging-site-hardening` destination (the settings file backed up first); the deploy after #21
     copied and verified the plugin; the user activated it. Checked by the user with `curl` behind
     the site-wide password (its own login, typed at the prompt): the four headers identical to the
     dev site's, `xmlrpc.php` 403, no Yoast comment. The server adds a second policy,
     `upgrade-insecure-requests`, to every response (`docs/ENVIRONMENTS.md`). In the browser console:
     for visitors nothing of ours is blocked on Home, Music and Book; logged in, the toolbar's
     embedded icon font and Gravatar pictures were blocked (8e). Cloudflare's frame on Book reports
     refusals under its own policy, not this site's. Music had no video, so YouTube is not yet
     checked on staging (5f). Status: `[x]` 5a1bfb9
   - **8e. The logged-in view of the site's pages (2026-11-09, found on staging in 8a):** WordPress's
     toolbar, shown to logged-in users, embeds its icon font as `data:` and shows avatars from
     Gravatar; the policy blocked both, and the dev tests, viewing as visitors, never saw it. Fixes:
     `font-src 'self' data:` in the plugin's core (a font runs no code); avatars off ("Show
     Avatars", Settings → Discussion), set by the user on staging, by `bin/dev-site` on the dev site,
     and on live at step 9: the site has no comments, and it stops a code derived from logged-in
     users' email addresses going to Gravatar. New test `admin-view.spec.ts`: every test page,
     viewed with the admin's saved login and the toolbar present, causes no violation; before the
     fixes it failed on all six pages with exactly staging's two violations. The policy recorder is
     shared in `csp-violations.ts`. Checked on staging after #22's deploy: the console, logged in,
     shows no violation. Status: `[x]` a9d552c
   - **8c. A last debug-log check in `bin/test`** (found in 8a's review, MEDIUM): the log was checked
     only by `dev-no-php-notices.sh`, early in the run, so a notice caused by a later scenario or a
     browser test went unseen; 8a's XML-RPC refusal logged one that way. The check moves into
     `tests/scenario/lib.sh`, and `tests/scenario/final-debug-log.sh` runs it after the browser
     tests. Status: `[x]` a63642f
   - **8d. The browser tests log in once, without the login screen** (2026-11-09): after 8a's merge,
     `main`'s run failed (so staging was not deployed): the login timed out with the password in the
     user name field and the form never sent. Cause: WordPress's login screen moves the cursor to
     the user name field 200 ms after it opens (`wp-login.php`, `wp_attempt_focus`); when that came
     while the test typed the password, the password replaced the user name and the required,
     empty password field stopped the form. This also explains the unexplained Song List login
     timeout of 2026-11-07. Proven with a planted script that moves the cursor at that moment: the
     old screen login failed every time. A request-based login (the form's own request, fields
     `log` and `pwd`) then showed a second fault: tests logging in at the same moment lost a session
     (WordPress stores a user's sessions as one list, updated by read, add, write back; after each
     run one session fewer than the logins, and one test logged out). Fix: `admin.setup.ts` logs in
     once per run by request and saves the login to `tests/e2e/.auth/` (ignored by git); only the
     specs that need the admin start from it, so the visitor tests stay logged out. Proven: with the
     typing race planted, three runs each passed with exactly one stored session; a wrong password
     fails the setup with a clear message and runs nothing else. The rule for which tests may run in
     parallel is in the project's `CLAUDE.md` (Testing). On the way, a stale bind mount after a branch
     switch (5a-2) left the dev site without the plugin's files; `bin/dev-site` rebuilt it.
     Status: `[x]` f4cc62c
   - **8b. Song List gets `Update URI: false`** (found in 8a): without it, a plugin published on
     WordPress.org under the name `song-list` (none existed on 2026-11-09) would be offered to the
     site as an update of this one. Done 2026-11-09: the header added, and `bin/check` now fails
     for any plugin in `plugins/` whose main file lacks it (shown failing on Song List before the
     fix). Status: `[x]` 2d916cf
   Found in the review of 2026-11-07, for this step:
   - **Backups:** UpdraftPlus's free version does not encrypt database backups, so checklist 12.2
     cannot be met as written without paying or changing the item; Hostinger's own backups are
     weekly or daily depending on the plan: daily on the live site (the user, 2026-11-09), but kept
     at Hostinger, so UpdraftPlus stays for the off-site copy (12.1, D25); weekly is enough while
     the site stores no requests. **Replaced by 8f and D27.**
   - **8f. Backups (D27), 2026-11-09:** read in UpdraftPlus 1.26.14's code: its free version
     offers database encryption only with Premium. Compared with BackWPup, WPvivid and Duplicator
     (free versions): none is automatic, encrypted and off-site to the user's own storage at once;
     Duplicator Lite encrypts but has no schedule and no third-party storage. The user chose
     backups by hand (D27). UpdraftPlus on live had made one manual backup (2025-01-09, no remote
     destination, no schedule), but its folder `wp-content/updraft/` held old backup files, about
     two years old, locked (403) but database copies in the web root (checklist 3.7): the user
     deleted them on 2026-11-09, then deleted the plugin and the folder; checked from outside:
     `/wp-content/updraft/` and the plugin's files answer 404, like a folder that never existed.
     The first content export and the restore test (12.3) belong to go-live (step 9).
     Status: `[x]` 61bbe5b
   - **8g. Yoast's AI and data features (the user, 2026-11-09):** read in Yoast 28.8's code: the AI
     generator is on by default and sends page text to `ai.yoa.st` only when used; llms.txt and the
     Schema aggregation endpoint are off by default. The user turned the AI generator off, so no page
     text can go to Yoast's AI service, and left llms.txt and the Schema endpoint off. `bin/dev-site`
     sets it with the other Yoast settings. Found while adding it: the build's Yoast check compared
     within one run, where Yoast's in-memory copy answers with the value just set, and Yoast ignores
     names it does not know, so a misspelled or renamed setting passed. The build now stops on a
     name Yoast does not know and reads the values back in a separate run; a planted misspelling
     stopped it ("Yoast has no setting enable_ai_generatr"). Staging: Yoast SEO → Settings → Site
     features → AI tools → "Yoast AI" off, by the user (done 2026-11-09). Status: `[x]` d780942
   - **8h. Local visibility (the user, 2026-11-09):** being found for searches such as "acoustic
     guitar player Fayetteville". Search results are personal (place, history, device) and change
     daily, so a single search proves nothing either way; the proof is Google's own figures over
     weeks. Yoast's free version stays (switching would redo the setup for little gain; The SEO
     Framework and Slim SEO noted as free alternatives); none of Yoast Premium's features is needed
     for five pages. Parts:
     - **Search Console:** whether the user already has access (the DNS holds a
       `google-site-verification` record from an earlier verification, account not known); if not,
       a Domain property verified by a new TXT record in hPanel. Before go-live: a baseline of the
       old site's searches and positions (it names the old service area, so likely none for
       Fayetteville). At go-live: submit Yoast's sitemap and ask Google to re-check the main pages.
       **Done 2026-11-09:** the user had no access in the business Google account, so a Domain
       property was added there and verified by a new `google-site-verification` TXT record on `@`
       (Claude checked it at both name servers and public resolvers). The other verified owner is
       the user's own other Google account, which the older verification record belongs to; it
       stays (removing that owner and that record later is optional). **Baseline (the last 3 months
       to 2026-11-09):** 84 impressions, 6 clicks; the only query listed is a phonetic misspelling
       of the user's name (Google hides rare queries). People find the site when they already know
       the user's name; none find it for a service in a place. The aim after go-live: queries for a
       guitar player or guitarist in Fayetteville, Southern Pines or nearby appearing, with rising
       impressions.
     - **Google Business Profile** (the user, outside the site): name, service area (Fayetteville,
       Southern Pines and surroundings, D22), contact and website the same as on the site;
       verified by Google (phone, video or postcard); reviews from people who hired the user.
       **Optional, the user undecided (2026-11-10):** the user worried about who else could find
       them. Discussed: the address can stay hidden for a business that travels to its customers,
       contact can be the website only, but reviews cannot be switched off. Nothing waits on it.
       **Declined by the user (2026-11-15).** Accepted: most likely no place in Google's map
       results, which list businesses from their Business Profiles (Google's help, "Tips to improve
       your local ranking", says local results rest on relevance, distance and prominence, and that
       a verified profile makes appearing more likely; it does not say a profile is required); the
       site is found through the ordinary results (1c's search work), measured in Search Console. The Yoast scores are not affected (Yoast checks only the
       pages). It can be reversed at any time; nothing on the site depends on it.
     - **Local structured data:** the page data names a performer and the areas served, added in
       code that extends Yoast's own (its Local SEO add-on is paid), tested on the dev site.
       **Built 2026-11-11:** Google's LocalBusiness documentation requires only a name and lists no
       service area (a travelling business's area comes from the Business Profile), so the gain is
       small; the user chose to build it anyway, as it is cheap and repeats the page text. The
       child theme's `hbmusic_describe_organization()`, on Yoast's `wpseo_schema_organization`,
       makes the Organization `["Organization", "MusicGroup"]` (schema.org: also a solo musician)
       with `areaServed` as two `City` entries from `HBMUSIC_AREAS_SERVED`, keeping Yoast's name,
       logo and links. Yoast builds the piece only for a company with a name and a logo, so
       `bin/dev-site` gives the dev site a stand-in. Tested in `seo.spec.ts`, shown to fail with
       the filter off and with an empty town list. Staging's page source checked by the user after
       the deploy (2026-11-11): the types, the real name and logo, both towns. No `sameAs` yet:
       Yoast's "Other profiles" can add the Facebook page, in the admin (optional; on live at
       step 9).
     - **The redirects of D22** (`/video/`, `/audio/`, `/contact/`) in code or a free plugin, not
       Yoast Premium's redirect manager. **Built 2026-11-10 (option A, the user):** in the child
       theme, `hbmusic_redirect_old_address()` with the list `HBMUSIC_OLD_ADDRESSES`, a permanent
       redirect (301) to `home_url()`'s page, at `template_redirect` priority 1, before WordPress's
       own redirects, so an old page left in the database is not shown instead (checked by hand
       with a published "contact" page on the dev site). Option B, the free Redirection plugin, was
       not taken: its settings live in the database where no test reaches them, and it logs
       visitors' addresses by default. Tested by `redirects.spec.ts` (each old address, a mixed-case
       one, and an address never a page staying 404), shown to fail on an empty list and on a
       redirect-everything fault. Left: checked on staging after the deploy.
     - **After go-live:** Search Console's searches, impressions, positions and clicks recorded
       here at about 2, 4, 8 and 12 weeks; rankings take weeks to months to settle, and changes in
       between are noise.
     Status: `[~]`
   - **8i. Wordfence on live (2026-11-09, the user in the admin, Claude checking each screen):**
     Login Security showed two-factor login Optional for Administrator (Required for every other
     role, which no account has): set to Required; logging out and in asked for the code.
     Wordfence's recovery codes are in the user's password notes (the user, 2026-11-09). Wordfence's own note says two-factor
     covers only username and password logins, so "Disable XML-RPC authentication" was switched
     on; Application Passwords were already disabled by Wordfence. The firewall was found already in
     Extended Protection (all PHP requests through the firewall first). Its warning: before a move
     to a new host or location, Extended Protection must be removed (Wordfence → Firewall → Manage WAF),
     or the site shows "file not found" errors; noted in step 10. The emergency way in, should
     two-factor fail: rename `wp-content/plugins/wordfence` in hPanel's File Manager, log in, rename
     it back. Left: Wordfence's auto-updates (the update routine, 8j), and testing that repeated failed
     logins are blocked, on staging (checklist 4.3). **Login protection, 2026-11-10 (checklist
     4.3):** the lockout itself was not tested (the user: Wordfence's own code; this project tests
     its setup). Instead, on staging and live, by the user: Brute Force Protection on, lockout after
     5 failed logins or 5 password-reset attempts within 4 hours, for 4 hours; invalid usernames
     not locked out at once (the user's choice, against a typo locking the user out); leaked
     passwords refused for admins; strong passwords, hidden user names, no 'admin' registration,
     no username discovery, no application passwords, POST requests without User-Agent and
     Referer blocked. Names blocked at once: `admin`, `administrator`, `root`, `test`, `user`,
     `wordpress` on staging; on live the same without `admin`, and the old admin account's name is
     added there at step 9, once that account is gone. IP detection: staging uses `REMOTE_ADDR`;
     live sits behind Hostinger's CDN (on for live, off for staging), Wordfence had chosen
     `X-Real-IP`, and since the server already puts the visitor's address in `REMOTE_ADDR` (both
     showed the user's own), live was set to `REMOTE_ADDR`, which a visitor cannot fake; it still
     matches. Done for 4.3.
   - **8j. The update routine (2026-11-10)** *(settled 2026-11-11, further down: Hostinger
     installs security updates only, the monthly check the rest by hand, staging first; the
     timing test below was dropped, and the weekly check was built as the versions check):*
     live's and staging's Plugins pages have no
     "Automatic Updates" column, not even under Screen Options. hPanel shows "Smart auto-updates"
     selected: "Hostinger will manage updates for WordPress core, themes, and plugins. A must-use
     plugin will be installed to turn off native WordPress updates." So step 0f and open item 3
     ("updates only WordPress itself") were wrong, and staging's "Wordfence auto-updates on"
     (3g-1) has no effect. The plugin list shows "Hostinger Smart Auto Updates" twice, both
     inactive; the updates run from Hostinger's must-use plugin. Wordfence 9.1.0 (released
     2026-11-09; its changelog names no security fix) was on neither site: staging was updated by
     hand and works (pages, login with two-factor). **Chosen: A (the user), waiting on a test of
     Hostinger's timing:** live stays on 9.0.2 to see when Hostinger updates it; the user looks
     every few days and notes the date. Deadline 2026-11-17: if still 9.0.2, the user updates by
     hand, and A needs a reminder in the monthly check, or B (updates by hand, staging first) is
     chosen. A newer Wordfence version marked as a security fix before then is installed by hand at
     once. A, once confirmed: Hostinger updates both sites; a weekly GitHub check compares the dev
     site's pins (`tools/versions.sh`) with WordPress.org and opens an issue when one is behind; the
     monthly check (`docs/ROUTINES.md`) adds a look at live's Plugins page for an update waiting
     more than a week or two.
     **Settled 2026-11-11, replacing the timing test:** under Smart auto-updates, hPanel's Customize
     sets WordPress core, themes and plugins to "Security updates only", on staging and live (seen
     by the user). So Hostinger installs only what it counts as a security fix, and Wordfence 9.1.0
     (no security fix named) was not installed on live in two days (9.0.2, read from outside on
     2026-11-11). The timing test could never end and is dropped. Customize belongs to Smart: with
     Native selected, its values change and themes and plugins are not offered at all (seen by the
     user, nothing saved). **Chosen (the user): keep "Security updates only"**,
     and the monthly check updates the rest by hand, staging first, then live
     (`docs/ROUTINES.md`); not "all updates", which would bring new releases to live without
     staging seeing them first. The weekly GitHub check of the dev site's pins stays planned, as
     the early notice (built the same day, below). Live's Wordfence updated by hand on 2026-11-11 (pages and login with
     two-factor checked by the user): it got 9.1.1 (2026-11-10, only its bundled certificate list,
     `cacert.pem`), newer than staging's 9.1.0 of the day before, since "Update now" installs the
     newest release; staging then updated to 9.1.1 as well. So the monthly check updates staging
     and live in the same sitting and checks that the versions match first. Status: `[x]`
     **The weekly pins check (2026-11-11)** *(renamed the same day to the versions check:
     `bin/versions-check`, `.github/workflows/versions.yml`, branches `versions/…`; this paragraph
     keeps the names used at the time):* the user first questioned it (the monthly check
     already shows waiting updates), then kept it with several sites in mind, where looking by
     eye does not scale; it runs on GitHub's clock, with no session and no computer. Design agreed
     with the user: `bin/pins-check` asks WordPress.org's API (`api.wordpress.org`, its only
     network destination) for the newest version of each pin; a version must be digits and dots,
     or the run stops; a release under 7 days old waits (as Dependabot's cooldown). A plugin gets
     a branch from `main` raising its pin, a pull request, and its tests started with
     `gh workflow run check.yml`, since GitHub starts no tests for a pull request opened with its
     own token without an approval click (GitHub's GITHUB_TOKEN docs); the user merges it on
     GitHub (`docs/ROUTINES.md`). The theme gets an issue only: a SHA-256 computed from the same
     download would prove nothing. A proposal once opened, even if closed, is not repeated.
     `.github/workflows/pins.yml` runs it Mondays and by its "Run workflow" button, with the
     wait as an input. The first real case: Contact Form 7 6.2.5 (2026-11-10). Proof after the
     merge, since GitHub offers the button only for a workflow on `main`: the theme's pin lowered
     on a trial branch (an issue expected, then closed), and a run on `main` with no wait (the
     pull request for 6.2.5, its checks counted for the merge).
     **Proof, 2026-11-11:** on the trial branch (theme pin 1.4) the run opened issue #31, a second
     run found it and opened none, Contact Form 7 waited (1 of 7 days); the issue was closed and
     the branch deleted. The run on `main` with no wait pushed `pins/contact-form-7-6.2.5`, then
     GitHub refused the pull request: "GitHub Actions is not permitted to create or approve pull
     requests", a repository setting off by default. Switched on by Claude with the user's yes
     (`gh api …/actions/permissions/workflow`: `can_approve_pull_request_reviews` true, the
     default token still `read`); approving changes nothing here, since `main` requires checks,
     not reviews. The run had left its branch behind, which the next push would have hit, so the
     script now removes a `pins/…` branch that has no pull request before making it again. The
     6.2.5 pull request, once open, waits until 2026-11-17 (a week after the release) before
     the user merges it.
     **Then, with the leftover branch planted by hand:** the run removed it, made it again and
     opened #33. Its tests started through "Run workflow" passed (`check`, `dev-site`) but #33
     stayed blocked: GitHub counts for a pull request only the runs that belong to it, and that
     one, the `pull_request` run, waited for approval ("action_required"). **Chosen (the user):
     the user clicks "Approve and run"** on each proposal, rather than a stored key (a
     fine-grained token: write access as a secret, renewed at least yearly on every site) or a
     GitHub App (the cleanest automatic route, but much setup; worth it if more is automated
     across many sites later). The script no longer starts the extra run, and the workflow
     drops its `actions: write` right. **Renamed (the user):** "versions check", since it covers
     the theme too: `bin/versions-check`, `.github/workflows/versions.yml` (the "versions"
     workflow), proposal branches `versions/<slug>-<version>`; the names above are as they were
     then. #33, on the old branch name, is closed and the renamed check run once with no wait, so
     the first pull request under the final design shows "Approve and run".
   - **8k. Server hardening (2026-11-10):** Claude checked live from outside, read-only (22
     requests): dotfiles, `wp-config.php` backups, the debug log, the installer, archives and
     dumps are refused or absent; `wp-config.php` runs and sends 0 bytes; the folder listings are
     refused or empty. Found: the plugins' and themes' `readme.txt` (Wordfence's naming 9.0.2),
     `readme.html` and `license.txt` answered 200, and every PHP response named the PHP version
     (`X-Powered-By`). Done, by the user in File Manager on staging, Claude checking from outside
     before and after:
     - **The version files refused (`docs/SITE_CHECKLIST.md` 3.6):** at the top of staging's
       `.htaccess`, outside the site password's block and WordPress's, with a backup of the file
       on the user's computer first:
       ```apache
       # Refuse the files that reveal versions (docs/SITE_CHECKLIST.md 3.6).
       <FilesMatch "(?i)^(readme\.(html|txt|md)|license\.txt|changelog\.(txt|md))$">
       	Require all denied
       </FilesMatch>
       ```
       `readme.html`, `license.txt` and Wordfence's `readme.txt` answer 403, before the site
       password; the lock, the login and the admin as before.
     - **No PHP in `uploads/` (3.5):** a new `wp-content/uploads/.htaccess` (there was none):
       ```apache
       # No PHP runs from uploads (docs/SITE_CHECKLIST.md 3.5): an uploaded file can never run as code.
       <FilesMatch "(?i)\.(php[0-9]?|phtml|phar|phps)$">
       	Require all denied
       </FilesMatch>
       ```
       Proven with a test file: `php runs` before, 403 after (seen by the user, logged in; here
       the site password answers first), then removed; the Media Library's images still load.
       Hostinger's File Manager has no "new file" button: the files were made on the user's
       computer and uploaded, a dotfile under a plain name and renamed.
     - **The PHP version header removed** by the Site Hardening plugin
       (`includes/php-version.php`, at `plugins_loaded` priority 0, ahead of its own XML-RPC
       refusal, which ends the request), checked on seven kinds of response in
       `tests/scenario/dev-site-hardening.sh`; a server setting (`expose_php`) would not move with
       the code.
     - **Permissions (2.6, 3.4), 2026-11-11:** the user ran read-only `find` and `stat` over
       SSH on both sites, the output masked (`~` for the home folder, `[account]` for the
       account's name) so it could be pasted: nothing world-writable, nothing owned by another
       account, every folder 755, every file 644 apart from Wordfence's seven `wflogs/` files at
       600 (Wordfence's own, stricter); `.htaccess` and `.htpasswd` 644, as the web server must
       read them. `wp-config.php` was 644; set to 600 by the user, staging first, then live, each
       checked by the user in the admin and by Claude from outside (staging's then answers 403,
       live's still 200 with 0 bytes; why they differ is not known, and neither shows anything).
     HSTS (3.1) at step 9. Status: `[x]`
   - **8l. Cache after deploys (2026-11-11):** Claude asked live from outside, read-only, each
     address twice. Hostinger's CDN keeps no copies of pages (`x-hcdn-cache-status: DYNAMIC`), and
     no cache plugin is installed, so a deploy shows at once. Static files carry `cache-control:
     public, max-age=604800`: browsers keep them up to 7 days (the CDN answered `MISS` both
     times). On the new site that matters only for pictures: its styles come from `theme.json`,
     written into each page, and WordPress's and the plugins' scripts carry `?ver=` in their
     address; the logo has none. So a changed picture gets a new file name
     (`docs/ROUTINES.md`). Measured on the old site; step 9 checks the new one shows `DYNAMIC`
     too. No page cache unless the speed check (checklist 8.1) asks for one. Status: `[x]`
   - **8m. The checklist items left for step 8 (2026-11-11):** checked by Claude from outside
     (DNS, certificates, the registry) and by the user in hPanel and over SSH with read-only,
     masked commands. **Domain (11.3):** at Hostinger, transfer lock, auto-renewal (expiry
     2027-04-16), privacy protection and two-factor login all on. **CAA and DNSSEC (11.4):**
     Hostinger's agent advised against a CAA record (no fixed authority for its SSL and CDN);
     DNSSEC cannot work with Hostinger's DNS, whose nameservers sign nothing (no DNSKEY, no RRSIG;
     the agent's offer to enter DS values would have broken the domain). **Certificates:** Let's
     Encrypt, live to 2027-01-03, staging to 2027-02-01, renewed by Hostinger. **wp-config and
     options (2.2-2.4, 4.8):** debugging off and no log files on both; `siteurl` and `home`
     `https://`; `FORCE_SSL_ADMIN` left out (a redirect loop risk behind live's CDN, the
     server's forward does the job); `DISALLOW_FILE_EDIT` and closed comments and pingbacks set
     with WP-CLI on both. On live the constant first had no effect: the old site had left a
     comment open (`/*define( 'WP_ENVIRONMENT_TYPE', 'local' );`, closed only by the "stop
     editing" line), and WP-CLI wrote inside it. Fixed by making the two old lines `//`
     comments (a backup `~/wp-config.live-before-2026-11-11.php` first, outside the web folder,
     mode kept; `php -l` clean; live refuses `theme-editor.php`). The backup holds live's
     database password and is deleted once live has run a few days (deleted by the user over SSH
     on 2026-11-12, plan 9a). **Database (2.5):** each
     site's own user, for its own database only (WP-CLI cannot query: `proc_open` is disabled
     at Hostinger). **Checksums (5.4):** WordPress and every WordPress.org plugin verify on both
     sites. **FTP (3.8):** one account, Hostinger's main one (cannot be removed), not used by
     anything or by the user; its password is SSH's. **Mail score (11.2):** 9.2/10 on
     mail-tester (FluentSMTP's Email Test from staging through Brevo); DMARC stays `p=none`
     until a few weeks after go-live. **Wordfence (14.3), on live:** daily scans (last
     2026-11-10, 0 issues), alerts at every severity to the user's own address; a `wp_mail` test
     from live (the path Wordfence's alerts take) landed in spam, sent through Hostinger's
     relay as `wordpress@howardbuiemusic.com`; the user's Gmail filter now keeps that sender out
     of spam until step 9. Both test emails from that sitting came from live: staging sends as
     `website@howardbuiemusic.com` through Brevo, and its own `wp_mail` test (after
     `wp option get home` confirmed the site) reached the inbox with no filter involved. Since a
     failed `cd` once left the terminal's site unclear, a command meant for one site is preceded
     by `wp option get home`. Staging's alerts: the same address and severity as live's.
     **Uptime monitoring (14.1, 14.2), 2026-11-11: HetrixTools,** chosen by the user after a
     comparison of the free plans (from the providers' own pages): HetrixTools 15 monitors checked
     every minute from up to 4 locations, certificate and domain expiry on every HTTPS monitor, every
     alert channel (Pushover included) and status pages on the free plan; UptimeRobot 50 monitors
     every 5 minutes and business use explicitly allowed, but free certificate monitoring and
     Pushover unclear; Better Stack (10 monitors, "free for personal projects", Slack and email
     only) and StatusCake (10 monitors, 1 certificate, 1 domain) too limited; Uptime Kuma would need
     a server of its own, away from Hostinger. One account for all the user's sites, under the
     address the user's Hostinger account uses (not the music site's), with two-factor login.
     **Two conditions of the free plan:** the account must be logged into at least every 90 days,
     or its monitors stop (a warning email comes first), so the monthly check includes a login
     (`docs/ROUTINES.md`); and its terms call free services a "demo/trial" without restricting
     business use, so the sites the user runs without charging anyone stay on free, and customers' sites
     move the account to the paid plan (from $9.95 a month). Set up by the user, Claude checking
     each screen: contact list "Howard - own sites" with Pushover (the user key only; HetrixTools
     sends through its own Pushover app); one uptime monitor, "howardbuiemusic.com (live)", GET
     `https://howardbuiemusic.com/` (it answers 200 itself; `www` and `http://` forward to it),
     keyword `Howard Buie Music` (case sensitive; on the old site's home page 8 times, and the new
     site's title), from 4 locations (3 in North America, 1 in Europe), every minute, 3 tries per
     location, down when 3 of 4 locations agree (50% + 1, the lowest allowed), a 10-second
     timeout, the certificate and its host name verified, the alert at once and not repeated, the
     public report private. The monitor lists the certificate (2027-01-03) and the domain
     (2027-04-16), each warned 15 days before expiry: Let's Encrypt renews about 30 days before, so
     a warning means renewal failed with time left. It also watches the domain's name servers (a
     change is an early sign of a takeover); its server agent cannot run on shared hosting.
     **Proven:** the keyword changed to one not on the page brought a "down" alert to the user's
     phone through Pushover, and setting it back a "back up" alert. Staging is not monitored: its
     site-wide password answers 401 to every check (`docs/ENVIRONMENTS.md`). Status: `[x]`
   - **Scheduled checks can stop:** GitHub disables scheduled runs on a public repository after 60
     days without activity, so the weekly audits need regular activity, such as Dependabot merges.
   - **To consider then:** plugin auto-updates instead of trying each update on staging first; no
     page cache unless the speed check (8.1) fails, since a cache needs purging after deploys;
     sending the security headers from the theme, so they deploy with the code and follow a host
     move; an uptime service whose terms are read first (sources conflicted on UptimeRobot;
     settled in 8m: HetrixTools).
   Status: `[x]` (2026-11-11; 8h's "after go-live" measurements continue at step 9)
9. **Go live on Hostinger,** without the local leftovers (open item 1); check afterwards that
   they cannot be downloaded. Also:
   - a new admin account on the new site with a login name that is not easy to guess (the old
     one is short and was in the exposed `local.sql`); once the old account is removed, its name
     goes on Wordfence's list of names blocked at once (8i, login protection), and `admin` too, if
     no account has it;
   - live's mail through FluentSMTP and Brevo, as staging's; then a `wp_mail` test from live
     arrives in the inbox without the Gmail filter's help, so Wordfence's alerts are trusted on
     their own (8m); DMARC goes to `p=quarantine` a few weeks after go-live, once its reports
     show only the expected senders (11.2);
   - Brevo's Authorized IPs list holds live's server address (8, Brevo), and the old addresses'
     redirects are checked on live (8h);
   - from outside, the new site's pages answer `x-hcdn-cache-status: DYNAMIC`, so deploys show at
     once (8l);
   - live gets staging's two server rules (8k): the version files refused at the top of its
     `.htaccess` (a backup first; Wordfence's firewall optimization edits the same file), and
     `wp-content/uploads/.htaccess` with no PHP; both checked from outside as on staging, the
     uploads rule with a test file placed and removed;
   - the content comes from staging (D30, the user, 2026-11-12): exported there and imported into
     live through the admin (the deploy key cannot run WP-CLI), the hero photo uploaded once by hand,
     the settings set from this checklist; live's WordPress is updated in place (D31, the user,
     2026-11-12). New page content is ready before the theme is switched;
   - the booking form's plugin and Turnstile keys (Contact → Integration, 5e); the import file sets its
     From and To for live, and staging's were set by hand in its Mail tab;
   - from outside, after the switch: every page allows indexing and names one canonical address,
     its own, at the live domain (only live can show this, `docs/ENVIRONMENTS.md`, step 6);
   - Yoast SEO set as on staging (step 6): the version tested, author archives off, usage tracking
     stored off, Site features as on staging (the AI generator off, llms.txt and the Schema
     endpoint off, 8g), the Organization with its logo, the Site image
     renamed `howard-buie-share.png`, and the Site Title "Howard Buie Music"; then each page's
     source checked as on staging;
   - backups as D27 says: the first content export into `data/exports/` right after go-live, and
     the restore test of checklist 12.3 both ways (that export imported into a fresh site; a
     Hostinger restore tried on staging), with its date recorded here;
   - the Site Hardening plugin through the pipeline (a live destination, as 8a's), activated, and
     checked as on staging: the headers, `xmlrpc.php` 403, and the browser console on the pages,
     logged out and logged in; avatars off (Settings → Discussion → "Show Avatars", 8e);
   - the site icon from `data/photos/web/howard-buie-icon-696.png` (Settings → General → Site
     Icon, 5f), seen in the browser tab afterwards;
   - the 108 songs come with staging's export (D30), not from `data/song-list/songs-import.xml`;
     WordPress's importer is deleted again afterwards, as on staging (5a);
   - the deploy pipeline (3g) points at the live site, after the staging site has proven it.
     (Replaced, 2026-11-22: `bin/deploy`, item 5; the design below is history.)
     The design, chosen by the user on 2026-11-04 (option B): a merge to `main` runs the
     checks, then deploys to staging automatically and checks it, as since 3g-3; then GitHub
     asks for the user's approval ("Review deployments"), and only after it deploys the same
     `main` commit to the live site, never a copy of staging's files, with the same file and
     page checks afterwards. Staging is where the next live deploy is staged (the project's
     `CLAUDE.md`, Terms). Built as a second job in a `production` environment with the user as
     required reviewer, its own restricted key and server destination (as 3g-2). The other
     option, live deployed automatically right after staging passes (A), stays possible later,
     once changes are routine.

   **The order (D31).** Each item is ticked here with its date as it is done; anything found on
   the way becomes a note or a new item, not a detour.

   *Stage A: preparation; live untouched.*
   - [x] 9a. The user: live's wp-config backup in the home folder deleted (8m; done 2026-11-12,
     over SSH, since hPanel's File Manager shows nothing above `public_html`); HetrixTools'
     two-factor login on (the user, 2026-11-12).
   - [x] 9b. **Done 2026-11-22 by `bin/deploy` (item 5, the template plan's step 1.4):** staging,
     then live, from `main`'s commit, through each place's own restricted key; everything below
     is history. **For go-live, replaced by a hand upload (D33, the user, 2026-11-17);** `bin/deploy`
     (item 5) follows after go-live. At 9h, Claude builds one zip each of the child theme, Song
     List, Site Hardening and Editing Help from `main`'s commit that staging runs (`git archive`,
     each with its folder name), lists the files in each, and gives their checksums; the user
     uploads them in live's admin (Appearance → Themes → Add New → Upload Theme; Plugins → Add
     New → Upload Plugin), activating only the plugins at 9h and the theme at 9k. A later
     change to live before item 5 is the same upload ("Replace current with uploaded"), staging
     first as always. The design below is stale (item 5 rewrites it).
     ~~The live deploy job (the design above), through a pull request with the review gate:~~
     a `production` environment with the user as required reviewer, its own restricted key and
     server destinations for the child theme, Song List and Site Hardening (as 3g-2 and 8a). Its
     checks afterwards must hold before the switch too (the files in place; the old theme still
     active). Its first run puts the files on live without activating anything: an inactive theme
     or plugin runs no code.

     **Paused, superseded by the DTS Operations Handbook's topic 2 (2026-11-13),** decided the
     same day (chapter 2, H8-H11): GitHub keeps and checks the code but never reaches a server;
     `bin/deploy staging|live` runs from the user's computer, refuses a commit not on GitHub's
     `main` or without passing checks there, shows the commits it will deploy, and on this site
     gives live only the commit staging runs. 9b is rewritten from chapter 2 when step 9 resumes,
     drawing on parts of the design below (the generic page check, the known limit, the order of
     work); the GitHub environment, the restricted live key and the approval step are dropped.

     **The design, agreed with the user on 2026-11-12** (each step of today's staging deploy
     examined first; the user's questions found three flaws in Claude's first draft, fixed here):
     - Kept as it is: the tests on every pull request (the gate before `main`) and again on
       `main` (the exact commit to be deployed is tested, independent of the branch rule staying
       on); the secrets only in an environment; the private temporary key folder; the pinned
       server identity; one deploy at a time, never cancelled (on `main`, runs are never
       cancelled; GitHub keeps one waiting, the newest); the weekly run; the "Run workflow"
       button; actions pinned by commit, read-only token; failed tests' traces kept a week.
     - One program for both places, `bin/deploy staging|live`, replacing `bin/deploy-staging`:
       each place's destinations and checks are settings. The copy compares by contents
       (`--checksum`), so the separate file-by-file pass afterwards is dropped (rsync verifies
       every file it sends).
     - The page check becomes a generic health check, `bin/site-check <address>` (optional login
       for staging's outer lock, none for live), knowing nothing of the site: it asks WordPress
       for its published pages (`/wp-json/wp/v2/pages`, which answers logged-out visitors only
       with public pages; seen on the dev site 2026-11-12), up to a cap, and requires each to
       answer 200 within a time limit, with the child theme's body class and without WordPress's
       critical-error page, retrying up to a deadline (the server's PHP cache notices new files
       after a few seconds). An unreachable, malformed or empty page list fails, never skips. The
       cap, time limit and deadline are settings. It runs in `bin/test` against the dev site and
       is shown failing on planted faults (a broken page, the theme not active, the page list
       unavailable). Added 2026-11-15 (the user, with 1c): each page must also have a search title
       and description within their limits (H62), exactly one main heading, and a description on
       every picture; each shown failing on its own planted fault.
     - `deploy-live`: after `deploy-staging` in the same run (the same commit, never a copy of
       staging's files), in the environment `production`: the user as required reviewer,
       "Prevent self-review" off (the user merges and is the only reviewer), `main` only, no wait
       timer. Its own key, restricted on the server like staging's
       (`restrict,command="rsync --server --daemon --config=~/.deploy/rsyncd-live.conf ."`),
       naming three destinations, `live-child-theme`, `live-song-list` and
       `live-site-hardening`, each exactly one folder created empty beforehand, so a copy that
       mirrors its folder cannot touch other themes or plugins. Proven by refusal: the live key
       cannot open a shell or reach staging, staging's key cannot reach live, a branch other
       than `main` is refused by the environment.
     - The user's rule: approve the newest waiting deploy when staging looks right. Rejecting loses
       nothing (each deploy copies the whole current version), but marks that run failed (GitHub's
       "Reviewing deployments": "If a job is rejected, the workflow will fail"). Checked in
       GitHub's documentation on 2026-11-12: a concurrency group holds one running and one waiting
       job, a newer one replacing the waiting one; whether a job waiting for approval counts as
       waiting there, and how long it may wait, the pages do not say: seen in the first runs.
       Approving only the newest makes either case safe (live never gets a version older than one
       already offered).
     - Known limit, accepted: during the copy's second or two a visitor may get a page from
       mixed old and new files; an atomic swap would need server features the restricted keys
       exclude. The user chooses a quiet moment to approve.
     - A red deploy: staging failing means live is never offered; live failing is rolled forward
       (the change reverted on `main`, its deploy approved), an interrupted copy re-run;
       Hostinger's daily backup as the last resort. Written into `docs/ROUTINES.md`.
     - Until 9k the user rejects live deploys; at 9k one is approved (its check fails on the old
       theme as expected), the theme activated, the check re-run.
     - Order: Claude's read-only checks (the page list on staging and live through Wordfence,
       GitHub's rule for waiting deployments); the user's key and server setup (a read-only
       listing first), the refusal tests; the GitHub environment; then the pull request, with
       `CLAUDE.md`, `docs/ROUTINES.md` and `docs/ENVIRONMENTS.md` updated.
   - [x] 9c. (2026-11-17: exported to `data/exports/2026-11-17-staging-content.xml`; the content list in `data/records/content-list-2026-11-17.md`. Found and fixed before the final export: the menu's Book link was a full staging address, now `/hire-acoustic-guitarist/`. The Songs photo must be uploaded by hand too, 9k.) Just before the export, both trashes on staging (Posts and Pages) emptied, so trashed
     items such as WordPress's "Hello world!" post and the old privacy draft (trashed 2026-11-15)
     cannot travel to live: the "All content" export takes every item except auto-drafts, trashed
     ones included (`post_status != 'auto-draft'`, WordPress 7.1.4's `wp-admin/includes/export.php`,
     checked 2026-11-15). Also checked first: no saved copies of template parts or templates on
     staging (item 1e), since the export would carry them to live.
     Staging's content exported (Tools → Export → All content) into `data/exports/`;
     Claude reads it and lists what it carries (pages with their templates, songs, the menu, the
     booking form, template parts edited in the Site Editor, media entries) and what it does not.
     From chapter 8 (1d, 2026-11-17): from the export until 9j's import the user does not edit
     staging, since an edit made after the export never reaches live; and a content list is made
     from the export (the counts of pages, songs, menus, forms and media entries), which 9j
     checks on live.
   - [x] 9d. (2026-11-17, Claude, on a throwaway Docker site at port 10104, removed afterwards: WordPress 7.1.4, the theme and plugins as on staging, the WordPress Importer 0.9.7. All 6 pages at their addresses with their templates and Yoast titles, 108 songs, the header picking "Main menu" by itself with its five links, the Book page's form found by its name, the videos, an empty PHP log. Found: the 7 pictures fail with 401 (staging's password); an existing page with the same address, even a draft such as WordPress's own Privacy Policy, gives the imported page a "-2" address; Contact Form 7 creates a sample "Contact form 1" when activated; the front page and the address style are not carried.) A rehearsal: that export imported into a throwaway WordPress (the dev site's images,
     without its test pages), to see before live what the importer does with the addresses, the
     templates, the menu, the form and the template parts, and what must be set by hand after.
     What it finds also corrects the refresh routine of 9q.
   - [x] 9e. (2026-11-17: a Hostinger backup of live at 06:54, made by the user's first click although hPanel reported an error; live's old content in `data/exports/2026-11-17-live-old-content.xml`: 7 pages, 3 posts "Video 01-03", 2 reusable blocks, the old menu, 6 media entries. Its addresses not yet covered, `/audio-and-video/` and `/video-01/` to `/video-03/`, now redirect to Music, handbook 12, 9.4.) Just before stage B: a Hostinger backup of live made by hand (hPanel), and live's old
     content exported into `data/exports/` (the way back, D27).

   *Stage B: setup on live, behind the old look (visitors see no change).*
   - [x] 9f. (2026-11-17, by the user: the new admin with two-factor, tested; the user's Editor, tested; live's admin email the same address as staging's.) The new admin account (a name that is not easy to guess, two-factor login with
     Wordfence); the rest of step 9 done with it. The user's own Editor login too (1d-3).
     Live's admin email (Settings → General) chosen with the user: an address the user reads,
     since WordPress's own notices go there (2026-11-17: staging's is the user's third address,
     not the business one; its change, recorded as pending on 2026-11-09, never started).
   - [x] 9g. (2026-11-17, by the user: FluentSMTP on live connected to Brevo with live's own API key, From forced to website@, Delete Logs 60 days with Log Emails off, Pushover alerts with live's own application token; the Email Test arrived at once. Brevo's IP blocking is on and its one authorized address is the Hostinger server live and staging share, so live needed no new entry and 9r keeps it. The alert path is shown by 9k's real booking request.) Mail: FluentSMTP connected to Brevo as on staging, live's server address in Brevo's
     Authorized IPs, a `wp_mail` test in the inbox without the Gmail filter's help (8m); its log
     as on staging: Log Emails off, Delete Logs "After 60 Days" (set while Log Emails is switched
     on, since the field is hidden otherwise; then switched off and saved), as the privacy policy
     states (`docs/ENVIRONMENTS.md`).
   - [x] 9h. (2026-11-17, by the user from the zips of 181eef0: the theme installed, not active, its card with the picture and no parent warning; Song List 0.2.1 and Editing Help 0.1.1 active; Site Hardening 0.2.0 installed, inactive until 9l; Contact Form 7 6.2.5, FluentSMTP 2.4.5 and the WordPress Importer 0.9.7 active.) Contact Form 7 at the version staging runs (6.2.5 not before 2026-11-17), Song List
     activated, WordPress's importer installed. In Cloudflare (the account under the user's
     third address), the Turnstile widget's hostnames hold `howardbuiemusic.com` (without it the
     booking form on live refuses every request): `[x]` found already there beside
     `staging.howardbuiemusic.com`, 2026-11-17 (the user; an earlier reading had seen only
     staging's).

   *Stage C: the switch (a short window; the old site has little traffic).*
   - [ ] 9i. The old pages to the trash (the inventory's list, step 2): every page, drafts included (WordPress's own Privacy Policy draft and "Sample Page" too, if there), and the three old posts "Video 01-03" (9e), since any page holding an address makes the imported one "-2" (9d).
   - [x] 9j. (2026-11-17: imported as the new admin, attachments unticked, the 7 media entries reported failed as in 9d; 6 pages at their own addresses with staging's templates, checked from outside; songs and the booking form seen by the user; the importer deleted.) Staging's export imported, assigned to the new admin, "Download and import file attachments" left unchecked (the pictures cannot come from staging, 9d); each new page checked at its
     own address (no `-2`) and with its template as on staging; the importer deleted. 9c's
     content list matched on live: every page, song, menu, form and media entry came over.
   - [x] 9k. (2026-11-17, by the user: the theme active, Home the front page, addresses already "Post name", the hero and Songs pictures uploaded with their descriptions, the site icon, live's own Turnstile widget and keys, the form's From retyped (the import carried staging's, which Contact Form 7 flagged), its messages checked, the privacy page set, the tagline replaced (it still named the Mid Ohio Valley); a real booking request arrived. The new site is live.) The child theme activated; Settings → Reading with Home as the front page; Settings → Permalinks checked to be "Post name" (9d); the menu,
     the hero photo uploaded by hand into Home's hero and the Songs photo into its Media & Text block (9c), the site icon, the booking form's Turnstile
     keys and its Mail tab's From and To, and its Messages tab's "sent" and "sending failed"
     texts, copied from `config/booking-form-messages.json`; one real booking request arrives,
     showing the "sent" text. The privacy page as
     on staging (2026-11-15): one privacy page only (live's old ones trashed), its slug
     `privacy-policy`, the page set in Settings → Privacy ("— Privacy Policy Page" beside it in
     Pages), and the footer's link opening it in a private window.

   *Stage D: checks and cleanup, from outside.*
   - [x] 9l. (2026-11-17: Site Hardening 0.2.0 active, its headers and HSTS seen from outside, no PHP version header, XML-RPC 403, Yoast's comment gone; avatars off; the version files 403 and no PHP in uploads (a test file 403, then deleted), `.htaccess` backed up first; every page loads in a browser with the policy, videos and the spam check included. Two console messages from outside code, harmless: YouTube's player asking for compute-pressure, and Cloudflare's script probing `data:`; a booking request sent with the policy on arrived.) Site Hardening activated and checked as on staging; avatars off; staging's two server
     rules (8k) and HSTS (3.1).
   - [x] 9m. (2026-11-17, parts A-E in the Current position: Yoast, Search Console, HetrixTools, the launch baseline in `records/search.md`, Site Health, the secrets check, the keyboard pass; PageSpeed (8.1) fails on Home and Music only, from YouTube's players, fixed by 9v.) Yoast as on staging, each page indexable with its own canonical address at the live
     domain; `x-hcdn-cache-status: DYNAMIC`; the old addresses' redirects; the local leftovers
     still 404; HetrixTools' monitor up with its keyword found. The launch baseline of the
     search work (1c; the handbook's 12, 9.6, the user, 2026-11-16): for every page on live, a
     screenshot of Yoast's panel alone (never the admin bar, which shows the login name), with
     both the SEO and readability results open, saved under `records/`, and in each page's entry
     of `records/search.md` the date, Yoast's version and a written reason for each check that is
     not green; the user's acknowledgment noted there with its date. Chapter 12's other
     launch-day checks (1d, 2026-11-17): each secret found only where it belongs (1.5), a
     keyboard-only pass of every page (7.2), PageSpeed Insights rating Home and each template
     "good" on mobile (8.1), and Site Health with no critical issue (14.5); the results into
     the status sheet (item 3).
   - [ ] 9n. Cleanup: Contact Form 7's sample "Contact form 1" deleted (9d); `music-lite` and `music-lite-child` deleted, the trash emptied, old revisions
     removed, the old admin account removed (its content given to the new one) and its name, and
     `admin`, on Wordfence's list of names blocked at once. WordPress's sample "Hello world!" post
     and "Sample Page" removed if live has them (staging's were trashed 2026-11-15). Done two
     weeks after the switch, not the same day (chapter 8's way back, 1d, 2026-11-17): until
     then, reactivating `music-lite` returns the old look, with the 9e backup and export behind
     it. No new security keys here (the user, 2026-11-17, after first agreeing on a wrong
     premise): live's were already replaced on 2026-11-02 (0d); a login name is not a key, and
     removing the old admin ends its sessions; new salts could also leave FluentSMTP unable to
     read its stored Brevo key, which its form says is encrypted with them (not read in its
     code). Replaced again only if they may have leaked.
   - [ ] 9o. Backups (D27): the first content export into `data/exports/`, and the restore test of
     checklist 12.3 both ways, with its date.
   - [x] 9p. ~~From then on, every merge reaches live through the approved deploy job.~~ Replaced
     (2026-11-22): every change reaches staging and then live by the user's `bin/deploy`
     (item 5); a merge deploys nothing by itself.
   - [ ] 9q. Staging's content refreshed from live (the user, 2026-11-12), as
     `docs/ROUTINES.md` ("Refreshing staging's content from live") describes, so staging starts
     out matching live. Content is edited on live from now on and never sent up from staging;
     staging is refreshed from live before a major change to the look is judged there, so it is
     judged on the real pages. Content only: a copy of live's whole database would overwrite
     staging's own settings and carry visitors' data (D30's reasons). The routine is written
     provisionally now and confirmed or corrected here with what 9d and this first run find.
   - [ ] 9r. Staging removed, its job as the build's preview done (D32, the handbook's 12, 3.9):
     after 9q's refresh is no longer needed and the user has approved the new site, staging's
     files, database and subdomain are deleted at the host, with its server rules, its deploy
     destination and key (not its address in Brevo's Authorized IPs, which live shares, 9g), its Turnstile widget "Howard
     Buie Music" (live has its own since 9k), its HetrixTools or other
     monitors if any, and its DNS record; checked from outside that the address no longer
     answers. Before the first monthly update after that, local staging is set up as the
     handbook's H7 describes (a copy of live on the user's computer, no internet access), and
     `docs/ROUTINES.md` changes from "staging first" to local staging.
   - [x] 9t-5. (Merged 2026-11-17 as 505d88b, uploaded on live by the user; checked there in Chromium and WebKit: a tap beside the menu closes it.) **A tap beside the open menu closes it on iPhones too (found on live 2026-11-17, checked from outside in WebKit):** WordPress closes its menu only when the focus leaves it, and Safari moves no focus on a tap on plain text, so the menu stayed open; the earlier WebKit test passed by luck, its tap landing on a dev-site button. `assets/js/menu-close-outside.js` (the user's yes for a script): on a press outside the open menu it presses the menu's own close button (`pointerdown`, since Safari sends no click there), loaded only with a navigation block. The test now taps plain content beside the panel and first requires the spot to be no link, button or field; with the script off it failed in WebKit, as on live.
   - [x] 9t-4. (Merged 2026-11-17 as 92657a5, uploaded on live by the user; checked there: 98 px wide at the right edge, all links reachable.) **The hamburger menu as a small panel at the right (the user, 2026-11-17: the drop-down still covered "everything next to it"; only "a little bit wider than the widest word"):** the open panel fits its content (`width: max-content`) against the right edge, with the header's hairline on its left and bottom edges and the theme's panel radius on its bottom-left corner; the page shows beside it and below it, and a tap there closes it. `header.spec.ts` checks it is narrower than half the window, ends at the right edge and leaves the page visible to its left; the full-width version planted back failed (390 px wide).
   - [x] 9t-3. (Merged 2026-11-17 as 0392f19, on live with the zip of 0392f19.) **Media & Text lined up (the user, 2026-11-17, after Book got the Songs photo in the same block):** WordPress pads the block's text 8% on both sides, so beside a picture it started 42 px (computer) and 27 px (phone) inside the page title's edge. `media-text.css`, loaded with the block: no padding on the text's outer side, none on a phone; on a phone, with the picture on the right, the text first, then a gap, then the picture (WordPress stacks the picture first, which the user had been told wrongly would not happen). Tests in `media-text.spec.ts` on two stand-ins on the dev Songs page; WordPress's default failed four of them (42.8 px, 27.4 px), and the text-first rule planted on every block failed the picture-on-the-left test. Left: merge, the theme zip on live.
   - [x] 9t-2. (Merged 2026-11-17 as a28d715; the theme zip for live built.) **The hamburger menu as a drop-down (the user, 2026-11-17: "the black screen doesn't look right"; a tap on the page should close it):** the open panel starts at the header's bottom and is only as tall as its links, on the header's frosted background, with the page visible below; the close button takes the menu button's place in the header and the menu button hides meanwhile; the links slide down in 200 ms (`motion.menuDrop`), not with reduced motion. WordPress's own focus handling closes it on a tap outside, checked in Chromium and WebKit (Safari's engine; `hamburger-menu-webkit.spec.ts`), so no script of the theme's own. Built 2026-11-17, tests in `header.spec.ts` with helpers in `hamburger-menu.ts`; four planted faults caught, and the tap test made to require a tap inside the window after a full-screen fault let the Chromium one pass. Left: merge, the theme zip uploaded on live.
   - [x] 9t. (Live 2026-11-17: #68 merged as 5e4d1cb, the theme zip uploaded by the user with "Replace current with uploaded"; at iPhone size the open menu fills the window and all five links are reachable, checked from outside. Built 2026-11-17: the blur and the see-through background on a `::before` layer behind the header, `isolation` keeping it behind the header's content; `header.spec.ts`'s new tests, the open panel at phone size filling the window with every link reachable at its centre, and the header still frosted, both failing on the old style (panel 60 px) and on the blur planted back on the header. Left: the theme zip uploaded on live, and a check of the menu there.) **The phone menu, the hamburger menu (found by the user on live, 2026-11-17):** opening it shows only "Home". The sticky header's `backdrop-filter` (`site-header.css`) makes the header the frame of the fixed, full-screen menu panel inside it, so the panel is clipped to the header; the same on staging. Fix: the blur moved to a layer behind the header, with a browser test that opens the phone menu and finds all five links on screen and clickable (shown failing with the blur back on the header); then the theme zip uploaded on live again.
   - [ ] 9u. **The booking form's message before the spam check is done (the user, 2026-11-17):** a request sent before Cloudflare's check gives its go-ahead is refused, rightly, but the visitor was told it failed (which message, not remembered: most likely Contact Form 7's own "spam" message, never customized), and Send pressed again then worked. The user wants the visitor told to click the box first. Proposed wording for Contact Form 7's spam message (key `spam`): "Please tick the box above the Send button to show you're not a robot, then press Send again. If no box appears, wait a moment and press Send again." Set in `config/booking-form-messages.json` with a dev test (the no-token case already shows the spam result), typed into staging's and live's Messages tab; first confirmed on the dev site that this is the message shown.
   - [x] 9v. (Live 2026-11-17: merged as c714c41, the theme uploaded and Home and Music saved by the user, their four pictures fetched; checked from outside at phone size, no request to YouTube before play, a tap plays from youtube-nocookie.com. PageSpeed, Mobile, after: Home LCP 1.2 s (was 8.3), FCP 1.0, TBT 0 ms (was 230), CLS 0; Music LCP 1.7 s (was 14.2), FCP 0.9, TBT 0 ms (was 510), CLS 0. Every page now good on 8.1. The privacy policy's Videos paragraph and date updated by the user. Fixed after: a black space above each video on live, its video block twice the picture's height: WordPress's video block stylesheet, which the dev site's plain-HTML stand-ins never loaded, kept its spacer on over the theme's rule. The theme's rules now name WordPress's own selector chain; the dev stand-ins are real video blocks, their players from a local stand-in for YouTube's oEmbed service; the shape test checks the block's height before and after playing, shown failing on both faults.) (Built 2026-11-17 as click-to-load videos, design approved by the user: option A, the picture fetched once from YouTube's image server `i.ytimg.com` when a page is saved, a new outgoing request from the server the user approved. `includes/video-facade.php`, `assets/js/video-facade.js`, `video-facade.css` (tokens `video.*`); `video-pause.js` takes in players created later and pauses the others when one starts; the focus moves into a player only when played with the keyboard, since a scripted focus made Chromium miss a later click into another player. The dev site answers the image server (`hbmusic-dev-services.php`, a test picture, "not found" for noPicture01), its WP-CLI now mounting the dev services too after a save reached the real server. Tests: `video-facade.spec.ts` (nothing from YouTube before play, pictures from the site, 16:9 boxes, click and Enter, no JavaScript), `video-pause.spec.ts` adapted, `dev-video-pictures.sh`; `media.spec.ts`'s lazy-loading test replaced. Seven planted faults caught. Left: merge, the theme zip on live, Home and Music saved once on live to fetch their pictures, the privacy policy's Videos paragraph (the handbook model's `videos` block), PageSpeed after.) **Speed (handbook 12, 8.1), failed at launch, 2026-11-17:** PageSpeed Insights, Mobile, Home: LCP 8.3 s (good under 2.5), FCP 5.7 s, TBT 230 ms (under 200), CLS 0, Speed Index 6.1 s; no field data yet (too few visitors). Its list: unused JavaScript 529 KiB and third parties (most likely YouTube's player for Home's featured video, loaded early despite lazy loading), unused CSS 112 KiB, 4 long tasks, font display 200 ms, image delivery 30 KiB (the 56-pixel logo is a 33 KB file and takes `fetchpriority=high` from WordPress, the hero picture none), cache lifetimes 14 KiB. Songs, without a video, the same day: LCP 1.5 s, FCP 0.9 s, TBT 0 ms, CLS 0, all good, which confirms YouTube's player as the cause on Home (and Music). Music, three players, the same day: FCP and LCP 14.2 s, TBT 510 ms, CLS 0; Accessibility 100, SEO 100, Best Practices 77 (most likely YouTube's cookies and console message). Book, the form with Cloudflare's spam check, the same day: LCP 2.2 s, TBT 0 ms, CLS 0, Performance 93, Accessibility, Best Practices and SEO 100: good, so 8.1 fails only on the pages with videos. Measured from outside by Claude: the server answers in 0.3-0.5 s, the page is 88 KB. The fix, on the dev site with before and after numbers: the click-to-load video player (H88, checklist 8.5, item 3-9, brought forward), the logo made small and the priority given to the hero picture, and the font's display.
   - [ ] 9s. The handover, rehearsed (1d, below): the note in `data/records/handover-note.md`
     finished with live's facts, and the user's written sign-off, as the customer, that the new
     site is approved, joined with 9m's acknowledgment of the search results.
   - Later: DMARC to `p=quarantine` a few weeks after go-live (11.2); Contact Form 7 6.2.5
     after 2026-11-17, staging first.

   **The handover, rehearsed (1d, the user, 2026-11-17).** The handbook's chapter 9 does not
   apply (D32: Content by customer, DTS keeps running the site); it is gone through to see what
   it produces:

   | Chapter 9 step | Here |
   |---|---|
   | 1. Agreed beforehand | written at the note's top: go-live date, DTS keeps running it, stays at Hostinger |
   | 2. The handover note | written: drafted at 1d-2, finished at 9s |
   | 3. The session | in part: the user's Editor login (1d-3; chapter 6's customer login, not chapter 9's Administrator); the webmaster address, password resets and Search Console skipped, the accounts being the user's already |
   | 4. DTS removes itself | skipped: it would end the site's care |
   | 5. The repository transferred | skipped |
   | 6. The handover record | in part: the content list (9c, 9j); the written confirmation becomes the sign-off of 9s |
   | 7. After | not applicable |

   Status: `[ ]`
10. **Move to a new host before 2028-07-16** (when the Hostinger plan ends; auto-renewal off):
    choose the host (SSH access and a supported PHP version required), set it up, change the
    pipeline's address, key and folder secrets, deploy, move the database and media, point the
    domain; then close the Hostinger account (pointing the domain elsewhere leaves the old site,
    the staging install and both databases running there, unmaintained) and check that the old
    copy is really gone, also through Hostinger's own temporary address if it has one. Before
    moving the site's files: remove Wordfence's Extended Protection (Wordfence → Firewall →
    Manage WAF), which names the old location's exact path, and optimize the firewall again at
    the new host (8i).
    Status: `[ ]`

## Earlier positions (archived)

*The plan's Current position as it stood on 2026-11-14, before it was trimmed to a short
summary; the D29 part moved to step 5g, the rest kept here word for word so nothing was lost.
Not read on resume.*

- **Where the work stands:** steps 0-2 done; 3a (the local copy in Docker Compose, 7555e34),
  3b (local mail into Mailpit through FluentSMTP, f389f76), 3d (code checks, `bin/check`,
  14e8788), 3e (tests, `bin/test`, 69ace60) and 3f (checks in GitHub, public repository,
  branch protection, and the Dependabot follow-up) done; 3g-1 (the staging site) and 3g-2 (the
  restricted deploy key) done on 2026-11-03, with the review of `docs/SITE_CHECKLIST.md`, and
  3g-3 (the deploy to staging after every merge to `main`) on 2026-11-04;
  step 4 (the child theme, the dev site, its tests, and those tests as a required check on
  GitHub) done on 2026-11-04; 3h dropped by the user. The old site is still live, secured.
- **Findings:** the live site's email is unreliable (step 8 brings a mail service); the login
  log shows no break-in; the live site's PHP and plugins are current since step 0f
  (2026-11-02), and the old staging copy is removed (0g).
- **Hostinger plan:** expires 2028-07-16, auto-renewal off (the user, from Billing →
  Subscriptions, 2026-11-02). SSH is on since 3g-2; its only key is restricted to staging's
  theme and plugin folders, and password logins cannot be switched off (3g-2).
- **Hosting (D15):** the new site goes live at Hostinger; the move to another host is step 10.
- **Done 2026-11-07:** 5a (the song list plugin, deployed, the 108 songs imported on staging),
  5a-2 (the old-site copy removed, D20) and 2b (the pages, D22, and the look, D23).
- **Done 2026-11-09:** step 6, the plugin set (D25): Yoast SEO on the dev site with its tests
  (#19), and on staging by hand; `docs/ENVIRONMENTS.md` lists the intended differences between
  the dev site, staging and live. In step 8: 8a, the Site Hardening plugin (D26: the security
  headers, XML-RPC refused, Application Passwords off, no version comments), on staging and
  checked (#20); 8c, a last debug-log check in `bin/test`; 8d, the browser tests log in once,
  without the login screen (#21; it explains the login timeout of 2026-11-07); 8e, the
  logged-in view: the toolbar's icon font allowed, avatars off, a logged-in policy test (#22);
  8b, `Update URI: false` on every plugin, enforced by `bin/check` (#23). After the resume: 8f,
  backups by hand (D27), UpdraftPlus and its old backups removed from live; 8g, Yoast's AI
  generator off, and the build stops on a Yoast setting name it does not know (#24); 8h, local
  visibility planned, Search Console set up with a baseline; 8i, Wordfence on live (two-factor
  required for administrators, XML-RPC logins off, the firewall found in Extended Protection).
- **Mail (D24), evening of 2026-11-09:** Brevo authenticated the domain; staging now sends through
  Brevo with SPF, DKIM and DMARC passing, and a failed booking request raises a Pushover alert
  (proven with a planted failure). 2026-11-10: the visitor's name out of the subject, a new
  "sending failed" message (both on the dev site with tests, typed in by hand on staging after
  the merge), Brevo's IP blocking on; on staging, the same text, a real request in the inbox
  without the visitor's name in the subject, and a Gmail filter; the monthly site check
  (`docs/ROUTINES.md`) and the privacy policy naming Brevo. The mail setup is done.
- **Updates (8j, settled 2026-11-11):** Hostinger installs security updates only (hPanel, both
  sites); the monthly check installs the rest by hand, staging first. The timing test is dropped.
- **Staging's site-wide password (2026-11-10):** it stopped accepting logins because hPanel
  writes password entries the server cannot verify; fixed by hand, and users are added only by
  hand until Hostinger fixes it (3g-1).
- **Server hardening (8k, 2026-11-10):** on staging, the version files refused and no PHP in
  `uploads/` (server rules by hand, for live at step 9); the PHP version header removed by the
  Site Hardening plugin. 2026-11-11: permissions checked on both sites, `wp-config.php` 600 on
  both. HSTS at step 9.
- **Done 2026-11-11:** 8k's permissions (`wp-config.php` 600 on both sites), D28 (no admin
  policy of the site's own), 8l (cache: nothing to do), 8h's structured data (checked on
  staging), 8j settled (security updates by Hostinger, the rest in the monthly check; Wordfence
  9.1.1 on both sites), and the weekly versions check built and proven end to end
  (`bin/versions-check`, `versions.yml`; #35 raised Contact Form 7 to 6.2.5 on the dev site,
  merged by the user on 2026-11-11, earlier than the week agreed).
- **Step 8 done (2026-11-11):** 8m closed with uptime monitoring by HetrixTools on live
  (14.1, 14.2: the alert proven through Pushover; certificate and domain expiry warned 15 days
  ahead). Earlier in 8m: 2.2-2.5, 3.8, 4.8, 5.4, 11.2, 11.3, 11.4, 14.3 (live's alerts land in
  spam until step 9, a Gmail filter meanwhile; staging's arrive through Brevo).
- **Next:** step 9, going live (the user, 2026-11-12: "I'm ready to go live"). 5f is done: the
  videos are on staging (Home's featured video; Music's carousel replaced by the user with the
  "Video carousel" pattern, its links changed by the user there), and D30 decides that live's
  content comes from staging's export. Live's WordPress is updated in place (D31, the user,
  2026-11-12); step 9 now follows its order, 9a to 9q; 9a is done (2026-11-12). **Step 9 is paused
  at 9b** (2026-11-13) while the DTS Operations Handbook is drafted (the project's `CLAUDE.md`,
  Handbook); this site is classified Fully managed, Brochure, hosted by the customer. On
  2026-11-13 the handbook's topics 1 to 9 were decided (H1-H44: topic 8 moving a site between
  hosts, which step 10 will follow; topic 9 handover), and the whole handbook was reviewed for
  duplication and conflicts. On 2026-11-14 topic 10 (customer-facing, H45-H65: the service
  agreement, visitors' personal data, the content guide, search titles, the monthly report, with
  model documents in the handbook's `customer/`) and topic 11 (care plans, H66-H74) were
  decided, and topic 12 (the site standard, from this site's checklist) was begun: round 1 of 4
  (H75-H78); rounds 2 to 4 come next, then version 1. Topic 2 replaces 9b's design: no deploy jobs or server keys on GitHub, `bin/deploy`
  run from the user's computer with its guards (H8, H9). **When step 9 resumes, first (the
  user, 2026-11-14):** (1) the Help box, the Site Help plugin showing the content guide and this
  site's page on the dashboard (handbook H89), designed with the user and built for this site to
  see it working before it goes into the starter (the guide's text may be public); (2) a review
  of the site's Privacy Policy page as staging shows it, the text live will get (D30): the user
  removed WordPress's "Suggested text:" labels from it on 2026-11-14, but its wording is not yet
  settled; it is compared with the handbook's model policy (`customer/privacy-policy.md`, with
  the `videos-scroll` block until the click-to-load player, H88) and settled with the user; (3)
  American English spelling across the project (the user, 2026-11-14; the handbook was converted
  for its version 1): about 130 British forms in 28 versioned files, mostly "colour", "grey" and
  "centre", in the plan and notes but also in code (CSS and PHP comments, browser test names,
  possibly names of `theme.json` values, checked first), so on a trial branch with `bin/check`,
  `bin/test` and the review gate; a renamed design value is a breaking change for page content
  and is shown to the user before it is made. Then this site is compared with the handbook and each difference becomes a plan item or a recorded exception
  (for example: the deploy path, Simple History, the theme's palette limits, the backups of
  D27 against H17, whose monthly full copy may make the routines' content export unneeded;
  `docs/SITE_CHECKLIST.md` becoming this site's status sheet against the handbook's chapter 12,
  with D16 replaced by H16; from topic 12's rounds 2 and 3, the Site Hardening plugin taking
  unfiltered HTML from Editors and sending HSTS, Wordfence's password and username settings, the
  plugin-set comparison in the monthly check, the `theme.json` presets only (H87), the
  click-to-load player after go-live (H88), and the Simple History check of the SEO plugin's
  fields (H94)). Contact Form 7 6.2.5 goes onto staging and live no earlier than 2026-11-17; live first
  gets the version staging runs. The page generator (`data/content/`) still has the old Music
  links; only the dev previews use it now (D30), so it is updated when the user sends the new
  links. 3i whenever the user chooses. The live site's text still names the old service area
  (D22) until go-live.
- **Order of the coming steps (D19, replacing D11's; 6 done first on 2026-11-09 while Brevo's
  support answered; 8 and 5e done by 2026-11-11; 5f done 2026-11-12):** 9 → 10.
- **Future, not needed for go-live (D19):** the clip request plugin (5b, 5c) and the setlist
  preferences plugin (5d); a search on the Songs page (the user, 2026-11-11: after go-live). **The template (D21)** starts when a second site has a date.
- **Open decisions waiting on the user:**
  - the new host (step 10, before 2028-07-16).
- **Site checklist (D16):** `docs/SITE_CHECKLIST.md` (named `BEST_PRACTICES.md` until
  2026-11-03) is the draft of WordPress additions for a shared global file; until anything moves
  there, it is this project's checklist. Reviewed with the user on 2026-11-03 and committed: 89 items, each with
  its check, its kind (general, WordPress or shop) and its status (done, in force, partly,
  planned with its step, or not applicable); a section for shops (WooCommerce, for the template)
  and a list of practices deliberately not used.
- **Stale documents:** none. The checklist's statuses and the inventory's list were brought up
  to date on 2026-11-11 (D19's changes, the old local copy's removal).
