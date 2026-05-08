# wordpress-demo
Simple app using wordpress
WordPress
 ├── Document content type
 ├── Custom metadata
 ├── REST API
 ├── Hooks
 └── Business rules

 http://localhost:8082/wp-json/wp/v2/document

 http://localhost:8082/index.php?rest_route=/wp/v2/document

 http://localhost:8082/index.php?rest_route=/wand/v1/security-documents


my-plugin/
├── my-plugin.php
├── includes/
│   ├── api.php
│   ├── hooks.php
│   └── services.php
├── admin/
├── public/
├── assets/
└── templates/

Demo:

Docker
 ├── WordPress
 ├── MySQL
 └── phpMyAdmin

Custom Plugin
 ├── Custom Post Type: documents
 ├── REST API
 ├── Hooks
 └── Auth

### 
Before:
 Magic CMS
├── WordPress
├── wand-documents
│   ├── post types
│   ├── metadata
│   ├── REST API
│   ├── workflow
│   └── permissions
└── MySQL

### After:
 symfony-api/
├── src/
│   ├── Controller/
│   │   └── DocumentController.php
│   ├── DTO/
│   │   └── CreateDocumentDTO.php
│   ├── Service/
│   │   └── DocumentWorkflowService.php
│   ├── Client/
│   │   └── WordPressClient.php
│   └── Security/
│       └── DocumentVoter.php