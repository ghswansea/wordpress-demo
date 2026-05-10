# Wand Documents Plugin

A WordPress plugin for managing internal CMS documents with custom post types, metadata, REST API, workflow, and permissions.

## Features

- **Custom Post Type**: Documents with title and content support
- **Metadata**: Department and confidentiality fields
- **REST API**: Endpoints for CRUD operations and public access
- **Workflow**: Automatic status management for security documents
- **Permissions**: Role-based access control

## API Endpoints

- `GET /wp-json/wand/v1/security-documents` - Get security documents
- `GET /wp-json/wand/v1/documents` - Get all documents (authenticated)
- `POST /wp-json/wand/v1/documents` - Create new document (authenticated)
- `GET /wp-json/wand/v1/public-documents` - Get published documents (public)

## Installation

1. Upload the plugin to your WordPress plugins directory
2. Activate the plugin through the WordPress admin
3. Use the REST API endpoints or WordPress admin to manage documents

## Development

The plugin is organized into modular files in the `includes/` directory for better maintainability.