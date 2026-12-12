---
description: The Data Intelligence Layer metricizes content to help editors and AI agents to identify possible content improvements.
month_change: true
---

# Data Intelligence Layer product guide

## What is Data Intelligence Layer

The Data Intelligence Layer (DIL) systematically collects, aggregates, and exposes editorial and content-centric metrics.
Editors and AI agents can use those metrics to identify possible content improvements.

- Content freshness: How long ago the content was last updated, compared to the expected update interval of its content type
- Field completeness: What share of the fields is filled in each translation of a content item
- Translation coverage: Which languages a content item is translated into, and whether those translations are up to date with the source

## Availability

The DIL is included in Cohesivo 6.0 and Cohesivo SaaS.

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

- REST API under `/data-intelligence/` (metrics, metric values, and report endpoints)
- GraphQL API
- [MCP server](dil_mcp.md) with `dil_*` tools for AI agents

## Benefits

Content that need attention from a given point of view can be easily fetched.

## Use cases

### Increase completeness

Completeness can be used, for example, to ensure that product pages are highly detailed with each one appearing just as significant as the others so that the consumer is not influenced by any disparity in this regard.

### Return to old content

While focusing on writing new content for current and future events, metrics offers to step back and have a concise overview of the whole existing content.
From freshness metrics, content needing update can be easily fetched.

### Monitor translation coverage

Translators can monitor how their target language is covered and identify content needing translation.
