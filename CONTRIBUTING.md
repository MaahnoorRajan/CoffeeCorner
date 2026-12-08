# Contributing to Coffee Corner

Send changes to `MaahnoorRajan/CoffeeCorner` through pull requests against `main`. Use your own GitHub account to push and open the PR. In your clone, set `git config --local user.name "Your Name"` and set `user.email` to a verified email or the exact noreply address from your GitHub email settings.

## Set up your clone

Fork owners clone their own CoffeeCorner fork as `origin` and add the central repository once:

```sh
git remote add upstream https://github.com/MaahnoorRajan/CoffeeCorner.git
git fetch --all
```

Maahnoor can clone the central repository as `origin` and use `origin/main` wherever the examples use `upstream/main`. Open the clone in your IDE and follow the installation and test instructions in the README.

## Make a change

```sh
git fetch --all
git switch --no-track -c feature/short-description upstream/main
# Edit and test your change.
git add -p
git status
git commit -m "Describe the change in the imperative"
git push -u origin HEAD
gh pr create --repo MaahnoorRajan/CoffeeCorner --base main
```

Stage new files by name. When prompted for a head branch, select the branch you just pushed. Use `feature/`, `fix/` or `docs/` followed by the task. The initial branches are `feature/ahmad` on Ahmad's fork and `feature/maahnoor` and `feature/zulfiqar` on the central repository. A collaborator working on an existing central branch can run `git switch --track upstream/feature/zulfiqar` and `git push upstream HEAD` (substitute their own branch and central remote).

Ask another member to review. Wait for **Backend smoke tests / smoke** and an approval. Use **Create a merge commit** to preserve the individual commits. Each author needs a GitHub-associated email and qualifying commits on the central default branch for profile commit credit.

To bring reviewed work into an existing feature branch, commit or stash local edits, fetch upstream and run `git merge upstream/main` on the feature branch. Resolve conflicts with the other author, stage the resolved files, finish the merge and rerun tests. Use `git merge --abort` to abandon an in-progress conflict resolution. To update local main, switch to it, fetch upstream and run `git merge --ff-only upstream/main`.

## Fork synchronization

After this workflow lands upstream, each direct fork owner should fast-forward their fork's main once to inherit the workflow, enable Actions, and enable **Sync fork main** under Actions. Use **Run workflow** on main for an immediate check. The schedule requests a run every 15 minutes at minutes 7, 22, 37 and 52 UTC. GitHub may delay runs or disable schedules on inactive public repositories.

Each run compares the fork's main with the central main and pushes the exact upstream commit only when the fork can fast-forward. The repository token writes only to that fork. If the histories diverge, preserve the fork tip on a feature branch and open a PR for its unique changes. After those commits reach central main through a merge commit, rerun sync. If GitHub rejects an update involving workflow files or repository rules, the fork owner can fetch upstream, review the change and push the upstream main commit to fork main with a normal fast-forward push using their own authorized account.

## Credentials and test data

Keep database credentials in the ignored `config/database.local.php`. Keep local environment files, real customer data and access tokens out of commits, pull requests and logs. Run write-heavy acceptance tests against a disposable database. Review workflow changes before merging because inherited workflows run in team forks.
