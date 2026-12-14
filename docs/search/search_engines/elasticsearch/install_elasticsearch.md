---
month_change: false
description: Install Elasticsearch to use it with Cohesivo.
---

# Install Elasticsearch

## Download and install Elasticsearch

[Install Elasticsearch](https://www.elastic.co/docs/deploy-manage/deploy/self-managed/installing-elasticsearch) on your server.
As an example, use the following [Docker](https://docs.docker.com/learn/content/what-is-a-container/) command:

```bash
docker run -d --name ibexa-dxp-elasticsearch -p 9200:9200 -p 9300:9300 -e "discovery.type=single-node" -e "xpack.security.enabled=false" docker.elastic.co/elasticsearch/elasticsearch:9.5.7
```

!!! caution "Passwordless container"

    The above command disables security features and allows you to connect to Elasticsearch without credentials for local development purposes.
    See [Start a single-node Elasticsearch cluster in Docker](https://www.elastic.co/docs/deploy-manage/deploy/self-managed/install-elasticsearch-docker-basic) if you need to set up a protected container.

!!! note

    [[= product_name =]] supports Elasticsearch in versions 8.19+ and 9.x.

    If you use Elasticsearch 8, you must use the corresponding client:

    ```bash
    composer require elasticsearch/elasticsearch:^8.19
    ```

## Verify the instance

To make sure that the Elasticsearch instance operates properly, access the instance, for example, with `curl http://localhost:9200/`.

If Elasticsearch operates properly, an object with cluster details is displayed.
It should be similar to the following example:

``` json
{
  "name" : "5f1fe2d25f63",
  "cluster_name" : "docker-cluster",
  "cluster_uuid" : "RX7VHiuoThSkm7rqUcPb1g",
  "version" : {
    "number" : "9.5.7",
    "build_flavor" : "default",
    "build_type" : "docker",
    "build_hash" : "d16690c781d994379d7d7be885c266543c2f6991",
    "build_date" : "2026-11-19T00:34:54.990835033Z",
    "build_snapshot" : false,
    "lucene_version" : "10.5.2",
    "minimum_wire_compatibility_version" : "8.19.0",
    "minimum_index_compatibility_version" : "8.0.0"
  },
  "tagline" : "You Know, for Search"
}
```

## Set the default search engine

Set the following environment variable (for example, in the `.env` or `.env.local` file):

``` yaml
SEARCH_ENGINE=elasticsearch
```

## Configure the search engine

[[= product_name =]] comes pre-configured to work with an Elasticsearch cluster that uses default settings, and you can use this initial setup for testing purposes.
However, to effectively search through actual data, you must provide specific settings.
All configuration is made in the `/config/packages/ibexa_elasticsearch.yaml` file.

!!! note

    All the settings, their order and meaning, correspond to the settings that are described in the Elasticsearch documentation.

First, decide how [[= product_name =]] connects to Elasticsearch and configure other connection settings.

For more information, see [Configuring connections](configure_elasticsearch.md#configure-connections).

Then, define a field type mappings template that instructs Elasticsearch to interpret [[= product_name =]] fields as specific types.

For more information, see [Configuring field type mappings](configure_elasticsearch.md#define-field-type-mapping-templates).

## Push the templates

For each of your defined connections, push the templates to the Elasticsearch engine by running the following command:

``` bash
php bin/console ibexa:elasticsearch:put-index-template
```

You can modify the behavior of the command with a number of switches. Use the `-h` switch to display a complete list of available options.

## Reindex the database

After creating index templates, run the following command to reindex your data:

``` bash
php bin/console ibexa:reindex
```

!!! caution "Risks of premature indexing"

    Don't reindex your data before you create index templates.
    Otherwise, Elasticsearch attempts to use its [dynamic field mapping](https://www.elastic.co/guide/en/elasticsearch/reference/8.19/dynamic-field-mapping.html) feature to create type mappings automatically.
