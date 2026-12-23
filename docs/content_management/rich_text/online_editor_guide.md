---
description: Learn how to use the Online Editor, a tool that allows you to edit RichText Fields in any content item in Cohesivo.
---

# Online Editor product guide

## What is Online Editor

Online Editor is the interface for editing RichText fields in any content item in [[= product_name =]].
It offers standard editing capabilities and extensibility points to customize the editing experience and the available elements.

Online Editor is based on [CKEditor 5](https://ckeditor.com/ckeditor-5/).

## Availability

Online Editor is available in all supported [[= product_name =]] versions and editions.

## How to get started

Online Editor is the default editing interface for all RichText fields.
To start using it, create any content item with a RichText field (for example, based on the built-in Article content type) and edit this field.

## Capabilities

### Rich Text editor

Online Editor covers all fundamental formatting options for rich text, such as headings, lists, tables, inline text formatting, anchors, and links.
It also allows embedding other content from the repository, but also from Facebook, Twitter, or YouTube.

<!--ARCADE EMBED START--><div style="position: relative; padding-bottom: calc(51.27314814814815% + 41px); height: 0; width: 100%;"><iframe src="https://demo.arcade.software/wkdL1r9PRunTeF6hPtEs?embed&embed_mobile=tab&embed_desktop=inline&show_copy_link=true" title="Online Editor - work in Rich Text field" frameborder="0" loading="lazy" webkitallowfullscreen mozallowfullscreen allowfullscreen allow="clipboard-write" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; color-scheme: light;" ></iframe></div><!--ARCADE EMBED END-->

#### Links

All links added to a RichText field by using the link element are listed and can be managed in the [Link manager](url_management.md).

#### Distraction free mode

While editing Rich Text fields, you can switch to distraction free mode that expands the workspace to full screen.

![Distraction free mode](distraction_free_mode.png)

For more information, see [Distraction free mode]([[= user_doc =]]/content_management/create_edit_content_items/#distraction-free-mode).

### Custom tags

Custom tags are customizable RichText elements for which you can specify attributes and render them with custom templates.

Custom tags can be created by means of specifying two things only:

- YAML configuration
- relevant Twig templates

The YAML configuration defines a custom tag’s attributes, the template used to render it, and where in the toolbar the tag is available.

See [Extend Online Editor](extend_online_editor.md#configure-custom-tags) for a full example.

### Custom styles

Custom styles allow specifying custom predefined templates for specific RichText elements.

Custom styles differ from custom tags in that they don't have attributes configured.
A custom style requires YAML configuration that points to a template used to render an elements with this style.

See [Extend Online Editor](extend_online_editor.md#configure-custom-styles) for a full example.

### Custom data attributes and CSS classes

For each RichText element type, you can configure custom data attributes or CSS classes that the user can select when working in Online Editor.

Custom data attributes allow adding new attributes to existing Rich Text elements, such as headings or lists, which are added in the form of `data-ezattribute-<attribute_name>="<value>"`.

For more information, see [Extend Online Editor](extend_online_editor.md#custom-data-attributes).

Custom CSS classes work in a similar way, giving editor a choice of classes to add to any type of element.

For more information, see [Extend Online Editor](extend_online_editor.md#custom-css-classes).

### Plugins

Online Editor is based on CKEditor 5, and you can use CKEditor's capabilities to [add plugins](extend_online_editor.md#add-ckeditor-plugins) to the editor or [reconfigure them](extend_online_editor.md#change-ckeditor-configuration).

## Benefits

### Familiar editing tools

Online editor offers rich text editing tools familiar to most editors and contributors, which allows quick adoption to the editorial flow.

![Familiar editing tools](img/familiar_editing_tools.png)

The editor's toolbars can be customized and reorganized to for the specific project's needs.

### Customizable text elements

The range of available text elements can be extended by offering custom elements and custom formatting options.

Custom formatting options can be offered either as custom CSS classes that editors can add to specific elements, or as custom styles which can have their own templates.

More extensive customization is available via custom tags:

- completely custom RichText elements that you can fully configure
- custom CKEditor 5 plugins

## Use cases

### Customizable Call to action buttons

Online Editor extensibility offers a simple way to create custom elements such as Call to action (CTA) buttons.
Creating a CTA custom tag lets you use a template to construct a button element.
Then, you can add a link attribute to provide target for the button, and a style attribute with different presets to style its look.

![Call to action buttons](img/call_to_action_buttons.png)

Refer to [Extend Online Editor](extend_online_editor.md#link-tag) for a similar use case.

### Product marketing campaigns

With the Online Editor, editors can embed products from the product catalog directly into RichText fields.
Products can be embedded as block-level or inline elements.

You can use it to weave marketing content around your product data, showcasing your product capabilities and bringing it closer to your customers.

See [Embed products in content](products.md#embed-products-in-content) for details.

### Embed external resources

Custom tags allow embedding content from external resources inside RichText fields.
The built-in elements offer embedding of Twitter or Facebook posts, but you can extend the capability by embedding other resources.
These can be, for example, 3D product, or real estate viewers.
