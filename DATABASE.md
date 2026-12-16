# Database Schema Documentation

## Database Name
blog

## Table 1: posts

| Column | Data Type | Description |
|---|---|---|
| id | INT | Primary Key |
| title | VARCHAR | Blog post title |
| content | TEXT | Blog post content |
| created_at | TIMESTAMP | Post creation date |

## Table 2: users

| Column | Data Type | Description |
|---|---|---|
| id | INT | Primary Key |
| username | VARCHAR | User name |
| password | VARCHAR | Hashed password |

## Purpose
The database stores registered user details and blog posts. It supports Create, Read, Update and Delete operations.