# GitHub settings

The settings every DTS site's repository has on GitHub, how Claude sets them, how Claude checks
them, and where a person can see them on GitHub's website.

"Use this template" copies only a repository's files, none of its settings, so every new site
sets them once (`docs/STARTING_A_SITE.md`, step 5). They can also be checked again at any time
with part 2 below.

## The settings

**General**
- Squash merging only. Merge commits and rebase merging are off.
- "Allow auto-merge" on. The weekly plugin updates merge themselves through it
  (`docs/ROUTINES.md`, "When GitHub proposes a new plugin version").
- "Automatically delete head branches" on.
- Wiki and Projects off.

**Security**
- Secret scanning on, with push protection.
- Dependabot alerts and Dependabot security updates on.

**Actions**
- Workflow permissions: read-only.
- "Allow GitHub Actions to create and approve pull requests" off.

**Branches:** `main` is protected.
- The checks `check / check` and `check / dev-site` must pass before a merge.
- A branch must be up to date with `main` before it merges.
- The rules apply to administrators too.
- The history stays linear.
- Force pushes and deleting `main` are blocked.

## Part 1: Claude sets them

Claude shows these commands to the developer and runs them after the developer's yes: they
change the repository on GitHub. `<name>` is the repository's name.

The branch protection is set only after the repository's first pull request has run its checks,
so that both checks exist on GitHub when they are made required.

```sh
REPO=direct-technical-solutions/<name>

# General
gh repo edit "$REPO" --enable-squash-merge --enable-merge-commit=false \
  --enable-rebase-merge=false --enable-auto-merge --delete-branch-on-merge \
  --enable-wiki=false --enable-projects=false

# Security (push protection needs secret scanning on first)
gh repo edit "$REPO" --enable-secret-scanning
gh repo edit "$REPO" --enable-secret-scanning-push-protection
gh api -X PUT "repos/$REPO/vulnerability-alerts"
gh api -X PUT "repos/$REPO/automated-security-fixes"

# Actions
gh api -X PUT "repos/$REPO/actions/permissions/workflow" \
  -f default_workflow_permissions=read -F can_approve_pull_request_reviews=false

# Branches
gh api -X PUT "repos/$REPO/branches/main/protection" --input - <<'EOF'
{
  "required_status_checks": { "strict": true, "contexts": ["check / check", "check / dev-site"] },
  "enforce_admins": true,
  "required_pull_request_reviews": null,
  "restrictions": null,
  "required_linear_history": true,
  "allow_force_pushes": false,
  "allow_deletions": false
}
EOF
```

## Part 2: Claude checks them

Claude reads every setting back from GitHub and shows the developer a table: each setting, the
value it should have, the value GitHub has, and "passed" or "failed". A failed setting is set
again and read again. The settings are done only when every row passes.

```sh
gh api "repos/$REPO" --jq '{allow_squash_merge, allow_merge_commit, allow_rebase_merge,
  allow_auto_merge, delete_branch_on_merge, has_wiki, has_projects,
  secret_scanning: .security_and_analysis.secret_scanning.status,
  push_protection: .security_and_analysis.secret_scanning_push_protection.status}'
gh api "repos/$REPO/vulnerability-alerts" --silent && echo "Dependabot alerts: on" \
  || echo "Dependabot alerts: off"
gh api "repos/$REPO/automated-security-fixes" --jq '{security_updates: .enabled}'
gh api "repos/$REPO/actions/permissions/workflow"
gh api "repos/$REPO/branches/main/protection" --jq '{
  required_checks: .required_status_checks.contexts,
  up_to_date: .required_status_checks.strict,
  administrators_too: .enforce_admins.enabled,
  linear_history: .required_linear_history.enabled,
  force_pushes: .allow_force_pushes.enabled,
  deletions: .allow_deletions.enabled}'
```

## Part 3: the push test

The read-back shows what GitHub has stored; this test shows the protection really works. Claude
makes an empty commit on a test branch and tries to push it straight into `main`. GitHub must
refuse it.

```sh
git switch -c test/protection origin/main
git commit --allow-empty -m "test: main refuses a direct push"
git push origin test/protection:main     # must be refused
git switch main && git branch -D test/protection
```

If GitHub accepts the push, the protection is wrong: Claude stops and tells the developer. The
empty commit on `main` changes no file; it stays in the history as the record of the failed test,
and the protection is set again (part 1) and tested again.

## Looking on the website

Not needed as a rule, since part 2 reads the same settings GitHub enforces. For a person who wants
to see them: all pages are under the repository's **Settings**.

- [ ] **General**, section Pull Requests: only "Allow squash merging" is ticked; "Allow
      auto-merge" and "Automatically delete head branches" are ticked.
- [ ] **General**, section Features: Wikis and Projects are not ticked.
- [ ] **Advanced Security** (called "Code security" on older screens): secret scanning and push
      protection are on; Dependabot alerts and Dependabot security updates are on.
- [ ] **Actions, then General**, section Workflow permissions: "Read repository contents and
      packages permissions" is chosen, and "Allow GitHub Actions to create and approve pull
      requests" is not ticked.
- [ ] **Branches**, section Branch protection rules: a rule for `main`. Opened, it requires a pull
      request's status checks `check / check` and `check / dev-site`, branches up to date before
      merging, a linear history, and "Do not allow bypassing the above settings" (the rules for
      administrators too); force pushes and deletions are not allowed.
