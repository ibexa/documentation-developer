---
description: TODO.
month_change: true
---

# Data Intelligence Layer product guide

The Data Intelligence Layer (DIL) systematically collects, aggregates, and exposes editorial and content-centric metrics.
Editors and AI agents can use those metrics to identify possible content improvements.

- Content freshness: How long ago the content was last updated, compared to the expected update interval of its content type
- Field completeness: What share of the fields is filled in each translation of a content item
- Translation coverage: Which languages a content item is translated into, and whether those translations are up to date with the source

## Availability

TODO: 6.0, SaaS

## How DIL works

Metrics are computed regularly as scheduled background tasks.
Those metrics can be consulted through various APIs including MCP tools for AI agents.

## Benefits

TODO: Use case(s)

While focusing on writing new content for current and future events, those metrics offers to step back and have a concise overview of the whole existing content.
From those metrics, content needing update can be easily fetched. 

TODO: Statistics VS picking a content which need fixing

Translators can monitor how their target language is covered and identify content needing translation.
