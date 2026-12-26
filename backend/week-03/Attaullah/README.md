# Week 3: MySQL & SQL Practice (`travel_practice`)

## Overview
This folder contains my Week 3 backend task focused on relational database design, CRUD operations, filtering, aggregations, and table joins using MySQL and phpMyAdmin.

## Files Included
* **`answers.md`**: Written answers and SQL examples for the 6 database concept questions.
* **`queries.sql`**: 10 commented SQL queries covering filtering (`WHERE`, `LIKE`), sorting (`ORDER BY`, `LIMIT`), grouping (`GROUP BY`, `AVG`, `COUNT`), `UPDATE`, `DELETE`, and `JOIN`.
* **`database-export.sql`**: Full export of the `travel_practice` database containing the `destinations` table (5 records) and `hotels` table (12 records).

## Database Schema
1. **`destinations`**: `id` (PK), `name`, `region`, `best_months`
2. **`hotels`**: `id` (PK), `destination_id` (FK -> `destinations.id`), `name`, `price_per_night`, `rating`
