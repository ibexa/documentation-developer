---
description: Update your installation to v6.0 from the latest v5.0 version.
month_change: false
---

# Update from v5.0 to Cohesivo v6.0

## Update from v5.0.x to v5.0.latest

Before you update to v6.0, you need to [update to the latest maintenance release of v5.0 (v[[= latest_tag_5_0 =]])](update_from_5.0.md).

Also ensure that your custom code, custom config, database, and binary content have been backed up before starting to update.

### Doctrine migrations

Ensure your Database schema is maintained by [Doctrine migrations that was introduced in v5.0.11](update_from_5.0.md#database-update_5).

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

![Mapping Ibexa DXP 5.0 editions to Cohesivo 6.0 and Commerce SDK](editions-mapping.png)

### Match Cohesivo 6.0 requirements

Your infrastructure must match the [Cohesivo 6.0 requirements](requirements.md).

Most important is that PHP 8.5 is the minimum required version for Cohesivo 6.0.

### Update composer.json

- Increase the minimal PHP version constraint to `>=8.5`.
- Increase Symfony packages and `extra.symfony.require` constraints to `8.1.*`.
- Change the Ibexa DXP v5 edition package to a Cohesivo v6 package:
    - Replace `ibexa/headless` or `ibexa/experience` with `ibexa/cohesivo`
    - Replace `ibexa/commerce` with `ibexa/cohesivo-commerce-sdk`
- Remove now included LTS Update package and change other Ibexa add-on packages to v6.

| Before (5.0) | After (6.0) |
| --- | --- |
| `"php": ">=8.3"` | `"php": ">=8.5"` |
| `"symfony\/([^"]+)": "7.4.*"` | `"symfony\/\1": "8.1.*"` |
| `"require": "7.4.*"` | `"require": "8.1.*"` |
| `"ibexa\/(headless|experience)": "[^"]+"` | `"ibexa\/cohesivo": "6.0.0"` |
| `"ibexa\/commerce": "[^"]+"` | `"ibexa\/cohesivo-commerce-sdk": "6.0.0"` |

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

### Minimal custom code update

See [Cohesivo v6.0 renames, deprecations and removals](cohesivo_v6.0_deprecations.md) for the full list of changes.

Main goal is to allow `php bin/console` to be usable.
You can then continue to upgrade to have a working Cohesivo 6.0 core and back office before continuing the update of your custom code.

[Ibexa Rector](rector.md) can help with some of the code changes.
Update or create a `rector.php` file in your project root with `IBEXA_60`, and PHP 8.5 rule sets.

### Doctrine migrations

Update your database schema thanks to Ibexa Doctrine Migrations:

```bash
php bin/console ibexa:doctrine:migrations:migrate --no-interaction
```

#### Language storage

In [[= product_name =]] v6.0, the repository no longer stores the languages of content items, versions, and URL aliases in a bitmask, which removes the limit of 62 languages.
The migrations move existing data to dedicated tables, add foreign keys from every column that holds a language ID to the `ibexa_content_language` table, and renumber the language IDs.

Run these migrations while the site doesn't serve any traffic, for example, during a maintenance window.
Until they finish, v6.0 code can't read the languages of existing content.

If your system has more than one language, the language IDs change: the languages get the IDs that a fresh installation would give them, 2, 3, 4, and so on, in the order of their old IDs.

- Before you run the migrations, add a foreign key with `ON UPDATE CASCADE` to `ibexa_content_language.id` from every column in your own tables that holds a language ID.
  `RenumberLanguageIdsMigration` stops, listing the columns, when it finds a column named `language_id` or ending with `_language_id` without such a key.
  It doesn't detect columns with other names, and these would keep the old IDs, which then belong to other languages.
- If any code or integration outside the database stores language IDs, for example a REST client, make it look the IDs up again, or use language codes instead.
- The persistence cache keeps the old IDs until you clear it as described in [Finalize](#finalize).

If a column refers to a language that no longer exists, the migration that adds the foreign key to that column stops, and names the column and the missing language IDs.
Delete these rows, or point them to an existing language, and run the migrations again.

### Empty the background task queue

The message format used for [background task deduplication](cohesivo_v6.0_deprecations.md#ibexamessenger) changed between v5.0 and v6.0.
Before you update, process or manually remove pending messages stored in the `ibexa_messenger_messages` table, so no message in the old format remains.

### Provision

The provision command detects the current version and installs missing base content.

Especially if you went from Ibexa DXP 5.0 Headless edition to Cohesivo 6.0, you need to run the provisioning command to ensure all required default content is present.

```bash
rm src/Migrations/Ibexa/migrations/* # TODO: command can fail on some already existing migration files while it skips already executed migrations.
php bin/console ibexa:install:provision
```

### Update search engine schema

While the Legacy search engine is updated with the database schema, an external search engine need to be updated with the new schema.

#### Elasticsearch

Replace old index templates with the new ones.
If you have customized the previous templates, back up them, then compare with the new ones to add back your customizations.
Notice that the `ez_` prefix has been removed from previous templates.

```bash
php bin/console ibexa:elasticsearch:put-index-template --overwrite
```

If you need more options, or if you have several connexions, see [Configure the search engine](configure_elasticsearch.md) for more details.

#### Solr

See [Install Solr](install_solr.md) for schema deployment instructions.

Notable changes in the Solr schema:

- Addition of `FlattenGraphFilterFactory` in the English index analyzer
- Synonym filter moved from `SynonymFilterFactory` to `SynonymGraphFilterFactory`

### Final custom code update

Continue with upgrading your own code.

### Finalize

TODO: Check for missing command.

Initialize or recompute Data Intelligence Layer metrics: TODO: link to data_intelligence_layer.md

```bash
php bin/console ibexa:dil:recompute-metrics
```

If you use [GraphQL](graphql.md), regenerate the schema:

```bash
php bin/console ibexa:graphql:generate-schema
```

[Reindex](reindex_search.md) the content after the [schema update](#update-search-engine-schema):

```bash
php bin/console ibexa:reindex
```

If you use the [Commerce SDK](commerce_sdk.md), reindex the discounts:

```bash
php bin/console ibexa:discounts:reindex
```

Clear application cache and persistence cache:

```bash
php bin/console cache:clear
php bin/console cache:pool:clear --all
```

You can [purge the HTTP Cache from command line](content_aware_cache.md#purging-from-command-line) if you don't want to wait for it to expire:

```bash
php bin/console fos:httpcache:invalidate:tag ez-all
```
