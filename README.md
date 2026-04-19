# Law Firm Featured Cases – Technical Exercise

## Live Demo
The project is available online for review at:  
https://test2.historiaspradormir.com.br/featured-cases

## Overview
This project is a custom WordPress theme built from scratch for a technical exercise.

It includes:
- A custom post type called **Featured Case**
- ACF Pro custom fields registered in code:
  - `case_type`
  - `settlement_amount`
- A custom page template that displays featured case entries
- Custom CSS styling for a polished presentation

## Approach
I used native WordPress functionality to register the Custom Post Type and ACF Pro to manage structured case data.

To reduce setup friction and make the solution more portable, the ACF field group is registered programmatically in `functions.php` using `acf_add_local_field_group()`.

The frontend is rendered through a dedicated page template (`page-featured-cases.php`) and styled with custom CSS to keep the solution lightweight, readable, and self-contained.

## Evaluator Quick Setup Guide
Since the custom fields are registered in code, setup is minimal:

1. Put the theme in `wp-content/themes/`
2. Activate the theme
3. Make sure ACF Pro is active
4. Go to **Featured Cases**
5. Add 3 dummy case posts
6. Create a page called **Featured Cases**
7. Assign the template **Featured Cases Page**
8. Done

## Setup Instructions
1. Copy the theme folder into `wp-content/themes/`
2. Activate the theme in WordPress admin
3. Ensure ACF Pro is installed and activated
4. Go to **Featured Cases** and create at least 3 entries
5. Create a page named **Featured Cases**
6. Assign the page template **Featured Cases Page**
7. Visit the page on the frontend

## Files
- `functions.php` — theme setup, asset loading, CPT registration, and ACF field registration
- `header.php` — site header
- `footer.php` — site footer
- `index.php` — fallback template
- `page-featured-cases.php` — featured cases display template
- `style.css` — theme metadata and custom styling

## Notes
This solution focuses on clean code structure, WordPress best practices, safe output escaping, and a polished UI without unnecessary dependencies.

## What to Review
Evaluators can review:
- Custom Post Type implementation
- Programmatic ACF field registration
- WordPress template structure
- Clean frontend rendering of structured case data
- Lightweight custom styling