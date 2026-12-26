# Week 3 Practice Questions – MySQL & SQL

### 1. What is a primary key, and why does every table need one?
A **primary key** is a column (or set of columns) that uniquely identifies every single row in a database table. Every table needs one to prevent duplicate records, ensure data accuracy, and allow other tables to reliably link to specific rows without confusion.

### 2. What is a foreign key?
A **foreign key** is a column in one table that links to the **primary key** of another table. It establishes a relationship between the two tables and ensures that you cannot insert invalid reference IDs (for example, assigning a hotel to a destination ID that does not exist).

### 3. What is the difference between `VARCHAR` and `TEXT`?
* **`VARCHAR(n)`**: Stores variable-length short strings up to a specified character limit `n` (e.g., `VARCHAR(100)` for names or titles). It is faster to index and search.
* **`TEXT`**: Stores large blocks of text without needing a predefined length limit (e.g., long descriptions or articles). It cannot be indexed as easily as `VARCHAR`.

### 4. Write a query to get all hotels in Hunza, cheapest first.
```sql
SELECT hotels.* 
FROM hotels
JOIN destinations ON hotels.destination_id = destinations.id
WHERE destinations.name = 'Hunza'
ORDER BY hotels.price_per_night ASC;
```

### 5. Write a query to change the price of the hotel with `id = 3` to 6000.
```sql
UPDATE hotels
SET price_per_night = 6000
WHERE id = 3;
```

### 6. What does a `JOIN` do? Give an example.
A **`JOIN`** combines rows from two or more tables based on a related column (usually a primary key and a foreign key) so you can view connected data together in one result.

**Example:** Showing each hotel's name alongside its destination name:
```sql
SELECT hotels.name AS hotel_name, destinations.name AS destination_name
FROM hotels
JOIN destinations ON hotels.destination_id = destinations.id;
```
