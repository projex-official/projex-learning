USE travel_practice;

-- 1. Select all hotels with a price under 5000 per night
SELECT * FROM hotels
WHERE price_per_night < 5000;

-- 2. Select all hotels located in one specific destination (e.g., Hunza, destination_id = 1)
SELECT * FROM hotels
WHERE destination_id = 1;

-- 3. Calculate the average hotel price per destination using GROUP BY
SELECT destination_id, AVG(price_per_night) AS average_price
FROM hotels
GROUP BY destination_id;

-- 4. Get the top 3 highest-rated hotels
SELECT * FROM hotels
ORDER BY rating DESC
LIMIT 3;

-- 5. Search for hotels by name using LIKE
SELECT * FROM hotels
WHERE name LIKE '%Resort%';

-- 6. Update the price of a specific hotel (id = 3)
UPDATE hotels
SET price_per_night = 6000.00
WHERE id = 3;

-- 7. Delete a specific hotel record (id = 12)
DELETE FROM hotels
WHERE id = 12;

-- 8. Join hotels and destinations to show each hotel with its destination name
SELECT 
    hotels.id,
    hotels.name AS hotel_name,
    destinations.name AS destination_name,
    hotels.price_per_night,
    hotels.rating
FROM hotels
JOIN destinations ON hotels.destination_id = destinations.id;

-- 9. Count the total number of hotels available in each destination
SELECT 
    destinations.name AS destination_name,
    COUNT(hotels.id) AS total_hotels
FROM destinations
LEFT JOIN hotels ON destinations.id = hotels.destination_id
GROUP BY destinations.id, destinations.name;

-- 10. Find hotels rated 4.5 or higher sorted from lowest to highest price
SELECT name, price_per_night, rating
FROM hotels
WHERE rating >= 4.5
ORDER BY price_per_night ASC;
