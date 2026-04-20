
SELECT pseudonim 
FROM zawodnicy 
WHERE YEAR(data_zdobycia) = 2020 AND MONTH(data_zdobycia) = 7;


SELECT pseudonim, tytul 
FROM zawodnicy 
WHERE klasa = '3A' AND tytul != '';


SELECT pseudonim, klasa, ranking 
FROM zawodnicy 
ORDER BY ranking ASC 
LIMIT 10;


SELECT pseudonim, data_zdobycia, DATEDIFF(CURRENT_DATE, data_zdobycia) AS dni 
FROM zawodnicy 
WHERE tytul != '';