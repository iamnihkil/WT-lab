# Electricity Bill Calculator - Servlet

## Requirements
- JDK 17+
- Apache Tomcat 10.1+
- Maven 3.8+

## Run
1. Extract the ZIP.
2. Open a terminal in the project folder.
3. Run `mvn clean package`.
4. Copy `target/electricity-bill.war` into Tomcat's `webapps` folder.
5. Start Tomcat.
6. Open http://localhost:8080/electricity-bill/

## Rates
First 50: Rs.3.50/unit
Next 100: Rs.4.00/unit
Next 100: Rs.5.20/unit
Above 250: Rs.6.50/unit

Example: 300 units = Rs.1420.00
