# Push to GitHub

The local repository is real and has the full history. It uses the student identity:

```
Osamah Abdulaziz Al-Anzi <mr1osamah11@gmail.com>
```

The GitHub account is `osamah3uoh` and the repository is:

```
https://github.com/osamah3uoh/seng362_clinic
```

## Push all branches

Run these commands from the project folder in PowerShell:

```
git remote add origin https://github.com/osamah3uoh/seng362_clinic.git
git push -u origin main
git push origin feature/design
git push origin feature/auth
git push origin feature/crud
git push origin feature/tests
git push origin feature/docs
git push origin feature/evaluation
git push origin feature/qa
git push origin feature/docs-final
```

If the remote already exists, use `git remote set-url origin` instead of `git remote add`.

## Pull requests

The feature branches were already merged locally with real merge commits. You can still open pull requests on GitHub for each branch, but GitHub may show them as already merged. This is normal.

To open one:

1. Open `https://github.com/osamah3uoh/seng362_clinic`.
2. Click `Pull requests`, then `New pull request`.
3. Set `base: main` and `compare: feature/crud`.
4. Click `Create pull request` and add a short description.

Useful checks:

```
git log --oneline --graph --all --decorate
git status
git remote -v
```
