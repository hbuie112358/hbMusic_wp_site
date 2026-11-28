# Handbook proposal for 2.4d-3 (temporary)

*In this file "the user" is the person Claude works with, and "Claude" is the assistant.*

A temporary file: the proposal for handbook chapter 7's wording (template plan, 2.4d-3), drafted
2026-11-28 and not yet read by the user. Claude shows it to the user at the next resume. Nothing
is written in the handbook before the user approves each change. Once the user has decided, this
file is deleted; the decision goes into the template plan's 2.4d-3 entry.

Checked before drafting (handbook rule H1): the handbook's working tree clean, its newest commit
`8a6d69c` (H94), `WORKING_DRAFT.md` still listing "The shared repositories and the starter
(H29)" as open.

**Found while drafting, for 2.5 and not part of this proposal:** the handbook's `README.md`
(Scope) says it does not cover "the DTS company website", written when that site was the Hugo
shell (`DECISIONS.md`, line 41). The site 2.5 builds is DTS's website, now on WordPress. Whether
the handbook covers it is the user's decision, best made before 2.5 starts.

## In a nutshell

Chapter 7 still describes the plan from before the work: plugins released as zip files with
checksums, an empty child theme, and "built later". The proposal brings it in line with what
was built: releases pinned with Composer, the shared theme files copied from the starter, which
holds the master copy, the starter as a full site with guides, and the extraction done. Four
changes, each its own handbook commit (H1).

## Change 1: chapter 7, rewritten (`chapters/07-shared-code.md`)

"A site's records" keeps its text, with one record added.

> # 7. Shared code and new sites
>
> *"The user" is the owner of DTS; "Claude" is the assistant.*
>
> Anything shared by several sites has one home, and reaches each site in one of two ways: pinned
> at a version, or copied from a master copy. Either way a fix is made once, in its home (H28,
> H104).
>
> ## DTS's own plugins
>
> - Each plugin has its own public repository in DTS's organization, with its own checks on
>   every pull request. It names no site, so any site can use it.
> - A release is a version tag, which never moves once published.
> - Each site pins the exact release with Composer (`site-packages/composer.json`, the exact
>   commit in its `composer.lock`); the dev site installs it, the site's tests run against it,
>   and `bin/deploy` deploys it with the site's own code (H103).
> - A fix is made once, in the plugin's repository, and released; Dependabot then proposes it to
>   each site, where it waits for review. A security fix goes to every site promptly; any other
>   fix with the site's next change.
> - Each plugin declares `Update URI: false`, so WordPress never looks for it elsewhere.
>
> ## The shared tooling
>
> The scripts, checks, test helpers and GitHub workflows every site uses are together in one
> public repository, `dts-site-tools`, released and pinned per site the same way (in the site's
> `composer.json`). A site's own workflows are a few lines calling the shared ones, pinned to the
> same release. The tools check, test and deploy a site; they never run on the website.
>
> While DTS manages a site, the tools stay central. At a handover, the site's repository is made
> to stand alone first (chapter 9, step 5).
>
> ## The shared theme files (H104)
>
> - The theme code every site shares (the components' styles, the scripts, `functions.php`, the
>   page templates and patterns) is copied into each site's child theme. The starter's theme
>   holds the master copy.
> - A change to them is made in `dts-site-starter` first, through a pull request with its own
>   checks, then copied by hand into each site that wants it, and checked, tested and deployed
>   there. A fix found in a site goes back to the starter the same way.
> - The rest of a child theme is the site layer, each site's own: its look (`theme.json`), header,
>   footer, call to action, logo, facts and pictures.
> - The shared code's names (the prefix `dtstheme`, the text domain `dts-theme`) are the same in
>   every site, so a change is copied without renaming.
>
> ## The parent theme (H30)
>
> - Each site's child theme names one parent; its version is pinned in the tools, so it changes
>   only with a tools release. A site stays on that parent while it is maintained; it moves to
>   another only in a redesign, or when the yearly check (chapter 2) finds the parent
>   unmaintained (no update in a year).
> - New sites start on the parent the starter names. When WordPress releases a new default theme,
>   it is considered for the starter once it has had a few months and fix releases; existing sites
>   are not affected.
>
> ## Starting a new site (H29)
>
> A template repository, `dts-site-starter`, holds everything a new site's repository needs: the
> pin to `dts-site-tools`, the downloaded plugins every site starts with, a full child theme of
> the starter's parent with a neutral look, neutral test pages and contact form, the routines,
> the allow-list `.gitignore`, and a project `CLAUDE.md` with the handbook section to fill in. Its
> guides have the details (`docs/STARTING_A_SITE.md`, `docs/GITHUB_SETTINGS.md`,
> `docs/FIRST_CONTENT.md`). Then, in order:
>
> 1. Classify the site (chapter 1) and fill in its project `CLAUDE.md`.
> 2. Create the webmaster address first, then the customer's accounts on it (chapter 3).
> 3. Create the site's repository from the starter ("Use this template"), in DTS's organization;
>    record the starter's release in `records/starter.md`; set its GitHub settings.
> 4. Build on the dev site: the site layer, the test pages, the site's own tests.
> 5. Create the site at the host and deploy it (chapter 2); build its content there, behind a
>    password until launch (chapter 12, 3.9).
> 6. Add it to the uptime monitor, install the activity log, add it to the monthly routine and
>    the backups, and start its status sheet (chapters 2, 4, 5 and 12).
>
> ## When this was built (H29)
>
> At the start of the second site (November 2026): the tools, DTS's plugins and the starter were
> extracted from the first project, and the first project was switched over to them before any
> other site depended on them.
>
> ## A site's records
>
> *(unchanged, with "the starter release the site was created from (`starter.md`)" added to its
> list)*
>
> ## Left out on purpose
>
> A shared DTS parent theme (reconsidered if the same components keep being rebuilt across
> sites); a shared plugin for the theme code, for now (reconsidered once the design has settled
> and the same change has had to be copied into several sites); one repository holding all sites.

## Change 2: a new decision in `DECISIONS.md`

Plus the closing line "Narrowed by H104." added to H28, by the handbook's own rule (a change of
meaning is a new decision; the older one keeps its text).

> ## H104. Shared code pinned with Composer; the shared theme files copied from the starter (2026-11-28)
>
> DTS's plugins and tools are released as version tags and pinned per site with Composer, which
> records each exact commit; Dependabot proposes new releases. The theme code every site shares
> is not a plugin for now: the starter's child theme holds its master copy, and each change is
> copied by hand into the sites that want it, then checked, tested and deployed there. While the
> design is still settling, a plugin would turn each change into a release, a new pin and a
> deploy. At a handover, the repository is made to stand alone before it is transferred.
> - Turned down: zip releases with checksums and a fetch script (Composer already does this, with
>   lock files); a components plugin now (reconsidered once the design has settled and the same
>   change has had to be copied into several sites); a shared parent theme (H30).

## Change 3: chapter 9, step 5 (`chapters/09-handover.md`; T6's open wording)

One sentence before the transfer:

> **5. The code (H41):** before the transfer, the repository is made to stand alone: the pinned
> tools, DTS's plugins and full workflows copied in, every reference to DTS's repositories
> removed, and the site's checks run to prove it (a command built at the first handover). The
> repository is then transferred to the customer's or their developer's GitHub account; …
> *(the rest unchanged)*

## Change 4: `WORKING_DRAFT.md`

"The shared repositories and the starter (H29)" ticked as done (2026-11-28).

## Not proposed

A new handbook version number: the README's version has stayed at 1 through every decision
since 2026-11-14, so these changes follow that practice.
