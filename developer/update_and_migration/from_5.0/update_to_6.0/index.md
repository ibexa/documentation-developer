# Update from v5.0 to Cohesivo v6.0

Update your installation to v6.0 from the latest v5.0 version.

## Update from v5.0.x to v5.0.latest

Before you update to v6.0, you need to [update to the latest maintenance release of v5.0 (v5.0.11)](../update_from_5.0/index.md).

Also ensure that your custom code, custom config, database, and binary content have been backed up before starting to update.

### Doctrine migrations

Ensure your Database schema is maintained by [Doctrine migrations that was introduced in v5.0.11](../update_from_5.0/index.md#database-update_5).

```bash
php bin/console ibexa:doctrine:migrations:up-to-date
php bin/console ibexa:doctrine:migrations:migrate --no-interaction
```

## Update from v5.0.latest to v6.0.0

### Rebranding and repackaging

Cohesivo 6.0 isn't distributed in various editions like Ibexa DXP used to be.

- Ibexa DXP 5.0 Experience evolved into Cohesivo 6.0.
- Ibexa DXP 5.0 Headless is included in Cohesivo 6.0 too.
- Ibexa DXP 5.0 Commerce is covered by Cohesivo 6.0 with the Commerce SDK package.

![Mapping Ibexa DXP 5.0 editions to Cohesivo 6.0 and Commerce SDK](https://doc.ibexa.co/en/5.0/update_and_migration/img/editions-mapping.png)

### Match Cohesivo 6.0 requirements

Your infrastructure must match the [Cohesivo 6.0 requirements](https://doc.ibexa.co/en/6.0/getting_started/requirements/).

Most important is that PHP 8.5 is the minimum required version for Cohesivo 6.0.

### Update composer.json

- Increase the minimal PHP version constraint to `>=8.5`.
- Increase Symfony packages and `extra.symfony.require` constraints to `8.1.*`.
- Change the Ibexa DXP v5 edition package to a Cohesivo v6 package:
  - Replace `ibexa/headless` or `ibexa/experience` with `ibexa/cohesivo`
  - Replace `ibexa/commerce` with `ibexa/cohesivo-commerce-sdk`
- Remove now included LTS Update package and change other Ibexa add-on packages to v6.

| Before (5.0)                  | After (6.0)                               |
| ----------------------------- | ----------------------------------------- |
| `"php": ">=8.3"`              | `"php": ">=8.5"`                          |
| `"symfony\/([^"]+)": "7.4.*"` | `"symfony\/\1": "8.1.*"`                  |
| `"require": "7.4.*"`          | `"require": "8.1.*"`                      |
| \`"ibexa/(headless            | experience)": "[^"]+"\`                   |
| `"ibexa\/commerce": "[^"]+"`  | `"ibexa\/cohesivo-commerce-sdk": "6.0.0"` |

Update packages:

```bash
composer update
```

To update your configs, make sure their versioned, start with resetting the recipes before merging back your custom settings:

```bash
composer sync-recipes --reset --force --yes --no-interaction
```

### Check config/bundles.php

The recipes can update the `config/bundles.php` file, but bundle declaration could be incomplete, needing sorting or cleaning.

- Ensure `TwigBundle` is before `GregwarCaptchaBundle` in the list. If not, move that last one down.
- Ensure `IbexaCoreBundle` is before `IbexaContentFormsBundle` in the list. If not, move that last one down.
- Ensure `IbexaAppSwitcherBundle` is removed from the list.

### Remove Personalization

The `ibexa/personalization` package is discontinued and isn't available for Ibexa DXP 6.0. It is replaced by the [Raptor connector](https://doc.ibexa.co/en/6.0/personalization/raptor_integration/raptor_connector_guide/) (`ibexa/connector-raptor`). For more details on setting it up, see [Install and configure Raptor](https://doc.ibexa.co/en/6.0/personalization/raptor_integration/connector_installation_configuration/).

Raptor blocks use different identifiers (`raptor_*`) and a different configuration (feeds, product and content embeds) than Personalization blocks, which are based on scenarios. Existing Personalization blocks aren't migrated automatically: you need to recreate your recommendations with Raptor blocks manually.

To make `php bin/console` work again, remove everything that relies on the Personalization package from your project:

- custom code and templates
- the `IbexaPersonalizationBundle` entry in `config/bundles.php`
- configuration, including the `ibexa.system.<scope>.personalization` settings
- the `PERSONALIZATION_CUSTOMER_ID`, `PERSONALIZATION_LICENSE_KEY`, and `PERSONALIZATION_HOST_URI` environment variables
- routes, for example `config/routes/ibexa_personalization.yaml`
- tracking scripts

#### Content and roles left in the database

A database from v5.0 can still contain data related to Personalization. In v6.0, it's handled as follows:

- The `dashboard` field of the `dashboard_landing_page` content type can still list the `top_clicked_items` dashboard block in its available blocks. When a migration adds blocks to the available blocks of the dashboard, as [provisioning](#provision) does, the block identifiers that no longer have a definition are removed from the list, so provisioning doesn't fail because of them.
- Dashboards and pages can still contain Personalization blocks: `top_clicked_items` on dashboards, and `personalized`, `dynamic_targeting`, `last_viewed`, `last_purchased`, `bestsellers`, and `recently_added` on landing pages. Blocks that have no definition are skipped when the content is loaded, and a warning is logged once per block type, so the pages are rendered without them. When such content is published again, the new version doesn't contain these blocks, while the previous versions keep them.
- Roles can still contain `personalization/*` policies, possibly with the `PersonalizationAccess` limitation. This limitation never grants access in v6.0, and the roles load normally. You can remove these policies in the back office.

### Minimal custom code update

See [Cohesivo v6.0 renames, deprecations and removals](https://doc.ibexa.co/en/6.0/release_notes/cohesivo_v6.0_deprecations/) for the full list of changes.

Main goal is to allow `php bin/console` to be usable. You can then continue to upgrade to have a working Cohesivo 6.0 core and back office before continuing the update of your custom code.

[Ibexa Rector](https://doc.ibexa.co/en/6.0/resources/rector/) can help with some of the code changes. Update or create a `rector.php` file in your project root with `IBEXA_60`, and PHP 8.5 rule sets.

### Doctrine migrations

Update your database schema thanks to Ibexa Doctrine Migrations:

```bash
php bin/console ibexa:doctrine:migrations:migrate --no-interaction
```

#### Language storage

In Ibexa DXP v6.0, the repository no longer stores the languages of content items, versions, and URL aliases in a bitmask, which removes the limit of 62 languages. The migrations move existing data to dedicated tables, add foreign keys from every column that holds a language ID to the `ibexa_content_language` table, and renumber the language IDs.

Run these migrations while the site doesn't serve any traffic, for example, during a maintenance window. Until they finish, v6.0 code can't read the languages of existing content.

If your system has more than one language, the language IDs change: the languages get the IDs that a fresh installation would give them, 2, 3, 4, and so on, in the order of their old IDs.

- Before you run the migrations, add a foreign key with `ON UPDATE CASCADE` to `ibexa_content_language.id` from every column in your own tables that holds a language ID. `RenumberLanguageIdsMigration` stops, listing the columns, when it finds a column named `language_id` or ending with `_language_id` without such a key. It doesn't detect columns with other names, and these would keep the old IDs, which then belong to other languages.
- If any code or integration outside the database stores language IDs, for example a REST client, make it look the IDs up again, or use language codes instead.
- The persistence cache keeps the old IDs until you clear it as described in [Finalize](#finalize).

If a column refers to a language that no longer exists, the migration that adds the foreign key to that column stops, and names the column and the missing language IDs. Delete these rows, or point them to an existing language, and run the migrations again.

### Empty the background task queue

The message format used for [background task deduplication](https://doc.ibexa.co/en/6.0/release_notes/cohesivo_v6.0_deprecations/#ibexamessenger) changed between v5.0 and v6.0. Before you update, process or manually remove pending messages stored in the `ibexa_messenger_messages` table, so no message in the old format remains.

### Provision

The provision command detects the current version and installs missing base content.

Especially if you went from Ibexa DXP 5.0 Headless edition to Cohesivo 6.0, you need to run the provisioning command to ensure all required default content is present.

```bash
rm src/Migrations/Ibexa/migrations/* # Command can fail on some already existing migration files while it properly skips already executed migrations.
php bin/console ibexa:install:provision
```

### Clean up Personalization blocks

This step is optional. The `ibexa:page:remove-undefined-blocks` command removes the blocks that have no definition, such as the [Personalization blocks that were left in the content](#content-and-roles-left-in-the-database). It handles all block types without a definition, not only the Personalization ones. If you plan to reimplement some of the Personalization blocks under the same identifiers, register their definitions before you run the command, or don't run it. A block that has a definition is never removed.

```bash
php bin/console ibexa:page:remove-undefined-blocks
```

By default, the command is a dry run and changes nothing. It lists:

- the block types without a definition, with the number of blocks and of content items that contain them
- the published content items that would be published again
- the content types whose available blocks list block types without a definition
- the never-published drafts, which aren't changed
- the number of draft and archived versions of these content items, which aren't changed

Content types whose list of available blocks would become empty are flagged as skipped.

With the `--force` option, the command publishes a new version of each affected published content item through the public API. Every block without a definition is removed from the page. The initial language of the published version is preserved. Drafts, archived versions, and never-published drafts aren't changed. Publishing a new version can remove the oldest archived version of a content item that already has the maximum number of archived versions (5 by default, see [`default_version_archive_limit`](https://doc.ibexa.co/en/6.0/administration/configuration/repository_configuration/#limit-of-archived-content-versions) and [`remove_archived_versions_on_publish`](https://doc.ibexa.co/en/6.0/administration/configuration/repository_configuration/#removing-versions-on-publication)).

```bash
php bin/console ibexa:page:remove-undefined-blocks --force
```

The command also removes the undefined identifiers from the available blocks of the landing page field definitions. A content type is skipped when it has a draft: publish or discard the draft, and run the command again. A content type is also skipped when its list would become empty, because an empty list means that no block is allowed: set the allowed blocks first.

Use the `--user` option to set the login of the user that makes the changes (`admin` by default). This user needs permissions to edit and publish the affected content items and to update their content types. An unknown login stops the command with code 1.

The command exits with code 0 for a dry run or a fully successful run. It exits with code 1 when the options are invalid, or when, with `--force`, any item failed or was skipped. The other items are still processed, and the failures are listed.

### Update search engine schema

While the Legacy search engine is updated with the database schema, an external search engine need to be updated with the new schema.

#### Elasticsearch

Replace old index templates with the new ones. If you have customized the previous templates, back up them, then compare with the new ones to add back your customizations. Notice that the `ez_` prefix has been removed from previous templates.

```bash
php bin/console ibexa:elasticsearch:put-index-template --overwrite
```

If you need more options, or if you have several connexions, see [Configure the search engine](https://doc.ibexa.co/en/6.0/search/search_engines/elasticsearch/configure_elasticsearch/) for more details.

#### Solr

See [Install Solr](https://doc.ibexa.co/en/6.0/search/search_engines/solr_search_engine/install_solr/) for schema deployment instructions.

Notable changes in the Solr schema:

- Addition of `FlattenGraphFilterFactory` in the English index analyzer
- Synonym filter moved from `SynonymFilterFactory` to `SynonymGraphFilterFactory`

### Final custom code update

Continue with upgrading your own code.

### Finalize

Initialize or recompute [Data Intelligence Layer](https://doc.ibexa.co/en/6.0/content_management/data_intelligence_layer/data_intelligence_layer/) metrics:

```bash
php bin/console ibexa:dil:recompute-metrics
```

If you use [GraphQL](https://doc.ibexa.co/en/6.0/api/graphql/graphql/), regenerate the schema:

```bash
php bin/console ibexa:graphql:generate-schema
```

[Reindex](https://doc.ibexa.co/en/6.0/search/reindex_search/) the content after the [schema update](#update-search-engine-schema):

```bash
php bin/console ibexa:reindex
```

If you use the [Commerce SDK](https://doc.ibexa.co/en/6.0/ibexa_products/commerce_sdk/), reindex the discounts:

```bash
php bin/console ibexa:discounts:reindex
```

Clear application cache and persistence cache:

```bash
php bin/console cache:clear
php bin/console cache:pool:clear --all
```

You can [purge the HTTP Cache from command line](https://doc.ibexa.co/en/6.0/infrastructure_and_maintenance/cache/http_cache/content_aware_cache/#purging-from-command-line) if you don't want to wait for it to expire:

```bash
php bin/console fos:httpcache:invalidate:tag ez-all
```
