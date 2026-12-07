# VedaConnector

ILIAS cron job plugin to import users from VEDA (https://www.veda.net)

**Minimum ILIAS Version:**
11.0

**Maximum ILIAS Version:**
11.99

**Supported Languages:**
English
German

### Quick Installation Guide
Navigate to ILIAS root directory:
```shell
cd <ILIAS_ROOT>
```
Create folder structure:
```shell
mkdir -p public/Customizing/global/plugins/Services/Cron/CronHook
```
Navigate to plugin directory:
```shell
cd public/Customizing/global/plugins/Services/Cron/CronHook
```
Clone plugin from github:
```shell
git clone -b 10 https://github.com/leifos-gmbh/VedaConnector.git
```
Run composer in the plugin directory:
```shell
php composer.phar install
```

Install and Activate it in the ILIAS Administration - Plugins.
