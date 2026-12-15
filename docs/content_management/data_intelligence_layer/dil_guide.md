---
description: The Data Intelligence Layer metricizes content to help editors and AI agents to identify possible content improvements.
month_change: true
---

# Data Intelligence Layer product guide

## What is Data Intelligence Layer

The Data Intelligence Layer (DIL) systematically collects, aggregates, and exposes editorial and content-centric metrics.
You can use those metrics in AI agents, integrations, and back office feature to identify possible content improvements.
For example, the [translation analytics](translations_management_guide.md#translation-data-and-analytics) of the Translations hub are built on DIL reports.
Editors can also ask an AI agent connected to the [DIL MCP server](dil_mcp.md)  about the state of their content.

- Content freshness: How long ago the content was last updated, compared to the expected update interval of its content type
- Field completeness: What share of the fields is filled in each translation of a content item
- Translation coverage: Which languages a content item is translated into, and whether those translations are up to date with the source

## Availability

The DIL is included in Cohesivo 6.0 and Cohesivo SaaS.

Metrics follow the repository [permissions](policies.md): users and AI agents only get the metrics of content items that they are allowed to read.

## How DIL works

Some metrics are computed when content changes, for example when it's published, hidden, moved, or when a translation is removed.
Heavier recomputations, such as after adding a language or copying a subtree, run in the background.

Metrics are stored separately from content and can be read through [several APIs](#apis).

## Capabilities

### Content metrics

DIL computes the content freshness, field completeness, and translation coverage for each content item.

### Reports

Reports list content across the repository based on its metrics:

- Metric values: values of one metric, filterable by score, subtree, and computation time
- Translation backlog: content with missing or out-of-date translations, worst first
- Stale translation owners: owners of content whose translations are out of date
- Translation subtree coverage: translation coverage per language for a subtree
- Field completeness backlog: content below a completeness threshold, worst first

### APIs

- REST API under `/api/ibexa/data-intelligence/` (metrics, metric values, and report endpoints)
- GraphQL API at `/api/graphql`
- [MCP server](dil_mcp.md) with `dil_*` tools for AI agents

## Benefits

- Editorial insight: metrics show the state of the whole content repository, so teams can see which content needs attention instead of reviewing it item by item.
- Data-driven content lifecycle: freshness, completeness, and translation data help decide what to update, complete, or translate first.
- Context for AI: AI agents get structured, permission-aware data about the content, which they can use to suggest or prepare improvements.

## Use cases

### Increase completeness

The field completeness backlog lists content items with empty fields, worst first.
For example, it can identify product pages that lack a description or an image.
Editors can fill in the missing fields, or ask an AI agent to draft suggestions for the text fields.

This way DIL helps ensure that all product pages are equally significant and the customer is not influenced by gaps in product descriptions.

### Return to old content

Teams often focus on new content while existing content gets out of date.
Freshness metrics show which content items haven't been updated within the set time, so editors can review them before they mislead visitors.

### Monitor translation coverage

Translators can monitor how their target language is covered and identify content needing translation.
