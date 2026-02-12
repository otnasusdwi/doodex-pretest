SELECT
	DATE_FORMAT(so.order_date, '%b') AS month,
	p.category,
	SUM(so.quantity) AS total_sold
FROM
	sales_orders so
JOIN 
    products p ON
	so.product_id = p.product_id
WHERE
	so.order_date BETWEEN '2024-01-01' AND '2024-03-31'
GROUP BY
	month,
	category
ORDER BY
	MONTH(so.order_date),
	total_sold DESC;                          
