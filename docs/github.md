# Push to GitHub and open pull requests

The repository on this computer is real. It has the branch `main` and merged feature branches. To put that history on GitHub, run these commands from the project folder in PowerShell.

1. Create an empty repository on GitHub. Do not add a README there. Copy the HTTPS address it shows.

2. Replace the temporary author identity before you push. The local repository currently uses a placeholder identity because no name was provided. Choose one command set:

```
git config user.name "YOUR REAL NAME"
git config user.email "your.real.email@example.com"
git commit --amend --reset-author --no-edit
```

The amend changes only the last commit. To rewrite every commit with your real identity, ask for the exact filter-branch command or start the repository again after setting the identity first.

3. Add GitHub as the remote and push all branches and tags:

```
git remote add origin https://github.com/YOUR-ACCOUNT/YOUR-REPO.git
git push -u origin main
git push origin feature/design
git push origin feature/auth
git push origin feature/crud
git push origin feature/tests
git push origin feature/docs
git push origin feature/evaluation
git push origin feature/qa
```

4. Open a pull request on GitHub for the branch you want to show. In the GitHub web page of your repository, click `Pull requests`, then `New pull request`. Set `base: main` and `compare: feature/crud`, then click `Create pull request`. Add a short description such as `Add appointment CRUD with prepared statements`. Repeat for the other feature branches.

5. Because these branches were already merged locally with merge commits, the GitHub pull requests can be closed without a second merge. If you want the GitHub history to show the merges, create the pull requests before merging locally instead.

Useful checks:

```
git log --oneline --graph --all --decorate
git status
git remote -v
```
