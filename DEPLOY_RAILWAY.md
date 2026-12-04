# Deploy EventHub on Railway

The project has a `Dockerfile`, so Railway builds and runs it by itself. On the first
start it creates all tables and the demo data in Railway's MySQL.

## 1. Put the code on GitHub
Push the whole `eventhub` folder (with `Dockerfile`, `railway.toml` and `docker/`) to a
GitHub repository. `config/config.local.php` is not needed and is ignored.

## 2. Create the project
1. Sign in at railway.com with GitHub.
2. **New Project → Deploy from GitHub repo →** choose your repository.
   Railway finds the `Dockerfile` and starts building.

## 3. Add MySQL
1. In the project, click **+ Create → Database → MySQL**.
2. Open the **EventHub service → Variables → Raw Editor** and paste:

```
MYSQLHOST=${{MySQL.MYSQLHOST}}
MYSQLPORT=${{MySQL.MYSQLPORT}}
MYSQLDATABASE=${{MySQL.MYSQLDATABASE}}
MYSQLUSER=${{MySQL.MYSQLUSER}}
MYSQLPASSWORD=${{MySQL.MYSQLPASSWORD}}
SHOW_ERRORS=false
```
   (`MySQL` is the name of the database service. If yours has another name, use that.)
3. Click **Deploy** to apply the variables.

## 4. Get a public link
**EventHub service → Settings → Networking → Generate Domain**, port **8080**.
The app reads Railway's domain by itself, so no `BASE_URL` is needed.

## 5. Check it
- **Deploy Logs** should show `init_db: imported 37 statements.` on the first start
  (later starts show `tables already exist`).
- Open the domain and log in with a demo account, password `password123`.

## Fresh demo dates before the viva
The demo events are dated relative to the import day. To re-import:
add the variable `RESET_DB=1`, let it redeploy, then **delete** `RESET_DB`
(otherwise every restart wipes the data).

## If something is wrong
| What you see | Fix |
|---|---|
| "Cannot reach the database" | The five `MYSQL...` variables are missing or the database service has another name |
| Links or styles point to the wrong address | Add `BASE_URL=https://your-domain.up.railway.app` (no slash at the end) |
| "Application failed to respond" | The domain port must be 8080 |

Settings that can be set as variables: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`,
`BASE_URL`, `SHOW_ERRORS`, `DEMO_LOGINS`. XAMPP and InfinityFree keep working as before.
