---
description: Cohesivo v6.0 incorporates features brought by LTS Updates from previous versions, brings upgrades to the tech stack and improvements to developer experience.
title: Cohesivo v6.0 LTS
month_change: true
---

<!-- vale Ibexa.VariablesVersion = NO -->

[[= release_notes_filters('Cohesivo v6.0 LTS', ['Cohesivo', 'Commerce SDK', 'LTS Update', 'New feature', 'First release']) =]]

<div class="release-notes" markdown="1">

[[% set version = 'v6.0.0' %]]
[[% set date = '2026-12-TODO' %]]

[[= release_note_entry_begin(
    product_name + ' ' + version,
    date,
    ['Cohesivo', 'New feature', 'First release']
) =]]

<!-- markdownlint-disable-next-line heading-increment -->
### Notable changes
¶
This repackaged version incorporates into the product numerous features brought by LTS Updates from previous versions, brings upgrades to the tech stack and improvements to developer experience.

#### New packaging

Unlike Ibexa DXP editions, Cohesivo is now packaged as a single product with all features inherited from Ibexa DXP Experience (and, so, includes Ibexa DXP Headless as well).
A Cohesivo Commerce SDK additional package covers the additional features from Ibexa DXP Commerce edition.

#### Harmonization

The Back Office is enhanced, made easier to use, new layout and color scheme.
You won't be lost.

It's also goes with a global harmonization with other Ibexa products.

#### Translations Management

Translations hub is a new area of the back office, where editors and localization managers can work with translations across the whole content tree instead of one content item at a time.

#### Data Intelligence Layer

The Data Intelligence Layer (DIL) systematically collects, aggregates, and exposes editorial and content-centric metrics.
Editors and AI agents can use those metrics to identify possible content improvements.

#### Brand context

A brand context holds the brand’s name, logo, and colors, information about its market and communication channels, and guidelines for AI-generated content.

#### CDP Integration Revisit

Raptor CDP integration within Cohesivo have been revisited.

#### Headless Page Builder

The Page Builder can edit in WYSIWYG pages that are not hosted by Cohesivo.
A JavaScript message protocol allows any frontend page renderer to interact with the Page Builder.

#### Page Builder UX

Page Builder interface has been reworked, for example, to take advantage of brand context, or to ease the navigation into blocks library.

#### AI Agents / MCP tools

Agentic oriented, Cohesivo introduces several built-in MCP tools.
Extend with your own MCP resources.
Set up your own MCP servers with built-in or custom resources.

#### AI Assistant

Integrated to the back office, the AI Assistant helps editors and content managers in their tasks, like to create, optimize, or translate content.

#### Unlimited languages

The languages limit as been increased from 62 to infinity.
You can now really go world-wide, adapt your content to any locale, or even cover fictional languages.

#### Webhooks

This new included Web API allows Cohesivo to push repository events to external applications.

### Full changelog

[[% include 'snippets/release_60.md' %]]

[[= release_note_entry_end() =]]
